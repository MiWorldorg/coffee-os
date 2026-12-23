# CoffeeOS - Coffee Shop Management System

A modern, open-source coffee shop management system built with **Laravel 9** (PHP 8+) and **Vue 3/Vite** frontend, using Tailwind CSS and Bootstrap. Manage products, orders, sales, customers, and inventory in one place.

## Table of Contents

- [Quick Start](#quick-start)
- [Tech Stack](#tech-stack)
- [Installation](#installation)
- [Usage](#usage)
- [API Endpoints](#api-endpoints)
- [License](#license)

## Quick Start

To get CoffeeOS running locally:

```bash
# 1. Install PHP dependencies
composer install

# 2. Install JavaScript dependencies
npm install

# 3. Build the frontend
npm run build

# 4. Copy and configure environment file
cp .env.example .env
# Edit .env with your database settings

# 5. Generate application key
php artisan key:generate

# 6. Run migrations
php artisan migrate

# 7. Start the development servers
# Terminal 1: PHP server
php artisan serve

# Terminal 2: Vite dev server (or use npm run dev)
cd frontend && npm run dev
```

Visit `http://localhost:8000` to access the application.

## Tech Stack

- **Backend:** Laravel 9, PHP 8+, MySQL
- **Frontend:** Vue 3, Vite, Tailwind CSS v3, Bootstrap 5
- **Key Packages:** Laravel Sanctum, morilog/jalali (Persian calendar), Laravel Pint
- **Build Tools:** Composer, npm/Vite

## Installation

### Prerequisites

- PHP 8.0 or higher with extensions: `pdo_mysql`, `mbstring`, `tokenizer`, `xml`, `ctype`, `json`
- Node.js 16+ and npm
- MySQL 5.7+ or MariaDB 10.2+

### Steps

1. Clone the repository:
   ```bash
   git clone https://github.com/your-username/coffee-os.git
   cd coffee-os
   ```

2. Install dependencies:
   ```bash
   composer install
   npm install
   npm run build
   ```

3. Configure environment:
   ```bash
   cp .env.example .env
   # Set your database credentials in .env
   ```

4. Generate key and run migrations:
   ```bash
   php artisan key:generate
   php artisan migrate
   ```

5. Start servers:
   ```bash
   php artisan serve  # runs on http://localhost:8000
   # Or use your preferred local server setup
   ```

## Usage

### Admin Dashboard

Access the admin panel at `/admin` (requires authentication). The dashboard provides:

- **Products** - Manage coffee products, prices, and descriptions
- **Customers** - View and manage customer profiles
- **Orders** - Process and track customer orders
- **Sales** - View sales reports and analytics
- **Analytics** - Statistical insights about shop performance
- **Profile** - User profile management

### API Endpoints

The application includes the following API endpoints:

| Endpoint | Method | Description |
|----------|--------|-------------|
| `/api/v1/product` | GET | List all products |
| `/api/v1/send_sms` | POST | Send SMS verification code |
| `/api/v1/verify_sms_code` | POST | Verify SMS code and login/register user |

## API Endpoints

### Products API

```http
GET /api/v1/product
```
Returns a list of all products with their details (id, name, description, price, image location).

### SMS Authentication

```http
POST /api/v1/send_sms
```
Send an SMS verification code to a mobile number.

```http
POST /api/v1/verify_sms_code
```
Verify the SMS code and authenticate or register the user.

## License

CoffeeOS is open-source software licensed under the [MIT license](https://opensource.org/licenses/MIT).

## Contributing

Contributions are welcome! Please feel free to submit a Pull Request. For major changes, please open an issue first to discuss what you would like to change.

---

**Built with ❤️ using Laravel and Vue 3**