<?php

namespace App\Http\Controllers;

use App\Models\Setting;
use Illuminate\Support\Facades\Cache;

class HomeController extends Controller
{
    public function changeLanguage($lang)
    {
        $allowedLanguages = ['en', 'bn', 'ar'];

        abort_unless(in_array($lang, $allowedLanguages, true), 404);

        Setting::query()->firstOrCreate([])->update([
            'language' => $lang,
        ]);

        app()->setLocale($lang);

        return redirect()->back();
    }
}
