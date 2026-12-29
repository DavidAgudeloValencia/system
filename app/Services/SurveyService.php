<?php

namespace App\Services;

use App\Models\SurveyForm;
use App\Models\SurveyResponse;
use Illuminate\Support\Carbon;
use Illuminate\Support\Facades\Cache;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Str;
use Illuminate\Validation\ValidationException;

class SurveyService
{
    public const QUESTION_TYPES = [
        'short_text',
        'paragraph',
        'single_choice',
        'checkboxes',
        'dropdown',
        'scale',
        'date',
    ];

    public function generatePublicToken(): string
    {
        $length = (int) config('survey.public_token_length', 24);

        return Str::random($length);
    }

    public function forgetPublicCache(SurveyForm $survey): void
    {
        Cache::forget($survey->publicCacheKey());
    }

    /**
     * Valida y normaliza la estructura de preguntas según config/survey.php.
     */
    public function normalizeQuestions(array $questions): array
    {
        $maxQuestions = (int) config('survey.max_questions_per_survey');
        $maxOptions = (int) config('survey.max_options_per_question');
        $maxLabel = (int) config('survey.max_question_label_length');
        $maxOptLabel = (int) config('survey.max_option_label_length');
        $minScale = (int) config('survey.min_scale_value');
        $maxScale = (int) config('survey.max_scale_value');

        if (count($questions) === 0 || count($questions) > $maxQuestions) {
            throw ValidationException::withMessages([
                'questions' => "La encuesta debe tener entre 1 y {$maxQuestions} preguntas.",
            ]);
        }

        $normalized = [];

        foreach ($questions as $index => $q) {
            $type = $q['type'] ?? null;
            if (! in_array($type, self::QUESTION_TYPES, true)) {
                throw ValidationException::withMessages([
                    "questions.{$index}.type" => 'Tipo de pregunta no válido.',
                ]);
            }

            $label = trim((string) ($q['label'] ?? ''));
            if ($label === '' || mb_strlen($label) > $maxLabel) {
                throw ValidationException::withMessages([
                    "questions.{$index}.label" => "El texto de la pregunta debe tener entre 1 y {$maxLabel} caracteres.",
                ]);
            }

            $item = [
                'id' => (string) ($q['id'] ?? Str::lower(Str::random(10))),
                'type' => $type,
                'label' => $label,
                'required' => (bool) ($q['required'] ?? false),
            ];

            if (in_array($type, ['single_choice', 'checkboxes', 'dropdown'], true)) {
                $options = array_values(array_filter(
                    array_map(fn ($o) => trim((string) $o), $q['options'] ?? []),
                    fn ($o) => $o !== ''
                ));

                if (count($options) < 1 || count($options) > $maxOptions) {
                    throw ValidationException::withMessages([
                        "questions.{$index}.options" => "La pregunta debe tener entre 1 y {$maxOptions} opciones.",
                    ]);
                }

                foreach ($options as $opt) {
                    if (mb_strlen($opt) > $maxOptLabel) {
                        throw ValidationException::withMessages([
                            "questions.{$index}.options" => "Cada opción debe tener máximo {$maxOptLabel} caracteres.",
                        ]);
                    }
                }

                $item['options'] = array_values(array_unique($options));
            }

            if ($type === 'scale') {
                $from = (int) ($q['scale_min'] ?? $minScale);
                $to = (int) ($q['scale_max'] ?? 5);

                if ($from < $minScale || $to > $maxScale || $from >= $to) {
                    throw ValidationException::withMessages([
                        "questions.{$index}.scale" => "La escala debe estar entre {$minScale} y {$maxScale}.",
                    ]);
                }

                $item['scale_min'] = $from;
                $item['scale_max'] = $to;
            }

            $normalized[] = $item;
        }

        return $normalized;
    }

    /**
     * Calcula expires_at y delete_at respetando vigencia máxima y días de gracia.
     */
    public function resolveExpirationDates(?string $expiresAtInput): array
    {
        $maxDays = (int) config('survey.max_duration_days');
        $graceDays = (int) config('survey.grace_period_days');

        $expiresAt = $expiresAtInput
            ? Carbon::parse($expiresAtInput)
            : now()->addDays($maxDays);

        if ($expiresAt->isPast()) {
            throw ValidationException::withMessages([
                'expires_at' => 'La fecha de vencimiento debe ser futura.',
            ]);
        }

        if ($expiresAt->greaterThan(now()->addDays($maxDays))) {
            throw ValidationException::withMessages([
                'expires_at' => "La vigencia máxima permitida es de {$maxDays} días.",
            ]);
        }

        return [
            'expires_at' => $expiresAt,
            'delete_at' => $expiresAt->copy()->addDays($graceDays),
        ];
    }

    /**
     * Actualiza el resumen precalculado con una nueva respuesta validada.
     */
    public function applyAnswerToSummary(array $summary, array $questions, array $answers): array
    {
        foreach ($questions as $q) {
            $qid = $q['id'];
            if (! array_key_exists($qid, $answers) || $answers[$qid] === null || $answers[$qid] === '') {
                continue;
            }

            $value = $answers[$qid];
            $entry = $summary[$qid] ?? [
                'type' => $q['type'],
                'count' => 0,
                'options' => [],
                'sum' => 0,
            ];

            $entry['count']++;

            if (in_array($q['type'], ['single_choice', 'dropdown'], true)) {
                $key = (string) $value;
                $entry['options'][$key] = ($entry['options'][$key] ?? 0) + 1;
            } elseif ($q['type'] === 'checkboxes' && is_array($value)) {
                foreach ($value as $opt) {
                    $key = (string) $opt;
                    $entry['options'][$key] = ($entry['options'][$key] ?? 0) + 1;
                }
            } elseif ($q['type'] === 'scale') {
                $num = (int) $value;
                $entry['sum'] += $num;
                $key = (string) $num;
                $entry['options'][$key] = ($entry['options'][$key] ?? 0) + 1;
            }

            $summary[$qid] = $entry;
        }

        return $summary;
    }

    /**
     * Guarda una respuesta anónima de forma atómica validando límites,
     * vigencia y duplicados dentro de una transacción.
     */
    public function submitResponse(SurveyForm $survey, array $validatedAnswers, ?string $submissionHash): SurveyResponse
    {
        $maxResponses = (int) config('survey.max_responses_per_survey');

        return DB::transaction(function () use ($survey, $validatedAnswers, $submissionHash, $maxResponses) {
            $fresh = SurveyForm::query()->whereKey($survey->id)->lockForUpdate()->firstOrFail();

            if ($fresh->status !== SurveyForm::STATUS_PUBLISHED) {
                throw ValidationException::withMessages(['survey' => 'Esta encuesta no está aceptando respuestas.']);
            }

            if ($fresh->isExpired()) {
                $fresh->status = SurveyForm::STATUS_EXPIRED;
                $fresh->save();
                $this->forgetPublicCache($fresh);
                throw ValidationException::withMessages(['survey' => 'Esta encuesta ha vencido y ya no acepta respuestas.']);
            }

            if ($fresh->responses_count >= $maxResponses) {
                throw ValidationException::withMessages(['survey' => 'Esta encuesta alcanzó el límite máximo de respuestas.']);
            }

            $response = SurveyResponse::create([
                'survey_id' => $fresh->id,
                'submission_hash' => $submissionHash,
                'answers_json' => $validatedAnswers,
                'created_at' => now(),
            ]);

            $fresh->responses_count++;
            $fresh->summary_json = $this->applyAnswerToSummary(
                $fresh->summary_json ?? [],
                $fresh->questions_json ?? [],
                $validatedAnswers
            );
            $fresh->save();

            if ($fresh->responses_count >= $maxResponses) {
                $this->forgetPublicCache($fresh);
            }

            return $response;
        });
    }
}
