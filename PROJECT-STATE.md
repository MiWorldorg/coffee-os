# coffee-os Project State

## Project Overview
A coffee shop management system built with **Laravel 9** (PHP 8+) and **Vue 3/Vite** frontend, using Tailwind CSS and Bootstrap. Includes MySQL configuration, Laravel Sanctum for API tokens, and Jalali (Persian calendar) date package.

## Tech Stack
- **Backend:** Laravel 9, PHP 8+, MySQL
- **Frontend:** Vue 3, Vite, Tailwind CSS v3, Bootstrap 5
- **Key Packages:** Laravel Sanctum, morilog/jalali, Laravel Pint, Pest PHP
- **Build Tools:** Composer, npm/Vite

## Current State
- **Cloned:** ✅ `~/portfolio-work/coffee-os`
- **Branch:** `master` (default branch per GitHub)
- **Dependencies:** ❌ `vendor` and `node_modules` missing
- **Environment:** ❌ `.env` file missing (`.env.example` exists)
- **Database:** Not configured
- **Tests:** Framework example tests only, no meaningful coverage
- **Build:** Cannot run without dependencies installed

## Issues Found
1. Missing `vendor` directory (Composer dependencies not installed)
2. Missing `node_modules` directory (Node dependencies not installed)
3. Missing `.env` file
4. No root route defined in `routes/web.php` (feature test expects `/` to return 200 but no route exists)
5. SMS API `verifySms()` has incomplete invalid-code response handling
6. README is still Laravel default documentation (needs coffee-os setup docs)
7. Database seeder has no application data seeded

## What's Needed to Make Functional
1. `composer install` - install PHP dependencies
2. `npm install` - install JS dependencies
3. Create `.env` from `.env.example` and configure database
4. Run database migrations
5. Fix missing root route in `routes/web.php`
6. Fix SMS API response handling in `AuthApiController.php`
7. Replace README with project setup and usage instructions
8. Seed database or document required data

## Effort Estimate
**Medium** for a working local MVP (assuming existing admin screens and core controllers are substantially complete). Could become **large** if including production readiness, broader automated tests, security hardening, or complete customer-facing storefront.

## Next Steps (pending user approval)
- Install dependencies and configure environment
- Fix identified issues
- Determine scope of work
