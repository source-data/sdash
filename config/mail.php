<?php

/*
|--------------------------------------------------------------------------
| Mail
|--------------------------------------------------------------------------
|
| Only the settings that differ from the framework defaults are listed here.
| MAIL_DRIVER and MAIL_ENCRYPTION are the pre-Laravel 9 names still used in
| existing .env files; MAIL_MAILER and MAIL_SCHEME take precedence when set.
|
*/

return [

    'default' => env('MAIL_MAILER', env('MAIL_DRIVER', 'smtp')),

    'mailers' => [
        'smtp' => [
            'transport' => 'smtp',
            // "smtps" = implicit TLS (port 465); "smtp" upgrades via STARTTLS when the server offers it
            'scheme' => env('MAIL_SCHEME', env('MAIL_ENCRYPTION') === 'ssl' ? 'smtps' : null),
            // Existing installations defaulted to mandatory TLS when MAIL_ENCRYPTION was omitted.
            'require_tls' => (bool) env('MAIL_REQUIRE_TLS', env('MAIL_ENCRYPTION', 'tls') === 'tls'),
            'url' => env('MAIL_URL'),
            'host' => env('MAIL_HOST', 'smtp.mailgun.org'),
            'port' => env('MAIL_PORT', 587),
            'username' => env('MAIL_USERNAME'),
            'password' => env('MAIL_PASSWORD'),
            'timeout' => null,
            'local_domain' => env('MAIL_EHLO_DOMAIN', parse_url((string) env('APP_URL', 'http://localhost'), PHP_URL_HOST)),
        ],
    ],

    'from' => [
        'address' => env('MAIL_FROM_ADDRESS', 'hello@example.com'),
        'name' => env('MAIL_FROM_NAME', 'Example'),
    ],

];
