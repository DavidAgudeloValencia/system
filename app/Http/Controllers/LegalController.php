<?php

namespace App\Http\Controllers;

use Inertia\Inertia;
use Inertia\Response;

class LegalController extends Controller
{
    /**
     * Renderiza una de las páginas legales (términos, privacidad, cookies, aviso legal)
     * en el idioma activo según la sesión.
     */
    public function show(string $document): Response
    {
        /** @var array<string, mixed> $legal */
        $legal = __('legal');

        abort_unless(is_array($legal) && isset($legal['documents'][$document]), 404);

        $index = [];
        foreach ($legal['documents'] as $key => $doc) {
            $index[] = [
                'key' => $key,
                'label' => $doc['label'],
                'number' => $doc['number'],
                'title' => $doc['title'],
            ];
        }

        return Inertia::render('Legal', [
            'documentKey' => $document,
            'document' => $legal['documents'][$document],
            'documents' => $index,
            'common' => $legal['common'],
        ]);
    }
}
