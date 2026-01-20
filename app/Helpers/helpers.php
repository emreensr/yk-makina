<?php

if (!function_exists('localized_route')) {
    function localized_route(string $name, mixed $parameters = []): string
    {
        $locale = app()->getLocale();
        $localizedName = $locale === 'en' ? $name . '.en' : $name;

        if (\Illuminate\Support\Facades\Route::has($localizedName)) {
            return route($localizedName, $parameters);
        }

        return route($name, $parameters);
    }
}
