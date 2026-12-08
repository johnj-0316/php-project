DELETE FROM users
WHERE email LIKE '%@meluvfud';

ALTER TABLE users
DROP CONSTRAINT users_email_format_check;

ALTER TABLE users
ADD CONSTRAINT users_email_format_check
    CHECK (email ~ '^[^[:space:]@]+@[^[:space:]@]+\.[^[:space:]@]+$');
