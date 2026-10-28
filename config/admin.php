<?php

return [

    /*
    |--------------------------------------------------------------------------
    | Admin Panel Path
    |--------------------------------------------------------------------------
    |
    | The URL segment the admin panel (and its login page) lives under. Keep
    | it long and unguessable in production: nothing on the public site links
    | to it, and /admin, /login and /register all return 404. Change it at
    | any time in .env; existing sessions keep working.
    |
    */

    'path' => env('ADMIN_PATH', 'admin'),

    /*
    |--------------------------------------------------------------------------
    | Admin Panel Locale
    |--------------------------------------------------------------------------
    |
    | The interface language of the admin panel. Content is still edited in
    | every site locale through the 한국어 / English tabs on each field.
    |
    */

    'locale' => env('ADMIN_LOCALE', 'en'),

    /*
    |--------------------------------------------------------------------------
    | Reserved Page Slugs
    |--------------------------------------------------------------------------
    |
    | Page slugs that would collide with application routes. The admin path
    | is always reserved on top of these.
    |
    */

    'reserved_slugs' => ['home', 'locale', 'storage', 'build', 'up', 'livewire', 'filament', 'login', 'register', 'logout', 'dashboard'],

    /*
    |--------------------------------------------------------------------------
    | First Super Admin
    |--------------------------------------------------------------------------
    |
    | The account `php artisan db:seed` creates. Leave the password empty in
    | production and run `php artisan make:filament-user` instead.
    |
    */

    'seed_admin' => [
        'name' => env('ADMIN_NAME', 'HCDL Admin'),
        'email' => env('ADMIN_EMAIL'),
        'password' => env('ADMIN_PASSWORD'),
    ],

    /*
    |--------------------------------------------------------------------------
    | Future Hardening (not enabled yet)
    |--------------------------------------------------------------------------
    |
    | Filament already throttles repeated failed logins. When the lab wants
    | more protection, these are the planned extension points:
    |
    | - Two-factor authentication: enable ->multiFactorAuthentication() in
    |   App\Providers\Filament\AdminPanelProvider (see the comment there).
    | - IP allowlist: fill 'allowed_ips' and add a middleware to the panel
    |   that aborts with 404 for any other address.
    |
    */

    // 'allowed_ips' => array_filter(explode(',', (string) env('ADMIN_ALLOWED_IPS', ''))),

];
