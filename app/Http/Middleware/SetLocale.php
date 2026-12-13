<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\Response;

/**
 * One place that decides the page language (en | fa).
 * Priority: {locale} route segment, ?lang=, saved session choice, config('app.locale').
 */
class SetLocale
{
    public const SUPPORTED = ['en', 'fa'];

    public function handle(Request $request, Closure $next): Response
    {
        $candidates = [
            $request->route('locale'),
            $request->query('lang'),
            $request->session()->get('locale'),
            config('app.locale'),
        ];

        $locale = collect($candidates)->first(fn ($value) => is_string($value) && in_array($value, self::SUPPORTED, true)) ?? 'en';

        if ($request->route('locale') || $request->query('lang')) {
            $request->session()->put('locale', $locale);
        }

        app()->setLocale($locale);

        return $next($request);
    }
}
