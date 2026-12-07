CREATE TABLE orders (
    id                    BIGSERIAL PRIMARY KEY,
    order_number          VARCHAR(30) NOT NULL UNIQUE,
    customer_id           BIGINT NOT NULL REFERENCES customers(id) ON DELETE RESTRICT,
    fulfillment_method_id SMALLINT NOT NULL REFERENCES fulfillment_methods(id) ON DELETE RESTRICT,
    status_id             SMALLINT NOT NULL REFERENCES order_statuses(id) ON DELETE RESTRICT,
    delivery_address_id   BIGINT REFERENCES customer_addresses(id) ON DELETE RESTRICT,
    tax_rate              NUMERIC(6, 5) NOT NULL DEFAULT 0 CHECK (tax_rate >= 0),
    customer_notes        TEXT,
    created_at            TIMESTAMPTZ NOT NULL DEFAULT CURRENT_TIMESTAMP,
    updated_at            TIMESTAMPTZ NOT NULL DEFAULT CURRENT_TIMESTAMP
);

CREATE TABLE order_items (
    id              BIGSERIAL PRIMARY KEY,
    order_id        BIGINT NOT NULL REFERENCES orders(id) ON DELETE CASCADE,
    product_id      BIGINT NOT NULL REFERENCES products(id) ON DELETE RESTRICT,
    unit_price      NUMERIC(10, 2) NOT NULL CHECK (unit_price >= 0),
    quantity        INTEGER NOT NULL CHECK (quantity > 0),
    special_request TEXT,
    UNIQUE (order_id, product_id)
);

