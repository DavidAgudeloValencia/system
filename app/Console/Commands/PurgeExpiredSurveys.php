<?php

namespace App\Console\Commands;

use App\Models\SurveyForm;
use App\Services\SurveyService;
use Illuminate\Console\Command;

class PurgeExpiredSurveys extends Command
{
    protected $signature = 'surveys:purge-expired';

    protected $description = 'Marca encuestas vencidas y elimina definitivamente las que superaron su periodo de gracia.';

    public function handle(SurveyService $surveyService): int
    {
        $now = now();
        $expiredCount = 0;
        $deletedCount = 0;

        // 1. Marcar como vencidas e invalidar caché
        SurveyForm::query()
            ->where('status', SurveyForm::STATUS_PUBLISHED)
            ->whereNotNull('expires_at')
            ->where('expires_at', '<=', $now)
            ->chunkById(100, function ($surveys) use ($surveyService, &$expiredCount) {
                foreach ($surveys as $survey) {
                    $survey->status = SurveyForm::STATUS_EXPIRED;
                    $survey->save();
                    $surveyService->forgetPublicCache($survey);
                    $expiredCount++;
                }
            });

        // 2. Eliminar encuestas y sus respuestas (CASCADE) tras los 7 días de gracia
        SurveyForm::query()
            ->whereNotNull('delete_at')
            ->where('delete_at', '<=', $now)
            ->chunkById(100, function ($surveys) use ($surveyService, &$deletedCount) {
                foreach ($surveys as $survey) {
                    $surveyService->forgetPublicCache($survey);
                    $survey->delete();
                    $deletedCount++;
                }
            });

        $this->info("Encuestas marcadas como vencidas: {$expiredCount}. Encuestas eliminadas: {$deletedCount}.");

        return self::SUCCESS;
    }
}
