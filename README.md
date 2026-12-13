# Restaurant Order System (QR Menu + Kitchen Display)

A real-time restaurant ordering system. A customer scans the QR code on the table and orders from their own phone. The order appears on the kitchen screen immediately, and every status change reaches the customer and the waiter live. No app to install, no page refresh.

Each table also has a **printed paper menu where every item has its own QR code**. Customers can press **Scan Item** on the page and scan items straight into the cart, or just tap items on the phone menu. Both ways fill the same cart.

**Stack:** Laravel 12 · React · MySQL 8 · Redis · Laravel Reverb

---

## Contents

- [Features](#features)
- [How it works](#how-it-works)
- [Tech stack](#tech-stack)
- [Architecture](#architecture)
- [Getting started](#getting-started)
- [Configuration](#configuration)
- [Project structure](#project-structure)
- [Database](#database)
- [Roles](#roles)
- [API overview](#api-overview)
- [Real-time channels](#real-time-channels)
- [Testing](#testing)
- [Deployment](#deployment)
- [Roadmap](#roadmap)
- [Documentation](#documentation)

---

## Features

- **QR table ordering:** scan the table QR, browse the menu, order. Several guests at one table share one session.
- **Paper menu with item QR:** scan an item's QR from the printed menu with the in-page camera scanner and it opens the add-to-cart sheet. Continuous scan mode, duplicate-read protection, tap-to-add always available.
- **Live kitchen display (KDS):** sound alert, late-order timers (green / yellow / red), item-wise or order-wise status, separate station screens for grill, drinks and dessert.
- **Live order tracking:** Received, Preparing, Ready, Served on the customer's phone.
- **Waiter panel:** table map, ready notifications, service requests (call waiter, water, bill), manual orders, table transfer and merge.
- **Billing:** automatic bill per table session, coupon or manual discount, VAT, service charge, equal or item-wise split bill, cash / card / bKash / Nagad, PDF receipt.
- **Multi-branch:** one menu per restaurant; price, availability and kitchen station set per branch.
- **Admin:** menu, variants, add-ons, tables, staff, table QR printing, paper menu PDF with item QR codes.
- **Reports:** sales, best and worst items, peak hours, waiter performance, average preparation time, scan vs tap usage, branch comparison, live dashboard.
- **Safe ordering:** idempotency key against duplicate orders, prices always calculated on the server, role and branch based access control, audit log.
- **Bangla and English menu.**
- **Inventory (phase 2):** recipes, automatic stock deduction, low stock alerts.

## How it works

1. The owner or manager creates the branch, menu, tables and staff, then prints the table QR codes and the paper menu.
2. The customer scans the table QR and a table session starts.
3. The customer fills the cart by tapping items, or by scanning item QR codes on the paper menu.
4. The order is validated and priced on the server, saved in a transaction, then broadcast to the kitchen.
5. The kitchen updates the status; the customer and waiter see it live.
6. The customer requests the bill, the cashier takes payment, the session closes and the table is free again.

## Tech stack

| Layer | Technology |
|---|---|
| Backend | PHP 8.3, Laravel 12 |
| Auth | Laravel Sanctum, role and policy based access control |
| Real-time | Laravel Reverb, Laravel Echo |
| Database | MySQL 8 |
| Cache and queue | Redis |
| Frontend | React (Vite), React Router, TanStack Query, Tailwind CSS |
| QR generation | simplesoftwareio/simple-qrcode |
| QR scanning (browser) | html5-qrcode |
| PDF | barryvdh/laravel-dompdf |
| Testing | PHPUnit / Pest, Vitest |
| DevOps | Docker, GitHub Actions, Nginx, Supervisor |

## Architecture

```
Customer phone (React)   Kitchen screen (React)   Waiter / admin (React)
         |                        |                        |
         +----------------- REST API (Laravel 12) ---------+
                                  |
              +-------------------+-------------------+
              |                   |                   |
            MySQL               Redis            Queue worker
         (main data)       (cache, queue)    (broadcast, PDF, reports)
                                  |
                         Laravel Reverb (WebSocket)
                                  |
              +-------------------+-------------------+
              |                   |                   |
        Kitchen screen       Waiter panel       Customer phone
```

Backend layering: Controller (thin) → Form Request → Service class (business logic) → Model → Database. Real-time events are fired from the service layer.

## Getting started

### Prerequisites

- PHP 8.3 with Composer
- Node.js 20+ and npm
- MySQL 8
- Redis
- HTTPS in production (the browser camera used by the item scanner requires it)

### Backend

```bash
composer create-project laravel/laravel restaurant-api
cd restaurant-api
composer require laravel/sanctum laravel/reverb simplesoftwareio/simple-qrcode barryvdh/laravel-dompdf
php artisan install:broadcasting
cp .env.example .env        # then edit the values, see Configuration
php artisan migrate --seed
```

Run these in separate terminals:

```bash
php artisan serve
php artisan reverb:start
php artisan queue:work
```

### Frontend

```bash
npm create vite@latest restaurant-web -- --template react
cd restaurant-web
npm i axios @tanstack/react-query react-router-dom laravel-echo pusher-js html5-qrcode
npm run dev
```

### Docker

The compose setup runs these services: `app` (php-fpm), `nginx`, `mysql`, `redis`, `reverb`, `queue` worker and `scheduler`.

```bash
docker compose up -d
```

## Configuration

Example values, adjust to your environment.

**Backend `.env`**

```env
APP_URL=http://localhost:8000

DB_CONNECTION=mysql
DB_HOST=127.0.0.1
DB_PORT=3306
DB_DATABASE=restaurant_system
DB_USERNAME=root
DB_PASSWORD=

CACHE_STORE=redis
QUEUE_CONNECTION=redis
REDIS_HOST=127.0.0.1

BROADCAST_CONNECTION=reverb
REVERB_APP_ID=
REVERB_APP_KEY=
REVERB_APP_SECRET=
REVERB_HOST=localhost
REVERB_PORT=8080
REVERB_SCHEME=http

SANCTUM_STATEFUL_DOMAINS=localhost:5173
```

**Frontend `.env`**

```env
VITE_API_URL=http://localhost:8000/api/v1
VITE_REVERB_APP_KEY=
VITE_REVERB_HOST=localhost
VITE_REVERB_PORT=8080
VITE_REVERB_SCHEME=http
```

Never commit `.env` files or secrets to git.

## Project structure

```
backend (Laravel)
app/
  Enums/        OrderStatus, ItemStatus, TableStatus, PaymentMethod, Role, AddedVia
  Events/       OrderPlaced, OrderStatusUpdated, ServiceRequested ...
  Http/
    Controllers/Api/V1/
    Requests/   PlaceOrderRequest, UpdateStatusRequest ...
    Resources/  OrderResource, MenuResource ...
    Middleware/ EnsureBranchAccess, ThrottleOrders, ThrottleQrLookup
  Models/
  Policies/     OrderPolicy, BillPolicy, MenuPolicy ...
  Services/     OrderService, PricingService, BillingService, MenuQrService ...
  Jobs/         GenerateReceiptPdf, BuildDailySummary, DeductStock, GeneratePaperMenuPdf
  Observers/    AuditLogObserver
database/       migrations, seeders, factories
tests/          Feature, Unit

frontend (React)
src/
  app/          router, providers, echo setup
  features/
    customer/   menu, cart, order-tracking, service-request, item-scanner
    kitchen/    order-board, station-board, timers
    waiter/     table-map, notifications, manual-order
    billing/    bill, split, payment, receipt
    admin/      menu, tables, staff, paper-menu, reports
  components/   shared UI
  hooks/        useEcho, useAuth, useOrderChannel, useQrScanner
  lib/          api client, query client
  types/
```

## Database

MySQL 8, InnoDB, utf8mb4. The complete schema (30 application tables) is in [`restaurant_schema.sql`](restaurant_schema.sql).

```bash
mysql -u root -p < restaurant_schema.sql
```

In a Laravel project, turn the schema into migrations and keep migrations as the source of truth.

Key design points:

- `table_sessions` group all orders of one visit, which makes billing and split bills simple.
- `order_items` stores price and name snapshots, so later menu changes never alter old orders.
- Prices are always calculated on the server.
- `orders` has a unique key on `(table_session_id, idempotency_key)` to stop duplicate orders.
- `menu_items.qr_token` is a random token used by the paper menu item QR.
- `order_items.added_via` stores `tap`, `scan` or `waiter` for reports.

## Roles

| Role | Responsibility |
|---|---|
| Customer | Scans QR, orders, tracks status. No login; identified by a table session token. |
| Waiter | Tables, manual orders, serving, service requests. |
| Kitchen | Views orders, cooks, updates status. |
| Cashier | Bills, payments, receipts. |
| Manager | Branch menu, tables, staff, reports. |
| Owner | All branches and comparison reports. |

Staff log in with email and password through Laravel Sanctum.

## API overview

Base URL: `/api/v1`. JSON responses through Laravel API Resources.

**Customer (session token)**

| Method | Endpoint | Purpose |
|---|---|---|
| GET | `/menu/{qr_token}` | Menu for the table |
| GET | `/menu/items/by-qr/{qr_token}` | Item for a paper menu QR |
| POST | `/sessions` | Start a table session |
| POST | `/orders` | Place an order (idempotency key required) |
| GET | `/orders/{tracking_token}` | Order status |
| POST | `/service-requests` | Call waiter, water, or ask for the bill |

**Staff and admin (Sanctum):** auth, kitchen orders, order and item status, cancel, manual order, tables, bills, splits, payments, receipts, menu CRUD, branch prices, staff, coupons, table QR, paper menu PDF, reports and audit logs. See the technical documentation for the full list.

## Real-time channels

| Channel | Type | Events |
|---|---|---|
| `branch.{id}.kitchen` | Private | OrderPlaced, OrderItemCancelled |
| `branch.{id}.station.{sid}` | Private | OrderItemsAssigned |
| `branch.{id}.waiters` | Private | OrderReady, ServiceRequested, BillRequested |
| `branch.{id}.admin` | Private | DashboardStatsUpdated |
| `order.{tracking_token}` | Public (secret token) | OrderStatusUpdated |
| `menu.branch.{id}` | Public | ItemAvailabilityChanged |

All events implement `ShouldBroadcast` and go through the queue. Payloads stay small (ids and status).

## Testing

```bash
php artisan test        # PHPUnit / Pest
npm run test            # Vitest
```

Target: at least 80% coverage of the order flow and billing. Covered areas include pricing, status transitions, split bills, duplicate orders, price tampering, role permissions, branch isolation, item QR lookup and channel authorization.

## Deployment

1. Ubuntu VPS with Nginx, PHP-FPM, MySQL and Redis.
2. Supervisor keeps `queue:work` and `reverb:start` running.
3. Cron runs `php artisan schedule:run` every minute.
4. Nginx proxies the WebSocket connection (`wss`).
5. SSL certificate (for example Let's Encrypt). Camera scanning needs HTTPS.
6. GitHub Actions for test, lint, build and deploy.
7. Daily database backup and an uptime check.

Scheduled jobs: `BuildDailySummary` (nightly), `CloseStaleSessions` (hourly), `LowStockAlert` (daily), `PruneAuditLogs` (monthly).

## Roadmap

| Phase | Work |
|---|---|
| 1 | Setup: Laravel, React, Docker, auth, roles |
| 2 | Menu management |
| 3 | Tables and table QR |
| 4 | Customer ordering |
| 4b | Paper menu and item scanner |
| 5 | Kitchen display |
| 6 | Customer live tracking |
| 7 | Waiter flow |
| 8 | Billing |
| 9 | Reports |
| 10 | Polish: tests, caching, rate limiting, deployment |
| 11 | Inventory (optional) |

Out of scope for version 1: online payment gateways, delivery and takeaway, loyalty program, accounting integration.

## Documentation

- `Restaurant_Order_System_Technical_Documentation_v1.1.pdf`: requirements, architecture, database design, API, security, testing, risks.
- `restaurant_schema.sql`: complete MySQL schema.

## License

Add a license of your choice here.
