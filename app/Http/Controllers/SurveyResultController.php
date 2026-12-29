<?php

namespace App\Http\Controllers;

use App\Models\SurveyForm;
use App\Models\SurveyResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Gate;
use Symfony\Component\HttpFoundation\StreamedResponse;

class SurveyResultController extends Controller
{
    public function summary(SurveyForm $survey)
    {
        Gate::authorize('viewResponses', $survey);

        return response()->json([
            'success' => true,
            'survey' => [
                'id' => $survey->id,
                'title' => $survey->title,
                'status' => $survey->status,
                'responses_count' => $survey->responses_count,
                'expires_at' => $survey->expires_at?->toIso8601String(),
                'delete_at' => $survey->delete_at?->toIso8601String(),
                'questions' => $survey->questions_json ?? [],
                'summary' => $survey->summary_json ?? [],
            ],
        ]);
    }

    public function responses(Request $request, SurveyForm $survey)
    {
        Gate::authorize('viewResponses', $survey);

        $perPage = (int) config('survey.responses_per_page', 25);

        $responses = SurveyResponse::query()
            ->where('survey_id', $survey->id)
            ->select(['id', 'survey_id', 'answers_json', 'created_at'])
            ->latest('id')
            ->paginate($perPage);

        return response()->json([
            'success' => true,
            'responses' => $responses,
        ]);
    }

    public function exportCsv(SurveyForm $survey): StreamedResponse
    {
        Gate::authorize('export', $survey);

        $questions = $survey->questions_json ?? [];
        $filename = 'encuesta-' . $survey->id . '-' . now()->format('Ymd-His') . '.csv';

        return response()->streamDownload(function () use ($survey, $questions) {
            $handle = fopen('php://output', 'w');

            // BOM UTF-8 para compatibilidad con Excel
            fwrite($handle, "\xEF\xBB\xBF");

            $header = ['ID', 'Fecha'];
            foreach ($questions as $q) {
                $header[] = $this->escapeCsvCell((string) $q['label']);
            }
            fputcsv($handle, $header);

            $cursor = SurveyResponse::query()
                ->where('survey_id', $survey->id)
                ->select(['id', 'answers_json', 'created_at'])
                ->orderBy('id')
                ->cursor();

            foreach ($cursor as $response) {
                $answers = $response->answers_json ?? [];
                $row = [
                    $response->id,
                    $response->created_at?->toIso8601String() ?? '',
                ];

                foreach ($questions as $q) {
                    $val = $answers[$q['id']] ?? '';
                    if (is_array($val)) {
                        $val = implode(', ', $val);
                    }
                    $row[] = $this->escapeCsvCell((string) $val);
                }

                fputcsv($handle, $row);
            }

            fclose($handle);
        }, $filename, [
            'Content-Type' => 'text/csv; charset=UTF-8',
        ]);
    }

    /**
     * Neutraliza fórmulas de hoja de cálculo (CSV injection).
     */
    private function escapeCsvCell(string $value): string
    {
        if ($value !== '' && in_array($value[0], ['=', '+', '-', '@', "\t", "\r"], true)) {
            return "'" . $value;
        }

        return $value;
    }
}
