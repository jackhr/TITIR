-- site/0003_vehicle_categories.sql — the insurance classes a vehicle belongs to (vehicles.category) and the excess
-- shown with the insurance option on the rental form ("Available for damage in excess of $…"). These were
-- written into the old site's script (js/page-rentalform.js); they are edited in the admin now.
-- Any other class showed $1,500 on the old site.

CREATE TABLE vehicle_categories (
    code VARCHAR(5) NOT NULL PRIMARY KEY,
    excess INT UNSIGNED NOT NULL DEFAULT 0,
    position INT UNSIGNED NOT NULL DEFAULT 0
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

INSERT INTO vehicle_categories (code, excess, position) VALUES
    ('C-2', 1500, 1), ('C-1', 1500, 2), ('B-2', 1800, 3), ('B-1', 2300, 4), ('A-3', 2800, 5),
    ('A-2', 2800, 6), ('AA-1', 3000, 7), ('A-1', 3500, 8), ('A-A', 4000, 9), ('VIP', 0, 10);
