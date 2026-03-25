<<<<<<< HEAD
# car-accessories-store
Modern Laravel-based car accessories e-commerce website with storefront, checkout, and an admin panel at /admin for managing products, categories, brands, and orders.
=======
# Car Accessories Store

Laravel e-commerce website for browsing, filtering, and ordering car accessories, with a dedicated admin panel for managing products, categories, brands, and orders.

## Project Description (GitHub "About")

Modern Laravel-based car accessories e-commerce site with customer storefront, checkout flow, and `/admin` panel for catalog and order management.

## Features

- Storefront home page with featured sections
- Product listing, category pages, and product detail pages
- Browse-by-car flow (brand/model based)
- Cart and checkout with order confirmation
- Contact form
- Admin authentication and dashboard
- Admin CRUD for categories, brands, car models, and products
- Admin order management and status updates

## Tech Stack

- Laravel
- Blade templates
- Tailwind CSS
- SQLite (default) or MySQL

## Requirements

- PHP 8.2+
- Composer
- Node.js 18+ and npm

## Quick Start (Windows)

1. Clone this repository.
2. Run:

```powershell
.\run.ps1
```

This installs dependencies, prepares `.env`, runs migrations/seeds, and starts the app.

Open:
- Storefront: [http://127.0.0.1:8000](http://127.0.0.1:8000)
- Admin login: [http://127.0.0.1:8000/admin](http://127.0.0.1:8000/admin)

## Admin Login (Seeded)

- Email: `admin@caraccessories.com`
- Password: `password`

## Manual Setup

```bash
composer install
copy .env.example .env
php artisan key:generate
type nul > database\database.sqlite
php artisan migrate --seed
npm install
npm run build
php artisan serve
```

## Main Routes

- `/` - Home
- `/shop` - Product listing
- `/product/{slug}` - Product details
- `/cart` - Cart
- `/checkout` - Checkout
- `/admin` - Admin entry point

## License

For personal, educational, or internal project use unless otherwise specified.
>>>>>>> ffd52df (Initial commit: Car Accessories Store Laravel app)
