<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Illuminate\Support\Carbon;

class SetLocale
{
    public function handle(Request $request, Closure $next)
    {
        $supported = config('localization.supported_locales', ['en', 'hi', 'gu']);
        $default = config('localization.default', config('app.locale', 'en'));
        $locale = $default;

        $requested = $request->query('lang', $request->query('change_language'));

        if (is_string($requested) && $requested !== '') {
            $locale = in_array($requested, $supported, true) ? $requested : $default;
            session()->put('language', $locale);
        } elseif (session()->has('language')) {
            $sessionLocale = session('language');
            $locale = in_array($sessionLocale, $supported, true) ? $sessionLocale : $default;
            if ($sessionLocale !== $locale) {
                session()->put('language', $locale);
            }
        }

        app()->setLocale($locale);
        Carbon::setLocale($locale);

        return $next($request);
    }
}
