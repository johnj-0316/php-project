INSERT INTO user_roles (name)
VALUES ('customer'), ('admin')
ON CONFLICT (name) DO NOTHING;

INSERT INTO fulfillment_methods (name)
VALUES ('pickup'), ('delivery')
ON CONFLICT (name) DO NOTHING;

INSERT INTO order_statuses (name)
VALUES
    ('pending'),
    ('confirmed'),
    ('preparing'),
    ('ready'),
    ('completed'),
    ('cancelled')
ON CONFLICT (name) DO NOTHING;

