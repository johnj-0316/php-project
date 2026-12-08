UPDATE users
SET role_id = (
    SELECT id
    FROM user_roles
    WHERE name = 'admin'
)
WHERE email LIKE '%@meluvfud';

CREATE OR REPLACE FUNCTION create_customer_for_new_user()
RETURNS TRIGGER AS $$
BEGIN
    INSERT INTO customers (user_id)
    VALUES (NEW.id)
    ON CONFLICT (user_id) DO NOTHING;

    RETURN NEW;
END;
$$ LANGUAGE plpgsql;

INSERT INTO customers (user_id)
SELECT users.id
FROM users
LEFT JOIN customers ON customers.user_id = users.id
WHERE customers.id IS NULL
ON CONFLICT (user_id) DO NOTHING;
