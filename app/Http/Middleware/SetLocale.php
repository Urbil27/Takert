<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\App;
use Symfony\Component\HttpFoundation\Response;

class SetLocale
{
    public function handle(Request $request, Closure $next): Response
    {
        $preferredLanguage = $request->getLanguages()[0] ?? 'en';
        $locale = str_starts_with(strtolower($preferredLanguage), 'es') ? 'es' : 'en';

        App::setLocale($locale);

        $response = $next($request);
        $varyHeaders = array_filter(array_map('trim', explode(',', $response->headers->get('Vary', ''))));
        $normalizedVaryHeaders = array_map('strtolower', $varyHeaders);

        if (! in_array('*', $varyHeaders, true) && ! in_array('accept-language', $normalizedVaryHeaders, true)) {
            $varyHeaders[] = 'Accept-Language';
            $response->headers->set('Vary', implode(', ', $varyHeaders));
        }

        return $response;
    }
}
