<?php

namespace App\Http\Controllers;

use App\Models\SurveyForm;
use App\Services\SurveyService;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Gate;
use Illuminate\Validation\ValidationException;
use Inertia\Inertia;

class SurveyFormController extends Controller
{
    public function __construct(private readonly SurveyService $surveyService) {}

    public function index(Request $request)
    {
        $perPage = (int) config('survey.surveys_per_page', 15);

        $surveys = SurveyForm::query()
            ->where('user_id', $request->user()->id)
            ->select([
                'id',
                'user_id',
                'public_token',
                'title',
                'description',
                'status',
                'responses_count',
                'expires_at',
                'delete_at',
                'closed_at',
                'created_at',
            ])
            ->latest('id')
            ->paginate($perPage);

        return Inertia::render('Surveys/Dashboard', [
            'surveys' => $surveys,
            'limits' => config('survey'),
        ]);
    }

    public function store(Request $request)
    {
        $maxTitle = (int) config('survey.max_title_length');
        $maxDesc = (int) config('survey.max_description_length');

        $validated = $request->validate([
            'title' => ['required', 'string', "max:{$maxTitle}"],
            'description' => ['nullable', 'string', "max:{$maxDesc}"],
            'questions' => ['required', 'array'],
            'expires_at' => ['nullable', 'date'],
        ]);

        $questions = $this->surveyService->normalizeQuestions($validated['questions']);
        $dates = $this->surveyService->resolveExpirationDates($validated['expires_at'] ?? null);

        $survey = SurveyForm::create([
            'user_id' => $request->user()->id,
            'public_token' => $this->surveyService->generatePublicToken(),
            'title' => trim($validated['title']),
            'description' => isset($validated['description']) ? trim($validated['description']) : null,
            'status' => SurveyForm::STATUS_DRAFT,
            'questions_json' => $questions,
            'summary_json' => [],
            'responses_count' => 0,
            'expires_at' => $dates['expires_at'],
            'delete_at' => $dates['delete_at'],
        ]);

        return response()->json([
            'success' => true,
            'message' => 'Encuesta creada en borrador.',
            'survey' => $survey,
        ], 201);
    }

    public function show(SurveyForm $survey)
    {
        Gate::authorize('view', $survey);

        return response()->json([
            'success' => true,
            'survey' => $survey,
        ]);
    }

    public function update(Request $request, SurveyForm $survey)
    {
        Gate::authorize('update', $survey);

        $maxTitle = (int) config('survey.max_title_length');
        $maxDesc = (int) config('survey.max_description_length');

        $validated = $request->validate([
            'title' => ['sometimes', 'required', 'string', "max:{$maxTitle}"],
            'description' => ['nullable', 'string', "max:{$maxDesc}"],
            'questions' => ['sometimes', 'required', 'array'],
            'expires_at' => ['nullable', 'date'],
        ]);

        if (array_key_exists('questions', $validated)) {
            if ($survey->responses_count > 0) {
                throw ValidationException::withMessages([
                    'questions' => 'No se pueden modificar las preguntas porque la encuesta ya tiene respuestas.',
                ]);
            }
            $survey->questions_json = $this->surveyService->normalizeQuestions($validated['questions']);
        }

        if (array_key_exists('title', $validated)) {
            $survey->title = trim($validated['title']);
        }

        if (array_key_exists('description', $validated)) {
            $survey->description = $validated['description'] !== null ? trim($validated['description']) : null;
        }

        if (array_key_exists('expires_at', $validated) && $validated['expires_at'] !== null) {
            $dates = $this->surveyService->resolveExpirationDates($validated['expires_at']);
            $survey->expires_at = $dates['expires_at'];
            $survey->delete_at = $dates['delete_at'];
        }

        $survey->save();
        $this->surveyService->forgetPublicCache($survey);

        return response()->json([
            'success' => true,
            'message' => 'Encuesta actualizada.',
            'survey' => $survey,
        ]);
    }

    public function publish(Request $request, SurveyForm $survey)
    {
        Gate::authorize('publish', $survey);

        $maxActive = (int) config('survey.max_active_surveys_per_user');
        $activeCount = SurveyForm::query()
            ->where('user_id', $request->user()->id)
            ->where('status', SurveyForm::STATUS_PUBLISHED)
            ->where('id', '!=', $survey->id)
            ->count();

        if ($activeCount >= $maxActive) {
            throw ValidationException::withMessages([
                'status' => "Has alcanzado el límite de {$maxActive} encuestas activas.",
            ]);
        }

        $dates = $this->surveyService->resolveExpirationDates(
            $survey->expires_at && $survey->expires_at->isFuture()
                ? $survey->expires_at->toIso8601String()
                : null
        );

        $survey->status = SurveyForm::STATUS_PUBLISHED;
        $survey->expires_at = $dates['expires_at'];
        $survey->delete_at = $dates['delete_at'];
        $survey->closed_at = null;
        $survey->save();

        $this->surveyService->forgetPublicCache($survey);

        return response()->json([
            'success' => true,
            'message' => 'Encuesta publicada.',
            'survey' => $survey,
        ]);
    }

    public function close(SurveyForm $survey)
    {
        Gate::authorize('close', $survey);

        $graceDays = (int) config('survey.grace_period_days');
        $now = now();

        $survey->status = SurveyForm::STATUS_CLOSED;
        $survey->closed_at = $now;
        $survey->delete_at = $survey->delete_at ?? $now->copy()->addDays($graceDays);
        $survey->save();

        $this->surveyService->forgetPublicCache($survey);

        return response()->json([
            'success' => true,
            'message' => 'Encuesta cerrada.',
            'survey' => $survey,
        ]);
    }

    public function duplicate(Request $request, SurveyForm $survey)
    {
        Gate::authorize('duplicate', $survey);

        $dates = $this->surveyService->resolveExpirationDates(null);

        $copy = SurveyForm::create([
            'user_id' => $request->user()->id,
            'public_token' => $this->surveyService->generatePublicToken(),
            'title' => mb_substr($survey->title . ' (copia)', 0, (int) config('survey.max_title_length')),
            'description' => $survey->description,
            'status' => SurveyForm::STATUS_DRAFT,
            'questions_json' => $survey->questions_json,
            'summary_json' => [],
            'responses_count' => 0,
            'expires_at' => $dates['expires_at'],
            'delete_at' => $dates['delete_at'],
        ]);

        return response()->json([
            'success' => true,
            'message' => 'Encuesta duplicada como borrador.',
            'survey' => $copy,
        ], 201);
    }

    public function destroy(SurveyForm $survey)
    {
        Gate::authorize('delete', $survey);

        $this->surveyService->forgetPublicCache($survey);
        $survey->delete();

        return response()->json([
            'success' => true,
            'message' => 'Encuesta eliminada.',
        ]);
    }
}
