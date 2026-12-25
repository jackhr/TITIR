-- site/0002_vehicles_image.sql — each vehicle's photo, uploaded in the admin (public/uploads/vehicles/700/<image>).
-- The old site read images/vehicles/<slug>.jpg; app/bin/import-vehicle-photos.php copies those in once.
-- Only adds a column: the old site never reads it.

ALTER TABLE vehicles ADD COLUMN image VARCHAR(120) NULL DEFAULT NULL AFTER slug;
