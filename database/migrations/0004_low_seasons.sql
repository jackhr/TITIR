-- site/0004_low_seasons.sql — the low-season periods, the same every year (month-day to month-day, both days
-- included). A rental of 2+ days pays the low or high 2+ day rate for each day by the day's season. These were
-- written into the old site's code (rental-form.php and js/page-rentalform.js); they are edited in the admin now.

CREATE TABLE low_seasons (
    id INT UNSIGNED NOT NULL AUTO_INCREMENT PRIMARY KEY,
    start_md CHAR(5) NOT NULL,      -- MM-DD
    end_md CHAR(5) NOT NULL,        -- MM-DD, on or after start_md
    label VARCHAR(60) NOT NULL DEFAULT ''
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

INSERT INTO low_seasons (start_md, end_md, label) VALUES
    ('06-01', '07-14', 'Early summer'),
    ('08-16', '10-31', 'Late summer and autumn');
