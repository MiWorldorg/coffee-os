#!/usr/bin/env bash
set -Eeuo pipefail

ROOT_DIR="$(cd "$(dirname "${BASH_SOURCE[0]}")" && pwd)"
cd "$ROOT_DIR"

COMPOSE=(docker compose)

die() {
  printf 'CoffeeOS: %s\n' "$*" >&2
  exit 1
}

require_docker() {
  command -v docker >/dev/null 2>&1 || die "Docker is required. Install Docker Desktop or Docker Engine first."
  docker compose version >/dev/null 2>&1 || die "Docker Compose v2 is required."
  docker info >/dev/null 2>&1 || die "Docker is installed but its daemon is not running."
}

usage() {
  cat <<'HELP'
CoffeeOS local development

Usage:
  ./coffee setup             First-time setup, then start the application
  ./coffee start             Start app, frontend, and database
  ./coffee stop              Stop containers (keep database and dependency data)
  ./coffee restart           Restart application and frontend
  ./coffee status            Show container status
  ./coffee logs [service]    Follow logs (default: app and frontend)
  ./coffee shell             Open a shell in the running PHP container
  ./coffee migrate           Run Laravel database migrations
  ./coffee artisan <args>    Run an Artisan command
  ./coffee composer <args>   Run Composer inside PHP 8.3
  ./coffee npm <args>        Run npm inside Node.js 20
  ./coffee build             Build production frontend assets
  ./coffee test              Run the Laravel test suite
  ./coffee reset             Delete containers AND all named volumes (destructive)
  ./coffee help              Show this help

No host PHP, Composer, Node.js, npm, or MySQL installation is needed.
HELP
}

ensure_env() {
  if [[ ! -f .env ]]; then
    [[ -f .env.example ]] || die ".env.example is missing."
    cp .env.example .env
    printf 'Created .env from .env.example.\n'
  fi
}

setup() {
  require_docker
  ensure_env

  printf '\n[1/7] Building the project PHP 8.3 image...\n'
  "${COMPOSE[@]}" build app

  printf '\n[2/7] Installing PHP dependencies in the container...\n'
  "${COMPOSE[@]}" run --rm --no-deps app composer install

  if ! grep -Eq '^APP_KEY=.+$' .env; then
    printf '\n[3/7] Generating the Laravel application key...\n'
    "${COMPOSE[@]}" run --rm --no-deps app php artisan key:generate
  else
    printf '\n[3/7] Existing APP_KEY found; leaving it unchanged.\n'
  fi

  printf '\n[4/7] Installing frontend dependencies with Node.js 20...\n'
  "${COMPOSE[@]}" run --rm frontend npm ci

  printf '\n[5/7] Starting MySQL and waiting for its health check...\n'
  "${COMPOSE[@]}" up -d --wait db

  printf '\n[6/7] Running migrations and preparing public storage...\n'
  "${COMPOSE[@]}" run --rm --no-deps app php artisan migrate --force
  "${COMPOSE[@]}" run --rm --no-deps app php artisan storage:link

  printf '\n[7/7] Starting CoffeeOS...\n'
  "${COMPOSE[@]}" up -d --wait app frontend

  printf '\nCoffeeOS is running: http://localhost:8000\n'
  printf 'Admin workspace: http://localhost:8000/admin\n'
}

command="${1:-help}"
if [[ $# -gt 0 ]]; then shift; fi

case "$command" in
  setup)
    setup
    ;;
  start|up)
    require_docker
    ensure_env
    "${COMPOSE[@]}" up -d --wait db app frontend
    printf 'CoffeeOS is running: http://localhost:8000\n'
    ;;
  stop|down)
    require_docker
    "${COMPOSE[@]}" down
    ;;
  restart)
    require_docker
    "${COMPOSE[@]}" restart app frontend
    ;;
  status|ps)
    require_docker
    "${COMPOSE[@]}" ps
    ;;
  logs)
    require_docker
    if [[ $# -eq 0 ]]; then
      "${COMPOSE[@]}" logs -f app frontend
    else
      "${COMPOSE[@]}" logs -f "$@"
    fi
    ;;
  shell)
    require_docker
    "${COMPOSE[@]}" exec app bash
    ;;
  migrate)
    require_docker
    "${COMPOSE[@]}" exec app php artisan migrate
    ;;
  artisan)
    require_docker
    [[ $# -gt 0 ]] || die "Usage: ./coffee artisan <command>"
    "${COMPOSE[@]}" exec app php artisan "$@"
    ;;
  composer)
    require_docker
    [[ $# -gt 0 ]] || die "Usage: ./coffee composer <command>"
    "${COMPOSE[@]}" run --rm --no-deps app composer "$@"
    ;;
  npm)
    require_docker
    [[ $# -gt 0 ]] || die "Usage: ./coffee npm <command>"
    "${COMPOSE[@]}" run --rm frontend npm "$@"
    ;;
  build)
    require_docker
    "${COMPOSE[@]}" run --rm frontend npm run build
    ;;
  test)
    require_docker
    printf 'Starting isolated MySQL test database...\n'
    "${COMPOSE[@]}" up -d --wait test-db
    cleanup_test_db() {
      "${COMPOSE[@]}" rm -sfv test-db >/dev/null 2>&1 || true
    }
    trap cleanup_test_db EXIT
    printf 'Running tests against disposable coffeeos_test database...\n'
    "${COMPOSE[@]}" run --rm --no-deps \
      -e APP_ENV=testing \
      -e APP_CONFIG_CACHE=/tmp/coffeeos-test-config.php \
      -e DB_CONNECTION=mysql \
      -e DB_HOST=test-db \
      -e DB_PORT=3306 \
      -e DB_DATABASE=coffeeos_test \
      -e DB_USERNAME=coffeeos_test \
      -e DB_PASSWORD=coffeeos_test_password \
      app php artisan test
    ;;
  reset)
    require_docker
    printf 'This permanently deletes the local MySQL database and dependency volumes.\n'
    read -r -p 'Type RESET to continue: ' confirmation
    [[ "$confirmation" == "RESET" ]] || die "Reset cancelled."
    "${COMPOSE[@]}" down -v --remove-orphans
    printf 'Local containers and named volumes removed. Run ./coffee setup to recreate them.\n'
    ;;
  help|-h|--help)
    usage
    ;;
  *)
    usage >&2
    die "Unknown command: $command"
    ;;
esac
