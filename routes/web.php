<?php

use App\Http\Controllers\LegalController;
use App\Http\Controllers\PublicSurveyController;
use App\Http\Controllers\SurveyFormController;
use App\Http\Controllers\SurveyResultController;
use Illuminate\Support\Facades\Route;
use Inertia\Inertia;

Route::get('/', function () {
    return Inertia::render('Welcome', [
        'canLogin' => Route::has('login'),
        'canRegister' => Route::has('register'),
        'limits' => [
            'max_active' => config('survey.max_active_surveys_per_user'),
            'max_questions' => config('survey.max_questions_per_survey'),
            'max_responses' => config('survey.max_responses_per_survey'),
            'max_days' => config('survey.max_duration_days'),
            'grace_days' => config('survey.grace_period_days'),
        ],
    ]);
})->name('home');

Route::get('/sitemap.xml', function () {
    $base = rtrim((string) (config('app.url') ?: url('/')), '/');
    $lastmod = now()->toDateString();

    $pages = [
        ['loc' => $base . '/', 'changefreq' => 'weekly', 'priority' => '1.0'],
        ['loc' => $base . '/terminos', 'changefreq' => 'monthly', 'priority' => '0.5'],
        ['loc' => $base . '/privacidad', 'changefreq' => 'monthly', 'priority' => '0.5'],
        ['loc' => $base . '/cookies', 'changefreq' => 'monthly', 'priority' => '0.4'],
        ['loc' => $base . '/aviso-legal', 'changefreq' => 'yearly', 'priority' => '0.3'],
    ];

    $xml = '<?xml version="1.0" encoding="UTF-8"?>' . "\n";
    $xml .= '<urlset xmlns="http://www.sitemaps.org/schemas/sitemap/0.9">' . "\n";
    foreach ($pages as $page) {
        $xml .= "  <url>\n";
        $xml .= '    <loc>' . htmlspecialchars($page['loc'], ENT_XML1 | ENT_QUOTES, 'UTF-8') . "</loc>\n";
        $xml .= '    <lastmod>' . $lastmod . "</lastmod>\n";
        $xml .= '    <changefreq>' . $page['changefreq'] . "</changefreq>\n";
        $xml .= '    <priority>' . $page['priority'] . "</priority>\n";
        $xml .= "  </url>\n";
    }
    $xml .= '</urlset>' . "\n";

    return response($xml, 200, ['Content-Type' => 'application/xml; charset=UTF-8']);
})->name('sitemap');

Route::get('/locale/{locale}', function (string $locale) {
    if (in_array($locale, ['es', 'en'], true)) {
        session(['locale' => $locale]);
    }

    return back();
})->name('locale.switch');

// Páginas legales (públicas, bilingües ES/EN según la sesión)
Route::get('/terminos', [LegalController::class, 'show'])->defaults('document', 'terms')->name('legal.terms');
Route::get('/privacidad', [LegalController::class, 'show'])->defaults('document', 'privacy')->name('legal.privacy');
Route::get('/cookies', [LegalController::class, 'show'])->defaults('document', 'cookies')->name('legal.cookies');
Route::get('/aviso-legal', [LegalController::class, 'show'])->defaults('document', 'notice')->name('legal.notice');

Route::middleware(['auth'])->get('/dashboard', function () {
    return redirect()->route('my-surveys.index');
})->name('dashboard');

// Rutas públicas anónimas para responder encuestas
Route::get('/f/{token}', [PublicSurveyController::class, 'show'])->name('public.surveys.show');
Route::post('/f/{token}', [PublicSurveyController::class, 'submit'])->name('public.surveys.submit');

Route::middleware(['auth'])->prefix('my-surveys')->name('my-surveys.')->group(function () {
    Route::get('/', [SurveyFormController::class, 'index'])->name('index');
    Route::post('/', [SurveyFormController::class, 'store'])->name('store');
    Route::get('/{survey}', [SurveyFormController::class, 'show'])->name('show');
    Route::patch('/{survey}', [SurveyFormController::class, 'update'])->name('update');
    Route::post('/{survey}/publish', [SurveyFormController::class, 'publish'])->name('publish');
    Route::post('/{survey}/close', [SurveyFormController::class, 'close'])->name('close');
    Route::post('/{survey}/duplicate', [SurveyFormController::class, 'duplicate'])->name('duplicate');
    Route::delete('/{survey}', [SurveyFormController::class, 'destroy'])->name('destroy');

    Route::get('/{survey}/summary', [SurveyResultController::class, 'summary'])->name('summary');
    Route::get('/{survey}/responses', [SurveyResultController::class, 'responses'])->name('responses');
    Route::get('/{survey}/export', [SurveyResultController::class, 'exportCsv'])->name('export');
});
