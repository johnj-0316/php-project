ALTER TABLE users
    ADD CONSTRAINT users_email_length_check
        CHECK (CHAR_LENGTH(email) BETWEEN 15 AND 50),
    ADD CONSTRAINT users_email_format_check
        CHECK (email ~ '^[^[:space:]@]+@[^[:space:]@]+\.[^[:space:]@]+$'),
    ADD CONSTRAINT users_password_hash_not_empty_check
        CHECK (CHAR_LENGTH(password_hash) > 0);

