-- site/0005_add_ons.sql — the extras offered on the rental form, charged per day. The old site had one, written
-- into the page: a child seat at $5 a day. Insurance is not here: its daily price is per vehicle
-- (vehicles.insurance).

CREATE TABLE add_ons (
    id INT UNSIGNED NOT NULL AUTO_INCREMENT PRIMARY KEY,
    name VARCHAR(60) NOT NULL,
    price_per_day DECIMAL(8,2) NOT NULL DEFAULT 0,
    showing TINYINT(1) NOT NULL DEFAULT 1,
    position INT UNSIGNED NOT NULL DEFAULT 0
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

INSERT INTO add_ons (name, price_per_day, showing, position) VALUES ('Child Seat', 5.00, 1, 1);
