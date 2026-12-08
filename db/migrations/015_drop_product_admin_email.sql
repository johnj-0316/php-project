-- Order notifications now go to admin accounts (users with the admin role),
-- so the per-product admin email from 014 is no longer used.

ALTER TABLE products
DROP COLUMN IF EXISTS admin_email;
