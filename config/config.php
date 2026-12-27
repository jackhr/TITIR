<?php

declare(strict_types=1);

use Core\Env;

/*
 * Site settings. Values that differ per server (or are secret) come from .env; see .env.example.
 * This file is committed: never put a password or key here.
 */

$env = Env::get('APP_ENV', 'production');
if (!in_array($env, ['production', 'staging', 'local'], true)) {
    throw new RuntimeException('APP_ENV must be production, staging or local');
}

return [
    'app' => [
        'name' => 'Titi Rent-a-Car',                 // shown in the admin and emails
        'env' => $env,
        'url' => rtrim((string) Env::get('APP_URL', ''), '/'),
        'timezone' => 'America/Antigua',
    ],

    'db' => [
        'host' => Env::get('DB_HOST', 'localhost'),
        'port' => (int) Env::get('DB_PORT', '3306'),
        'name' => Env::get('DB_NAME', ''),
        'user' => Env::get('DB_USER', ''),
        'password' => Env::get('DB_PASSWORD', ''),
    ],

    // Outgoing email (Core\Mail). Outside production every message goes to MAIL_REDIRECT_TO, or only to the log.
    'mail' => [
        'driver' => Env::get('MAIL_DRIVER', 'log'),  // brevo, mail or log
        'from' => Env::get('MAIL_FROM', ''),
        'from_name' => Env::get('MAIL_FROM_NAME', ''),
        'redirect_to' => Env::get('MAIL_REDIRECT_TO', ''),
        'brevo_key' => Env::get('BREVO_API_KEY', ''),
    ],

    'session' => [
        'name' => 'titi_session',                    // the admin's login
        'idle_seconds' => 8 * 3600,
    ],

    // Who gets the rental requests and contact messages (comma-separated addresses).
    'notify' => [
        'requests' => Env::get('CONTACT_EMAIL', ''),
    ],

    // hCaptcha on the rental request and contact forms: on when both keys are set (staging uses the test keys).
    'captcha' => [
        'site_key' => Env::get('HCAPTCHA_SITE_KEY', ''),
        'secret_key' => Env::get('HCAPTCHA_SECRET_KEY', ''),
    ],
    // At most this many form submissions per visitor (IP) in this many seconds.
    'forms' => [
        'max_per_window' => (int) Env::get('FORM_RATE_LIMIT_MAX', '15'),
        'window_seconds' => (int) Env::get('FORM_RATE_LIMIT_WINDOW', '900'),
    ],

    // Outside hosts the browser may use (Core\Response): hCaptcha on the two forms.
    'csp' => [
        'script-src' => ['https://hcaptcha.com', 'https://*.hcaptcha.com'],
        'style-src' => ['https://hcaptcha.com', 'https://*.hcaptcha.com'],
        'connect-src' => ['https://hcaptcha.com', 'https://*.hcaptcha.com'],
        'frame-src' => ['https://hcaptcha.com', 'https://*.hcaptcha.com'],
    ],

    // Vehicle photos uploaded in the admin: public/uploads/vehicles/<width>/<file>.
    // Saved as AVIF (falls back to WebP/JPEG if the server cannot write it); the original is kept as JPEG.
    'vehicle_photos' => ['widths' => [700], 'max_bytes' => 15 * 1024 * 1024, 'format' => 'avif'],
];
