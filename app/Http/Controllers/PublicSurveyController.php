<?php

namespace App\Http\Controllers;

use App\Models\SurveyForm;
use App\Services\SurveyService;
use Illuminate\Database\UniqueConstraintViolationException;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Cache;
use Illuminate\Support\Facades\Crypt;
use Illuminate\Support\Facades\RateLimiter;
use Illuminate\Support\Str;
use Illuminate\Validation\ValidationException;
use Inertia\Inertia;

class PublicSurveyController extends Controller
{
    public function __construct(private readonly SurveyService $surveyService) {}

    public function show(Request $request, string $token)
    {
        $viewKey = 'survey-view:' . $request->ip();
        if (RateLimiter::tooManyAttempts($viewKey, (int) config('survey.rate_limit_public_view_per_min', 60))) {
            abort(429, 'Demasiadas solicitudes. Intenta de nuevo en un minuto.');
        }
        RateLimiter::hit($viewKey, 60);

        $ttl = (int) config('survey.public_cache_ttl_seconds', 300);

        $payload = Cache::remember("survey:public:{$token}", $ttl, function () use ($token) {
            $survey = SurveyForm::query()
                ->where('public_token', $token)
                ->select(['id', 'public_token', 'title', 'description', 'status', 'questions_json', 'responses_count', 'expires_at'])
                ->first();

            if (! $survey) {
                return null;
            }

            return [
                'id' => $survey->id,
                'public_token' => $survey->public_token,
                'title' => $survey->title,
                'description' => $survey->description,
                'status' => $survey->status,
                'questions' => $survey->questions_json ?? [],
                'accepting' => $survey->isAcceptingResponses(),
                'expires_at' => $survey->expires_at?->toIso8601String(),
            ];
        });

        if (! $payload) {
            abort(404, 'Encuesta no encontrada.');
        }

        // Nunca exponer id interno ni resultados ni datos del creador
        unset($payload['id']);

        return Inertia::render('Public/Survey', [
            'survey' => $payload,
            'formToken' => Crypt::encryptString((string) time()),
            'submissionToken' => Str::random(32),
        ]);
    }

    public function submit(Request $request, string $token)
    {
        $maxBytes = (int) config('survey.max_payload_bytes', 32768);
        if (strlen((string) $request->getContent()) > $maxBytes) {
            return response()->json(['success' => false, 'message' => 'El envío supera el tamaño permitido.'], 413);
        }

        $rateKey = 'survey-submit:' . $request->ip() . ':' . $token;
        $maxAttempts = (int) config('survey.rate_limit_submit_per_min', 10);
        if (RateLimiter::tooManyAttempts($rateKey, $maxAttempts)) {
            return response()->json(['success' => false, 'message' => 'Demasiados intentos. Espera un minuto.'], 429);
        }
        RateLimiter::hit($rateKey, 60);

        // Anti-bot 1: honeypot (debe venir vacío)
        if (filled($request->input('website'))) {
            return response()->json(['success' => false, 'message' => 'Envío rechazado.'], 422);
        }

        // Anti-bot 2: tiempo mínimo de llenado firmado
        $minSeconds = (int) config('survey.min_submit_seconds', 2);
        try {
            $renderedAt = (int) Crypt::decryptString((string) $request->input('form_token', ''));
        } catch (\Throwable) {
            return response()->json(['success' => false, 'message' => 'Token de formulario inválido.'], 422);
        }
        if ((time() - $renderedAt) < $minSeconds) {
            return response()->json(['success' => false, 'message' => 'El formulario se envió demasiado rápido.'], 422);
        }

        $survey = SurveyForm::query()
            ->where('public_token', $token)
            ->firstOrFail();

        $answersInput = $request->input('answers', []);
        if (! is_array($answersInput)) {
            return response()->json(['success' => false, 'message' => 'Formato de respuestas inválido.'], 422);
        }

        $validatedAnswers = $this->validateAnswers($survey->questions_json ?? [], $answersInput);

        // Anti-duplicados accidental sin guardar datos personales
        $rawSubToken = (string) $request->input('submission_token', '');
        $submissionHash = $rawSubToken !== ''
            ? hash_hmac('sha256', "{$token}:{$rawSubToken}", (string) config('app.key'))
            : null;

        try {
            $this->surveyService->submitResponse($survey, $validatedAnswers, $submissionHash);
        } catch (UniqueConstraintViolationException) {
            return response()->json([
                'success' => false,
                'message' => 'Esta respuesta ya fue enviada anteriormente.',
            ], 409);
        }

        return response()->json([
            'success' => true,
            'message' => '¡Gracias! Tu respuesta fue registrada de forma anónima.',
        ], 201);
    }

    private function validateAnswers(array $questions, array $input): array
    {
        $maxShort = (int) config('survey.max_short_text_length');
        $maxParagraph = (int) config('survey.max_paragraph_length');
        $errors = [];
        $clean = [];

        foreach ($questions as $q) {
            $qid = $q['id'];
            $type = $q['type'];
            $required = (bool) ($q['required'] ?? false);
            $val = $input[$qid] ?? null;

            $isEmpty = $val === null || $val === '' || (is_array($val) && count($val) === 0);
            if ($isEmpty) {
                if ($required) {
                    $errors["answers.{$qid}"] = 'Esta pregunta es obligatoria.';
                }
                continue;
            }

            switch ($type) {
                case 'short_text':
                    if (! is_string($val) || mb_strlen($val) > $maxShort) {
                        $errors["answers.{$qid}"] = "Máximo {$maxShort} caracteres.";
                    } else {
                        $clean[$qid] = trim($val);
                    }
                    break;

                case 'paragraph':
                    if (! is_string($val) || mb_strlen($val) > $maxParagraph) {
                        $errors["answers.{$qid}"] = "Máximo {$maxParagraph} caracteres.";
                    } else {
                        $clean[$qid] = trim($val);
                    }
                    break;

                case 'single_choice':
                case 'dropdown':
                    $allowed = $q['options'] ?? [];
                    if (! is_string($val) || ! in_array($val, $allowed, true)) {
                        $errors["answers.{$qid}"] = 'Opción no válida.';
                    } else {
                        $clean[$qid] = $val;
                    }
                    break;

                case 'checkboxes':
                    $allowed = $q['options'] ?? [];
                    if (! is_array($val)) {
                        $errors["answers.{$qid}"] = 'Selección inválida.';
                    } else {
                        $selected = array_values(array_unique(array_map('strval', $val)));
                        foreach ($selected as $opt) {
                            if (! in_array($opt, $allowed, true)) {
                                $errors["answers.{$qid}"] = 'Una o más opciones no son válidas.';
                                break;
                            }
                        }
                        $clean[$qid] = $selected;
                    }
                    break;

                case 'scale':
                    $min = (int) ($q['scale_min'] ?? config('survey.min_scale_value'));
                    $max = (int) ($q['scale_max'] ?? config('survey.max_scale_value'));
                    if (! is_numeric($val) || (int) $val < $min || (int) $val > $max) {
                        $errors["answers.{$qid}"] = "El valor debe estar entre {$min} y {$max}.";
                    } else {
                        $clean[$qid] = (int) $val;
                    }
                    break;

                case 'date':
                    if (! is_string($val) || strtotime($val) === false) {
                        $errors["answers.{$qid}"] = 'Fecha no válida.';
                    } else {
                        $clean[$qid] = $val;
                    }
                    break;
            }
        }

        if ($errors !== []) {
            throw ValidationException::withMessages($errors);
        }

        return $clean;
    }
}
