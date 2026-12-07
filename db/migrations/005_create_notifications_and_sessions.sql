CREATE TABLE order_notifications (
    id                BIGSERIAL PRIMARY KEY,
    order_id          BIGINT NOT NULL REFERENCES orders(id) ON DELETE CASCADE,
    notification_type VARCHAR(30) NOT NULL,
    recipient_email   VARCHAR(255) NOT NULL,
    sent_at           TIMESTAMPTZ,
    created_at        TIMESTAMPTZ NOT NULL DEFAULT CURRENT_TIMESTAMP
);

CREATE TABLE user_sessions (
    session_id_hash CHAR(64) PRIMARY KEY
                             CHECK (LENGTH(session_id_hash) = 64),
    user_id         BIGINT NOT NULL REFERENCES users(id) ON DELETE CASCADE,
    expires_at      TIMESTAMPTZ NOT NULL
);

