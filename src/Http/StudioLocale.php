<?php

namespace VentureDrake\LaravelCrm\Http;

class StudioLocale
{
    public function handle($request, \Closure $next)
    {
        if (in_array($request->query('lang'), ['fr', 'en'], true)) {
            session(['lang' => $request->query('lang')]);
        }
        app()->setLocale(session('lang', 'fr'));

        return $next($request);
    }
}
