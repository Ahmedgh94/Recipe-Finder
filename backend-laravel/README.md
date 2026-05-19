# Recipe Finder Backend

Laravel API for the Recipe Finder project.

## Overview

This backend provides recipe data, categories, and reviews for the Vue frontend. It uses Laravel, SQLite, and Eloquent models to serve JSON responses for the app.

## Requirements

- PHP 8.2 or newer
- Composer
- SQLite enabled in PHP

## Setup

Install dependencies and prepare the application:

```bash
composer install
copy .env.example .env
php artisan key:generate
php artisan migrate --force
php artisan db:seed --force
```

## Run

Start the development server:

```bash
php artisan serve
```

The API will be available at `http://127.0.0.1:8000`.

## API

The main endpoints used by the frontend are:

- `GET /api/categories` - list all recipe categories
- `GET /api/recipes` - list recipes with search and category filters
- `GET /api/recipes/{recipe}` - show one recipe with details and reviews

## Testing

Run the backend tests with:

```bash
php artisan test
```

## Notes

- The database file is stored in `database/database.sqlite`.
- If you change environment settings, run `php artisan config:clear`.
- The backend is designed to work with the frontend in `../frontend-vue`.
