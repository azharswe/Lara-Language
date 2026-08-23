<?php

namespace App\Http\Middleware;

use App\Models\Setting;
use Closure;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\Response;

class SetLocale
{
    public function handle(Request $request, Closure $next): Response
    {
        $language = Setting::query()->value('language') ?? 'en';

        $allowedLanguages = ['en', 'bn', 'ar'];

        if (!in_array($language, $allowedLanguages, true)) {
            $language = 'en';
        }

        app()->setLocale($language);

        return $next($request);
    }
}
