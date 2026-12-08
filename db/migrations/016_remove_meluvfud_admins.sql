-- Admins are no longer created from @meluvfud emails. Remove those accounts
-- (they have no orders) and restore the real-address-only rule from 007.
-- Deleting a user cascades to its customer profile, addresses, cart, and sessions.

DELETE FROM users
WHERE email LIKE '%@meluvfud';

ALTER TABLE users
DROP CONSTRAINT users_email_format_check;

ALTER TABLE users
ADD CONSTRAINT users_email_format_check
    CHECK (email ~ '^[^[:space:]@]+@[^[:space:]@]+\.[^[:space:]@]+$');
