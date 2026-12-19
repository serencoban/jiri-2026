<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\Response;

class SetLocale
{
    /**
     * Handle an incoming request.
     *
     * @param  Closure(Request): (Response)  $next
     */
    public function handle(Request $request, Closure $next): Response
    {
        if (!session()->has('locale')) {
            session()->put('locale', $request->getPreferredLanguage(['fr', 'en']));
        }
        app()->setLocale(session()->get('locale'));

        return $next($request);
    }
}
