-- site/0006_rental_requests.sql — every rental request sent from the site, as it was when sent (vehicle name,
-- prices and add-ons are copied in, so later changes to a vehicle do not change an old request). The old site
-- only emailed them. Listed in the admin under Requests. Prices are worked out on the server; a VIP request has
-- no price ("Price on Request"), so its totals are NULL.

CREATE TABLE rental_requests (
    id INT UNSIGNED NOT NULL AUTO_INCREMENT PRIMARY KEY,
    created_at DATETIME NOT NULL,
    status VARCHAR(12) NOT NULL DEFAULT 'new',          -- new, confirmed, cancelled
    status_changed_at DATETIME NULL DEFAULT NULL,
    vehicle_id INT NULL DEFAULT NULL,
    vehicle_name VARCHAR(60) NOT NULL,
    vehicle_category VARCHAR(5) NOT NULL DEFAULT '',
    is_vip TINYINT(1) NOT NULL DEFAULT 0,
    pickup_date DATE NOT NULL,
    return_date DATE NOT NULL,
    days SMALLINT UNSIGNED NOT NULL,
    low_days SMALLINT UNSIGNED NOT NULL DEFAULT 0,
    high_days SMALLINT UNSIGNED NOT NULL DEFAULT 0,
    pickup_location VARCHAR(40) NOT NULL,
    pickup_details VARCHAR(200) NOT NULL DEFAULT '',
    name VARCHAR(120) NOT NULL,
    email VARCHAR(190) NOT NULL,
    phone VARCHAR(30) NOT NULL,
    license_number VARCHAR(60) NOT NULL DEFAULT '',
    license_expiry DATE NULL DEFAULT NULL,
    insurance TINYINT(1) NOT NULL DEFAULT 0,
    insurance_per_day DECIMAL(8,2) NOT NULL DEFAULT 0,
    add_ons TEXT NOT NULL,                              -- JSON list of {"name": …, "price_per_day": …}
    vehicle_total DECIMAL(10,2) NULL DEFAULT NULL,
    add_ons_total DECIMAL(10,2) NULL DEFAULT NULL,
    total DECIMAL(10,2) NULL DEFAULT NULL,
    ip VARCHAR(45) NOT NULL DEFAULT '',
    KEY rental_requests_created (created_at),
    KEY rental_requests_status (status, created_at)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
