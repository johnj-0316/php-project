-- Optional email of the admin responsible for a product, set from the admin
-- products page. Length matches the auth email limit in src/config/app.php.

ALTER TABLE products
ADD COLUMN admin_email VARCHAR(50);
