<?php

namespace App\Http\Middleware;

use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Str;
use Inertia\Middleware;
use Tighten\Ziggy\Ziggy;

class HandleInertiaRequests extends Middleware
{
    /**
     * The root template that is loaded on the first page visit.
     *
     * @var string
     */
    protected $rootView = 'app';

    /**
     * Determine the current asset version.
     *
     * @param  \Illuminate\Http\Request  $request
     * @return string|null
     */
    public function version(Request $request)
    {
        return parent::version($request);
    }

    /**
     * Define the props that are shared by default.
     *
     * @param  \Illuminate\Http\Request  $request
     * @return mixed[]
     */
    public function share(Request $request)
    {
        return array_merge(parent::share($request), [
            'auth' => [
                'user' => $request->user(),
            ],
            'locale' => app()->getLocale(),
            'translations' => __('survey'),
            'seo' => fn () => $this->seoFor($request),
            'adsense' => [
                'client' => config('services.adsense.client'),
                'slot_home' => config('services.adsense.slot_home'),
                'slot_survey' => config('services.adsense.slot_survey'),
            ],
            'ziggy' => function () use ($request) {
                return array_merge((new Ziggy())->toArray(), [
                    'location' => $request->url(),
                ]);
            },
        ]);
    }

    /**
     * Metadatos SEO por ruta para que también viajen en el HTML inicial
     * (los rastreadores no siempre ejecutan JavaScript). Las vistas privadas
     * y las encuestas públicas quedan fuera de los buscadores.
     */
    private function seoFor(Request $request): array
    {
        $routeName = (string) ($request->route()?->getName() ?? '');
        $baseUrl = rtrim((string) (config('app.url') ?: url('/')), '/');
        $locale = app()->getLocale() === 'en' ? 'en' : 'es';
        $inLanguage = $locale === 'en' ? 'en' : 'es-CO';
        $description = __('survey.seo_description');

        $default = [
            'title' => __('survey.seo_title'),
            'description' => $description,
            'keywords' => __('survey.seo_keywords'),
            'canonical' => null,
            'robots' => 'noindex, nofollow',
            'image' => $baseUrl . '/og-systemforms.png',
            'type' => 'website',
            'locale' => $locale === 'en' ? 'en_US' : 'es_CO',
            'json_ld' => null,
        ];

        if ($routeName === 'home') {
            return array_merge($default, [
                'canonical' => $baseUrl . '/',
                'robots' => 'index, follow, max-image-preview:large, max-snippet:-1, max-video-preview:-1',
                'json_ld' => $this->homeJsonLd($baseUrl, $inLanguage, $description),
            ]);
        }

        if (str_starts_with($routeName, 'legal.')) {
            $documentKey = (string) $request->route('document');
            $legal = __('legal');
            $document = $legal['documents'][$documentKey] ?? null;

            if (is_array($document)) {
                $label = $legal['common']['labels'][$documentKey] ?? 'SystemForms';
                $summary = trim((string) preg_replace('/\s+/', ' ', (string) ($document['summary'] ?? '')));
                $summary = $summary !== '' ? Str::limit($summary, 157) : $description;
                $title = $label . ' — SystemForms';
                $paths = [
                    'terms' => '/terminos',
                    'privacy' => '/privacidad',
                    'cookies' => '/cookies',
                    'notice' => '/aviso-legal',
                ];
                $url = $baseUrl . ($paths[$documentKey] ?? route($routeName));

                return array_merge($default, [
                    'title' => $title,
                    'description' => $summary,
                    'canonical' => $url,
                    'robots' => 'index, follow',
                    'json_ld' => [
                        '@context' => 'https://schema.org',
                        '@type' => 'WebPage',
                        'name' => $title,
                        'description' => $summary,
                        'url' => $url,
                        'inLanguage' => $inLanguage,
                        'isPartOf' => [
                            '@type' => 'WebSite',
                            'name' => 'SystemForms',
                            'url' => $baseUrl . '/',
                        ],
                    ],
                ]);
            }
        }

        if ($routeName === 'public.surveys.show') {
            return array_merge($default, [
                'title' => $locale === 'en'
                    ? 'Anonymous survey — SystemForms'
                    : 'Encuesta anónima — SystemForms',
                'description' => __('survey.seo_survey_description'),
                'robots' => 'noindex, nofollow, noarchive',
                'canonical' => null,
            ]);
        }

        // Login, registro, panel, perfil y demás vistas privadas: no indexar.
        return $default;
    }

    private function homeJsonLd(string $baseUrl, string $inLanguage, string $description): array
    {
        $features = collect(__('survey.features'))
            ->pluck('title')
            ->filter()
            ->values()
            ->all();

        return [
            '@context' => 'https://schema.org',
            '@graph' => [
                [
                    '@type' => 'WebSite',
                    '@id' => $baseUrl . '/#website',
                    'url' => $baseUrl . '/',
                    'name' => 'SystemForms',
                    'description' => $description,
                    'inLanguage' => $inLanguage,
                    'publisher' => ['@id' => $baseUrl . '/#organization'],
                ],
                [
                    '@type' => 'Organization',
                    '@id' => $baseUrl . '/#organization',
                    'name' => 'SystemForms',
                    'url' => $baseUrl . '/',
                    'logo' => $baseUrl . '/icon-512.png',
                    'email' => 'david.agudelo.valencia@gmail.com',
                    'founder' => [
                        '@type' => 'Person',
                        'name' => 'David Agudelo Valencia',
                        'url' => 'https://www.linkedin.com/in/david-agudelo-valencia/',
                    ],
                ],
                [
                    '@type' => 'SoftwareApplication',
                    '@id' => $baseUrl . '/#app',
                    'name' => 'SystemForms',
                    'url' => $baseUrl . '/',
                    'description' => $description,
                    'applicationCategory' => 'BusinessApplication',
                    'operatingSystem' => 'Web',
                    'browserRequirements' => 'Requires JavaScript',
                    'inLanguage' => ['es', 'en'],
                    'featureList' => $features,
                    'offers' => [
                        '@type' => 'Offer',
                        'price' => '0',
                        'priceCurrency' => 'USD',
                    ],
                    'author' => ['@id' => $baseUrl . '/#organization'],
                ],
            ],
        ];
    }
}
