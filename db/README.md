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

## Admin account

Do not put a plain-text admin password in a seed file. Generate the hash with PHP's `password_hash()` and insert the resulting hash into `admins` when the admin feature is implemented.

