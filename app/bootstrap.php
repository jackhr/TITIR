<?php

declare(strict_types=1);

// Loads core (autoloader, .env, config/config.php, error handling) and this site's data functions.
require dirname(__DIR__) . '/core/bootstrap.php';
require __DIR__ . '/data/requests.php';
require __DIR__ . '/data/vehicles.php';
require __DIR__ . '/data/pricing.php';
require __DIR__ . '/data/forms.php';
require __DIR__ . '/data/rental_requests.php';
