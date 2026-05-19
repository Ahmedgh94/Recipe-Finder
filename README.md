# Recipe Finder Project

This project has two parts:
- `backend-laravel/` for the Laravel API
- `frontend-vue/` for the Vue frontend

## How to run the backend

Open a terminal in `backend-laravel` and run:

```bash
composer install
copy .env.example .env
php artisan key:generate
php artisan migrate --force
php artisan db:seed --force
php artisan serve
```

The backend will run at `http://127.0.0.1:8000`.

## How to run the frontend

Open a second terminal in `frontend-vue` and run:

```bash
npm install
npm run dev
```

The frontend will run at `http://localhost:5173`.

## API connection

The frontend is set up to talk to the Laravel API at:

```env
VITE_API_BASE_URL=http://127.0.0.1:8000/api
```

## Open the app

1. Start the backend.
2. Start the frontend.
3. Open `http://localhost:5173` in your browser.
