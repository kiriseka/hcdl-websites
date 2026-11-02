<?php

namespace App\Http\Middleware;

use App\Support\Localized;
use Closure;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\App;
use Symfony\Component\HttpFoundation\Response;

class SetLocale
{
    public const SESSION_KEY = 'locale';

    /**
     * Apply the visitor's chosen site language, stored in the session by the language switch.
     *
     * @param  Closure(Request): (Response)  $next
     */
    public function handle(Request $request, Closure $next): Response
    {
        $locale = $request->session()->get(self::SESSION_KEY);

        if (is_string($locale) && array_key_exists($locale, Localized::locales())) {
            App::setLocale($locale);
        }

        return $next($request);
    }
}
