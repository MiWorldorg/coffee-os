# Phase 9 — Verification and Release Readiness

## Frontend retirement
- Audited the repository tree and searched for Vue component usage and Vue template directives.
- The only Vue component was the unused Laravel example component; no Blade usage of Vue directives/components was found in the repository search.
- Removed the unused Vue example component, Vue app mount, Vue Vite plugin, Vue package, and Vue-specific Tailwind scan path.
- Kept `resources/js/app.js` as a small Bootstrap/Axios entry point for the legacy Laravel authentication shell.
- Promoted the integrated Svelte workspace from the preview route to the authenticated `/admin` dashboard route. The legacy Blade module routes remain available as compatibility pages.

## CI added
The new `.github/workflows/coffeeos-ci.yml` workflow covers:
- Node.js 20 dependency resolution and production asset build.
- npm lockfile synchronization.
- Composer metadata validation and dependency installation.
- PHP syntax checks across `app`, `database`, and `routes`.
- Laravel route registration.
- Database migrations against SQLite.
- Existing automated tests, including login-page availability and guest redirection from the protected admin dashboard.

## Docker-based local development

- Added a PHP 8.3 Docker image with Composer and the required Laravel database/runtime extensions.
- Added Docker Compose services for Laravel, MySQL 8, and Node.js 20/Vite.
- Added named volumes for Composer dependencies, Node dependencies, and persistent local MySQL data.
- Added a Docker ignore file and a step-by-step local setup guide.
- Updated the README to make the isolated Docker workflow the recommended setup, without requiring developers to change their host PHP version.
- Docker configuration is committed but still requires first-run validation on a developer machine.

## Documentation
- Replaced the Laravel starter README with CoffeeOS stack, setup, build, and deployment instructions.
- Updated the architecture and roadmap to reflect the Svelte-first application and remaining release gates.
- Set `APP_NAME=CoffeeOS` in the example environment file.

## Known release gates
This branch is not declared production-ready. The following require a green CI run and a configured staging environment:
- Run migrations against the intended MySQL version and verify backup/restore.
- Reconcile legacy sales/order records and confirm amount units, currency, and reporting rules.
- Decide whether cancelled/refunded orders should contribute to revenue.
- Verify POS stock deduction, adjustment concurrency, order status transitions, and stock movement reconciliation.
- Verify authentication, admin authorization, CSRF, file upload/storage, and route access using real test accounts.
- Run browser-based responsive/accessibility checks for the main workflows.
- Verify deployment configuration, HTTPS, storage permissions, queue/scheduler needs, logs, and rollback procedure.

## Release policy
- Do not tag a release or deploy to production until CI and MySQL staging checks pass.
- Keep all phase pull requests unmerged until their stacked dependency sequence is reviewed.
- Prepare release notes and a version tag only after explicit release sign-off.

## Verification status
GitHub Actions run #19 passed on the final branch head. The reproducible `npm ci` install and production build, Composer validation/install, PHP syntax checks, Laravel route registration, SQLite migrations, and automated tests all completed successfully. No local runtime, MySQL staging, or browser end-to-end verification is claimed by this document.


## Developer command runner

- Added the executable `./coffee` command runner for first-time setup, service lifecycle, logs, shell access, Artisan, Composer, npm, builds, tests, and an explicitly confirmed destructive reset.
- The README now uses `./coffee setup` as the one-command quickstart.
- Docker remains the isolated local development environment; production deployment must use a separately reviewed configuration.
