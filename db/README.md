# Database

This directory contains the PostgreSQL schema, lookup data, connection code, and command-line scripts.

## Structure

- `config/database.php`: creates the shared PDO connection.
- `credentials/.env.example`: safe credential template.
- `credentials/.env`: real credentials; ignored by Git.
- `migrations/`: ordered schema changes.
- `seeds/`: repeatable lookup data.
- `scripts/migrate.php`: applies migrations once in filename order.
- `scripts/seed.php`: loads repeatable seed data.

## Configure

Copy `credentials/.env.example` to `credentials/.env` and set `DATABASE_URL`.

- With XAMPP, use the Render PostgreSQL **External Database URL**.
- On the Render web service, add `DATABASE_URL` in the Environment page and use the PostgreSQL **Internal Database URL**. A credential file is not required on Render.

Do not commit the completed `.env` file.

## Run with XAMPP PHP

From the repository root:

```sh
/Applications/XAMPP/xamppfiles/bin/php db/scripts/migrate.php
/Applications/XAMPP/xamppfiles/bin/php db/scripts/seed.php
```

Migrations are transactional and recorded in `schema_migrations`. Running the migration command again skips migrations already applied.

## User authentication

All customers and administrators authenticate through `users` with a lowercase email
address and a password. Authorization comes from the related `user_roles` row rather
than from a separate administrator login table.

Never store or seed plain-text passwords. Generate `users.password_hash` with PHP's
`password_hash()` and verify login attempts with `password_verify()`.

Authenticated sessions are stored in `user_sessions`. Store a SHA-256 hash of the
random session token in `session_id_hash`, never the raw token. The raw token belongs
only in the browser's secure, HTTP-only cookie. Expired sessions can be removed with:

```sql
DELETE FROM user_sessions WHERE expires_at <= CURRENT_TIMESTAMP;
```

