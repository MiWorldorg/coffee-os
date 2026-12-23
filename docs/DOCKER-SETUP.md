# CoffeeOS local development with Docker

Docker Compose is the standard local development environment for CoffeeOS. The `./coffee` command runner wraps common operations so contributors do not need to memorize Docker commands.

## Requirements

- Docker Engine or Docker Desktop with Docker Compose v2.
- Git.

No host PHP, Composer, Node.js, npm, or MySQL installation is required.

## First-time setup

From the repository root, run:

```bash
./coffee setup
```

The command runner performs the following steps:

1. Creates `.env` from `.env.example` if it does not exist.
2. Builds the project PHP 8.3 image.
3. Installs Composer dependencies inside the PHP container.
4. Generates `APP_KEY` only if the existing `.env` does not already contain one.
5. Installs frontend dependencies using Node.js 20.
6. Starts MySQL and waits for its health check.
7. Runs Laravel migrations and creates the public storage link.
8. Starts Laravel and Vite.

Your host PHP installation is not changed. Open [http://localhost:8000](http://localhost:8000) to sign in; after authentication, CoffeeOS opens the admin dashboard at `/admin`. Port `5173` serves Vite frontend assets and redirects its root page to the application.

## Command reference

Run `./coffee help` for the built-in help.

| Command | Action |
|---|---|
| `./coffee setup` | Initialize dependencies/database and start the stack |
| `./coffee start` | Start all Compose services |
| `./coffee stop` | Stop services and preserve volumes |
| `./coffee restart` | Restart app and frontend |
| `./coffee status` | Show Compose service status |
| `./coffee logs [service]` | Follow logs |
| `./coffee shell` | Open Bash in the PHP container |
| `./coffee migrate` | Apply pending migrations |
| `./coffee artisan <args>` | Run Artisan commands |
| `./coffee composer <args>` | Run Composer in the PHP container |
| `./coffee npm <args>` | Run npm in the Node container |
| `./coffee build` | Build production frontend assets |
| `./coffee test` | Run Laravel tests |
| `./coffee reset` | Delete all Compose containers and named volumes after explicit confirmation |

Examples:

```bash
./coffee artisan route:list
./coffee artisan optimize:clear
./coffee composer require vendor/package
./coffee npm run lint
./coffee logs db
```

## Services and images

- `app`: project PHP 8.3 CLI image with Composer and Laravel runtime extensions.
- `frontend`: Node.js 20 container for Vite and npm.
- `db`: MySQL 8.0 with a health check.

The app and frontend source directories are bind-mounted for live development. Composer dependencies, npm dependencies, and MySQL data use named Docker volumes.

## Database connection

Inside Compose, Laravel connects to MySQL at hostname `db`, port `3306`. From the host machine, MySQL is exposed at `127.0.0.1:3307`.

The default credentials in `compose.yaml` are for local development only. Do not reuse them outside a disposable local environment.

## Persistence and reset

`./coffee stop` preserves database and dependency volumes.

To completely reset the local environment, run:

```bash
./coffee reset
```

The command asks for the exact confirmation `RESET` before deleting volumes. This permanently deletes the local MySQL database and the named dependency volumes.

## Authentication note

The Svelte workspace is protected by the existing `auth` and `admin` middleware. A fresh database may not contain an administrator account. Use the application's existing account creation/admin process; this setup does not create or bypass an admin user.

## Production note

This Compose configuration is for local development. A production deployment should use a separately reviewed production image/configuration, non-root runtime, secret management, health checks, persistent storage, TLS termination, backups, and a documented rollback procedure.


## Running tests safely

Run:

```bash
./coffee test
```

The command starts a separate, disposable MySQL 8 test container named by the Compose service `test-db`, runs the Laravel suite against the isolated `coffeeos_test` database, and removes that container afterward. It does not connect to or reset your normal `coffeeos` development database. The test database has no persistent volume; its contents are discarded when the command finishes.
