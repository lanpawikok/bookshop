# CLAUDE.md

This file provides guidance to Claude Code (claude.ai/code) when working with code in this repository.

## What this is

Laravel 10 web app — "BOOKSHOP", an online bookstore storefront + admin/cashier panel. This repo is a **thin HTTP front-end only**: it renders Blade pages and proxies all data to a separate backend API hardcoded at `http://localhost:8000/api` via `Illuminate\Support\Facades\Http`. There is no app-specific database schema, ORM usage, or API implementation in this repo — the stock `users` migration and empty `routes/api.php` are untouched Laravel skeleton. All user-facing text is Indonesian.

The app only works when that external API is running. Almost every controller wraps its API calls in `try/catch` and falls back to empty arrays on connection failure.

## Commands

```sh
composer install            # install PHP deps
php artisan serve           # serve the web app (defaults to :8000 — use --port=8001 since the API occupies 8000)
php artisan test            # run test suite (only skeleton tests exist)
vendor/bin/pint             # code style (laravel/pint)
npm install && npm run dev  # Vite dev server — present but NOT wired into any Blade view
```

- The app is served by `php artisan serve`; the backend API it calls must already be on `http://localhost:8000`.
- `.env` DB settings are stock defaults and unused — no `migrate` is needed for this app's features.

## Architecture

**Data flow.** Controllers call the external API with `Http::get/post/put/delete`, forwarding the session token via `authenticate()` / `withToken($token)`. JSON arrives as `['data' => [...]]`; controllers read `$response->json()['data'] ?? []`. Auth, CRUD, transactions, exports all go through this proxy.

**Auth is session-based, not Laravel's `auth`.** `ApiController::login` POSTs credentials to the external API, then stores `token`, `user` (an associative array, not an Eloquent model), plus `profile_photo`/`cover_photo` in the session. Roles (`admin`, `cashier`, `customer`) come from the API's user array and are checked inline everywhere:

```php
if (!$token || !$user || !in_array($user['role'], ['admin', 'cashier'])) { return redirect()->route('login'); }
```

No route uses the `auth` middleware — every route group is `middleware(['web'])`. Guards live inside each controller method.

**State lives in the session.** The cart is `session('cart')` keyed by book id, items shaped `{id, title, price, quantity, cover_image}`; count is `array_sum(array_column($cart, 'quantity'))`. Wishlist is `localStorage` in the browser.

**Controllers by responsibility:**
- `ApiController` — generic JSON pass-through for the external API (`/api/*` in `routes/web.php` forms, login/register, uploads, export download proxying, chart aggregation).
- `PageController` — server-rendered admin/cashier screens: dashboard, book/category/publisher forms and lists, transactions, export/chart pages, profile, wishlist.
- `HomeController` / `CartController` / `CheckoutController` / `OrderController` — storefront: home/product listing, cart, checkout, order history.

**Blade views, two styles.** Storefront pages (`home.blade.php`) are standalone full `<!DOCTYPE html>` files with Tailwind/axios/Font Awesome/Google Fonts loaded from CDNs. Admin/customer pages (`@extends('layouts.app')`) share `resources/views/layouts/app.blade.php`, which defines global JS helpers `showNotification(message, type)` and `updateCartCount(count)`, sets a CSRF header on axios, and renders the cart badge + role-based admin menu. Vite (`resources/js/app.js`) is not referenced by any view.

**Uploads** save locally to `public/uploads/profiles` and `public/uploads/covers`, then forward the file to the external API and store the returned filename in the session.

## Conventions & gotchas

- `private $apiUrl = 'http://localhost:8000/api'` is duplicated as a property in **every** controller — changing the backend URL means editing all of them (consider a shared config/env instead).
- Public routes for book data are `GET /api/public/books`, `/api/public/books/{id}`, `/api/public/categories`; authenticated CRUD uses the non-public paths.
- The admin dashboard route is registered as `name('dashboard')` at `/admin/dashboard`, **not** `admin.dashboard` — `AuthController::login` references the (undefined) `admin.dashboard` route, which would throw if hit; the form actually logs in through `ApiController::login`, which redirects to `/`.
- `OrderController::show` reads `$transaction[0]['user_id']` (transactions seem to arrive array-of-arrays there) while other controllers treat transaction data as a single object — the external API's response shape is inconsistent; verify the shape before touching order views.
- Match the existing style for new code: Indonesian UI strings and comments, `Http` facade calls against `$this->apiUrl`, session-based guards, try/catch fallbacks to empty data.