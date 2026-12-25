-- site/0001_baseline.sql — the one table of the old site, read from the live database (tropic57_titi, MariaDB)
-- on 2026-12-25 with SHOW CREATE TABLE, structure only. Before recording it as applied on a server, run
-- `php app/bin/check-schema.php` to confirm the table matches.
--
-- Quirks kept as they are on live (fix them in later, additive migrations if ever needed):
--   * the table is latin1 with utf8mb3 text columns; prices are FLOAT
--   * `category` is the insurance class (C-2 … A-A) or "VIP"; the excess for each class is in vehicle_categories
--     (0003)
--   * `price_week_high` and `price_week_low` are not used by the site (the price of a rental of 2+ days is the
--     daily 2+ day rate, low or high season, for each day)
--
-- On the live server this table already exists, so this file must NOT be run there. Record it as applied
-- instead: php core/bin/migrate.php --mark-applied=site/0001_baseline.sql
-- It does run on a new, empty database (local development), where it creates the table.

CREATE TABLE `vehicles` (
  `id` int(5) NOT NULL AUTO_INCREMENT,
  `showing` tinyint(1) NOT NULL DEFAULT 1,
  `vehicle` varchar(30) CHARACTER SET utf8mb3 COLLATE utf8mb3_unicode_ci NOT NULL,
  `type` varchar(20) CHARACTER SET utf8mb3 COLLATE utf8mb3_unicode_ci NOT NULL,
  `slug` varchar(99) CHARACTER SET utf8mb3 COLLATE utf8mb3_unicode_ci NOT NULL,
  `category` varchar(5) NOT NULL,
  `vip_order` int(11) DEFAULT NULL,
  `price_day` float NOT NULL,
  `price_twoday_high` float NOT NULL,
  `price_week_high` float NOT NULL,
  `price_twoday_low` float NOT NULL,
  `price_week_low` float NOT NULL,
  `insurance` tinyint(4) NOT NULL,
  `people` tinyint(2) NOT NULL,
  `4wd` tinyint(1) NOT NULL,
  `manual` tinyint(1) NOT NULL,
  PRIMARY KEY (`id`)
) ENGINE=InnoDB DEFAULT CHARSET=latin1 COLLATE=latin1_swedish_ci;
