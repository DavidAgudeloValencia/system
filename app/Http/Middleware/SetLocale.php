<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\App;

class SetLocale
{
    private const SUPPORTED = ['es', 'en'];

    public function handle(Request $request, Closure $next)
    {
        $locale = $request->session()->get('locale', config('app.locale', 'es'));

        if (! in_array($locale, self::SUPPORTED, true)) {
            $locale = 'es';
        }

        App::setLocale($locale);

        return $next($request);
    }
}
