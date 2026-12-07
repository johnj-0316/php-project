ALTER TABLE customers
    ALTER COLUMN name DROP NOT NULL;

CREATE OR REPLACE FUNCTION create_customer_for_new_user()
RETURNS TRIGGER AS $$
BEGIN
    IF EXISTS (
        SELECT 1
        FROM user_roles
        WHERE user_roles.id = NEW.role_id
          AND user_roles.name = 'customer'
    ) THEN
        INSERT INTO customers (user_id)
        VALUES (NEW.id)
        ON CONFLICT (user_id) DO NOTHING;
    END IF;

    RETURN NEW;
END;
$$ LANGUAGE plpgsql;

CREATE TRIGGER users_create_customer_after_insert
AFTER INSERT ON users
FOR EACH ROW EXECUTE FUNCTION create_customer_for_new_user();

