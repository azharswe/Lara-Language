<?php

if (!function_exists('currentLanguage')) {
    function currentLanguage(): string
    {
        return app()->getLocale();
    }
}
