<?php

namespace App\Http\Controllers;

use Illuminate\Http\JsonResponse;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class LocaleController extends Controller
{
    public function update(Request $request): RedirectResponse|JsonResponse
    {
        $validated = $request->validate([
            'locale' => ['required', 'in:id,en'],
        ]);

        $locale = $validated['locale'];

        $request->session()->put('locale', $locale);

        if (Auth::check()) {
            Auth::user()->forceFill(['preferred_locale' => $locale])->save();
        }

        $cookie = cookie('palmtrade_locale', $locale, 60 * 24 * 365);

        if ($request->expectsJson()) {
            return response()->json(['locale' => $locale])->withCookie($cookie);
        }

        return back()->withCookie($cookie);
    }
}
