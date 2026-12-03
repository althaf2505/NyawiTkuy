<?php

namespace App\Http\Middleware;

use Carbon\Carbon;
use Closure;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\App;
use Illuminate\Support\Facades\Auth;
use Symfony\Component\HttpFoundation\Response;

class SetLocale
{
    public function handle(Request $request, Closure $next): Response
    {
        $supported = ['id', 'en'];
        $locale = null;

        $sessionLocale = $request->session()->get('locale');
        if (is_string($sessionLocale) && in_array($sessionLocale, $supported, true)) {
            $locale = $sessionLocale;
        }

        if ($locale === null) {
            $cookieLocale = $request->cookie('palmtrade_locale');
            if (is_string($cookieLocale) && in_array($cookieLocale, $supported, true)) {
                $locale = $cookieLocale;
            }
        }

        if ($locale === null && Auth::check()) {
            $userLocale = Auth::user()->preferred_locale;
            if (is_string($userLocale) && in_array($userLocale, $supported, true)) {
                $locale = $userLocale;
            }
        }

        $locale ??= 'id';

        if (! $request->session()->has('locale')) {
            $request->session()->put('locale', $locale);
        }

        App::setLocale($locale);
        Carbon::setLocale($locale);

        return $next($request);
    }
}
