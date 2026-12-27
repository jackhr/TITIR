-- site/0007_form_attempts.sql — the rate limit on the rental request and contact forms (app/data/forms.php): one
-- row per submission, kept for a day. Only adds a table: the old site never reads it.

CREATE TABLE form_attempts (
    id BIGINT UNSIGNED NOT NULL AUTO_INCREMENT PRIMARY KEY,
    scope VARCHAR(32) NOT NULL,
    ip VARCHAR(45) NOT NULL,
    attempted_at DATETIME NOT NULL,
    KEY form_attempts_lookup (scope, ip, attempted_at)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
