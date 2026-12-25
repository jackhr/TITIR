<?php

declare(strict_types=1);

use Core\Admin\AdminRoutes;

/*
 * Every URL of the Titi admin portal at /admin. Each route registered on $admin requires a logged-in admin and a
 * valid CSRF token on POST (core enforces both); only routes marked public: true skip the login check.
 * Handlers: app/admin/<topic>.php. Views: app/admin/views/. Menu: views/layout.php.
 */

require __DIR__ . '/admin.php';
require __DIR__ . '/account.php';
require __DIR__ . '/requests.php';
require __DIR__ . '/vehicles.php';
require __DIR__ . '/pricing.php';

return static function (AdminRoutes $admin): void {
    // Account screens (keep these on every site).
    $admin->get('/login', 'admin_login_form', public: true);
    $admin->post('/login', 'admin_login', public: true);
    $admin->post('/logout', 'admin_logout');
    $admin->get('', 'admin_home');
    $admin->get('/password', 'admin_password_form');
    $admin->post('/password', 'admin_password');
    $admin->get('/users', 'admin_users');
    $admin->post('/users', 'admin_user_add');
    $admin->post('/users/{id}/delete', 'admin_user_delete');
    $admin->get('/audit', 'admin_audit');

    // Rental requests from the rental form.
    $admin->get('/requests', 'admin_requests');
    $admin->get('/requests/{id}', 'admin_request');
    $admin->post('/requests/{id}/status', 'admin_request_status');

    // Vehicles: prices, insurance, photo, shown or not; the VIP vehicles' order.
    $admin->get('/vehicles', 'admin_vehicles');
    $admin->post('/vehicles/vip-order', 'admin_vip_order');
    $admin->get('/vehicles/new', 'admin_vehicle_new');
    $admin->post('/vehicles', 'admin_vehicle_create');
    $admin->get('/vehicles/{id}', 'admin_vehicle_edit');
    $admin->post('/vehicles/{id}', 'admin_vehicle_update');
    $admin->post('/vehicles/{id}/delete', 'admin_vehicle_delete');

    // Prices & seasons: low seasons, insurance classes (excess), add-ons.
    $admin->get('/prices', 'admin_prices');
    $admin->post('/prices/seasons', 'admin_season_create');
    $admin->post('/prices/seasons/{id}', 'admin_season_update');
    $admin->post('/prices/seasons/{id}/delete', 'admin_season_delete');
    $admin->post('/prices/classes', 'admin_category_create');
    $admin->post('/prices/classes/{code}', 'admin_category_update');
    $admin->post('/prices/classes/{code}/delete', 'admin_category_delete');
    $admin->post('/prices/add-ons/order', 'admin_add_on_order');
    $admin->post('/prices/add-ons', 'admin_add_on_create');
    $admin->post('/prices/add-ons/{id}', 'admin_add_on_update');
    $admin->post('/prices/add-ons/{id}/delete', 'admin_add_on_delete');
};
