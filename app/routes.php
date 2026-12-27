<?php

declare(strict_types=1);

use Core\Admin\AdminRoutes;
use Core\Request;
use Core\Response;
use Core\Router;
use Core\View;

/*
 * URL => page. Page templates live in app/pages/. The vehicles, prices, seasons and add-ons come from the database
 * (edited in the admin); rental requests are stored and emailed (app/data/rental_requests.php), contact messages
 * emailed (app/data/forms.php).
 */

/** A date from the query string: Y-m-d (new links) or m/d/Y (the old site's itinS / itinE), as Y-m-d; '' if neither. */
function query_date(Request $request, string $key, string $oldKey): string
{
    foreach ([[$key, '!Y-m-d'], [$oldKey, '!m/d/Y']] as [$name, $format]) {
        $value = trim((string) $request->query($name));
        $date = $value !== '' ? DateTimeImmutable::createFromFormat($format, $value) : false;
        if ($date !== false) {
            return $date->format('Y-m-d');
        }
    }
    return '';
}

return static function (Router $router): void {
    $router->get('/', static fn (): Response => View::page('home', ['vehicles' => listed_vehicles()]));
    $router->get('/rental-form', static function (Request $request): Response {
        $pickup = query_date($request, 'pickup', 'itinS');
        $tomorrow = (new DateTimeImmutable('tomorrow'))->format('Y-m-d');
        return View::page('rental-form', [
            'vehicles' => listed_vehicles(),
            'selected' => vehicle_by_slug(trim((string) $request->query('v'))),
            'pickup' => $pickup !== '' && $pickup >= $tomorrow ? $pickup : $tomorrow,
            'return' => query_date($request, 'return', 'itinE'),
            'seasons' => low_seasons(),
            'addOns' => add_ons(),
            'categories' => vehicle_categories(),
        ]);
    });
    $router->get('/faq', static fn (): Response => View::page('faq'));
    $router->get('/contact', static fn (): Response => View::page('contact'));

    // JSON endpoints used by public/assets/js/site.js. They only accept JSON, which a form on another site cannot
    // send, so they need no CSRF token. The answers never echo the submission or the office's addresses.
    $json = static fn (bool $ok, string $message, int $status): Response
        => Response::json(['success' => $ok, 'message' => $message, 'status' => $status, 'data' => []], $status);
    $router->post('/api/rental-request', static function (Request $request) use ($json): Response {
        $data = json_body($request);
        if ($data === null) {
            return $json(false, 'error', 400);
        }
        if (($refused = form_guard($request, $data, 'rental')) !== null) {
            return $json(false, ...$refused);
        }
        [$id, $error] = rental_request_submit($data, $request->ip());
        if ($id === null) {
            return $json(false, (string) $error, 422);
        }
        // Stored: success even if the office email failed (the message then asks the customer to call).
        return $json(true, $error ?? 'success', 200);
    });
    $router->post('/api/contact', static function (Request $request) use ($json): Response {
        $data = json_body($request);
        if ($data === null) {
            return $json(false, 'error', 400);
        }
        if (($refused = form_guard($request, $data, 'contact')) !== null) {
            return $json(false, ...$refused);
        }
        $error = contact_send($data);
        return $error === null ? $json(true, 'success', 200) : $json(false, $error, 422);
    });

    // Old addresses (the fixed ones are in app/redirects.php).
    // index.php?page=reservations|faq|antigua: links from the site before the old one.
    $router->get('/index.php', static function (Request $request): Response {
        $to = ['reservations' => '/rental-form', 'faq' => '/faq'][$request->query('page')] ?? '/';
        return Response::redirect($to, 301);
    });
    // The old rental form kept its choice in the query string (?v=, ?itinS=, ?itinE=); /rental-form reads them.
    $router->get('/rental-form.php', static fn (Request $r): Response => old_url_redirect($r, '/rental-form'));
    // Old images: vehicle photos were images/vehicles/<slug>.jpg; the logo, office photos and video moved.
    $router->get('/images/vehicles/{file}', static function (Request $r, array $p): Response {
        $vehicle = vehicle_by_old_image($p['file']);
        return $vehicle !== null ? Response::redirect(vehicle_image_url($vehicle), 301) : Response::notFound();
    });
    $oldImages = [
        'TITI-Logo-White.png' => 'img/titi-logo-white.png',
        'TITI-Logo.png' => 'img/titi-logo.png',
        'TITI-Logo-New.png' => 'img/titi-logo.png',
        'TITI-Office_Photo.jpg' => 'img/titi-office-1.jpg',
        'TITI-Office_Photo2.jpg' => 'img/titi-office-2.jpg',
        'TITI-Office_Photo3.jpg' => 'img/titi-office-3.jpg',
    ];
    $router->get('/images/{file}', static fn (Request $r, array $p): Response
        => isset($oldImages[$p['file']]) ? Response::redirect(asset($oldImages[$p['file']]), 301) : Response::notFound());
    $router->get('/videos/{file}', static fn (): Response => Response::redirect(asset('video/titi-header.mp4'), 301));

    // The admin portal at /admin, defined in app/admin/.
    (require __DIR__ . '/admin/routes.php')(new AdminRoutes($router));
};
