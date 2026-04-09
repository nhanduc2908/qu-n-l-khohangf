
ORDER SYSTEM PRO FULL (25 pages + UI + Charts + Auth-ready)

QUICK START:
1) composer create-project laravel/laravel order-pro
2) Copy all files from this ZIP into project (overwrite)
3) Create DB: order_db
4) Update .env:
   DB_DATABASE=order_db
   DB_USERNAME=root
   DB_PASSWORD=
5) Install Auth + build assets:
   composer require laravel/breeze --dev
   php artisan breeze:install
   npm install && npm run dev
6) Migrate & run:
   php artisan migrate
   php artisan serve

URLs:
- /dashboard
- /orders
- /orders/create

FEATURES:
- 25+ pages (orders, items, dashboard, reports, users, settings)
- Admin UI (sidebar like Shopee/Lazada)
- Revenue charts (Chart.js)
- Order CRUD + items + auto total
- Status color (pending/processing/completed)
- Validation (no empty order)
- Auth-ready (Breeze) + role column prepared
