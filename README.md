# Restaurant Order System (QR Menu + Kitchen Display)

A real-time restaurant ordering system. A customer scans the QR code on the table and orders from their own phone. The order reaches the kitchen screen instantly. When the kitchen updates the status, the customer and the waiter see it live. No app install and no page refresh needed.

**Stack:** Laravel 12 · React (Vite) · MySQL 8 · Redis · Laravel Reverb

---

## Table of Contents

- [Features](#features)
- [User Roles](#user-roles)
- [Architecture](#architecture)
- [Tech Stack](#tech-stack)
- [Order Lifecycle](#order-lifecycle)
- [Real-time Channels](#real-time-channels)
- [API Overview](#api-overview)
- [Project Structure](#project-structure)
- [Getting Started](#getting-started)
- [Security](#security)
- [Testing](#testing)
- [Deployment](#deployment)
- [Roadmap](#roadmap)
- [Future Enhancements](#future-enhancements)

---

## Features

### Customer QR Menu
- Scan the table QR to open that table's menu
- Categories, search, photos, prices and descriptions
- Variants (small/medium/large) and add-ons (extra cheese)
- Special note per item ("less spicy")
- Cart and order placement
- Live order tracking: Received → Preparing → Ready → Served
- Call waiter, Water, and Request bill buttons
- Several guests at one table can order together (same session)
- Bangla and English menu

### Kitchen Display System (KDS)
- Sound alert and an order card for every new order
- Pending timer with green / yellow / red colors (late-order alert)
- Item-wise or order-wise status change
- Station routing: separate screens for Grill, Drinks, Dessert
- Alert when an order is cancelled
- One-click Ready

### Waiter Panel
- Table map: available, occupied, bill_requested
- Order-ready and service-request notifications
- Manual order entry
- Table transfer and merge

### Billing and Payment
- Automatic bill from all orders of a table session
- Discount (coupon or manual), VAT, service charge
- Split bill: equal or item-wise
- Payment methods: cash, card, bKash, Nagad
- Receipt PDF or print

### Admin Management
- CRUD for categories, items, variants and add-ons
- Item available/unavailable toggle (customer menu updates instantly)
- Branch-wise price override
- Table creation, QR generation and printing
- Staff accounts and roles

### Reports and Analytics
- Daily, weekly and monthly sales
- Best-selling and worst-selling items
- Peak hour analysis
- Waiter-wise performance
- Average preparation time
- Branch comparison (Owner)
- Live dashboard (today's orders and sales so far)

### Inventory (Phase 2)
- Ingredients and recipes
- Automatic stock deduction with each order
- Low stock alert and wastage records

---

## User Roles

| Role | Responsibility |
| --- | --- |
| Customer | Scans QR, browses the menu, orders, tracks status, calls the waiter or asks for the bill |
| Waiter | Manages tables, takes manual orders, serves ready orders, handles service requests |
| Kitchen Staff | Views orders, cooks, updates item and order status |
| Cashier | Generates bills, collects payments, prints receipts |
| Branch Manager | Manages the branch menu, tables, staff and reports |
| Owner | Sees all branches, branch comparison reports |

Customers do not log in; they are identified by a table session token. All other roles log in with email and password (Laravel Sanctum).

### Permission Matrix

| Feature | Owner | Manager | Waiter | Kitchen | Cashier |
| --- | --- | --- | --- | --- | --- |
| Branch create/edit | Yes | No | No | No | No |
| Menu management | Yes | Yes | No | No | No |
| Item availability toggle | Yes | Yes | No | Yes | No |
| Table + QR management | Yes | Yes | No | No | No |
| Staff management | Yes | Yes | No | No | No |
| Manual order | Yes | Yes | Yes | No | Yes |
| Order status update | Yes | Yes | Yes | Yes | No |
| Cancel order | Yes | Yes | Request only | No | No |
| Generate bill | Yes | Yes | Yes | No | Yes |
| Collect payment | Yes | Yes | No | No | Yes |
| Reports | Yes | Own branch | No | No | Own shift |

---

## Architecture

```
Customer Phone (React)   Kitchen Screen (React)   Waiter/Admin (React)
        |                        |                        |
        +---------- REST API (Laravel 12) ----------------+
                                 |
              +------------------+------------------+
              |                  |                  |
           MySQL              Redis           Queue Worker
        (main data)       (cache, queue)   (broadcast, PDF, reports)
                                 |
                      Laravel Reverb (WebSocket)
                                 |
        +------------------------+------------------------+
        |                        |                        |
  Kitchen screen           Waiter panel            Customer phone
```

### Backend Layering

Controller (thin) → Form Request (validation) → Service class (business logic) → Model/Repository → Database.

Real-time events and notifications are fired from the service layer, not from controllers.

Key services: `OrderService`, `OrderStatusService`, `PricingService`, `BillingService`, `TableSessionService`, `ReportService`.

---

## Tech Stack

| Layer | Technology |
| --- | --- |
| Backend | PHP 8.3, Laravel 12 |
| Auth | Laravel Sanctum, role/policy based RBAC |
| Real-time | Laravel Reverb, Laravel Echo |
| Database | MySQL 8 |
| Cache and Queue | Redis |
| Frontend | React (Vite), React Router, TanStack Query, Tailwind CSS |
| QR | simplesoftwareio/simple-qrcode |
| PDF | barryvdh/laravel-dompdf |
| Testing | PHPUnit/Pest, Vitest |
| DevOps | Docker, GitHub Actions, Nginx, Supervisor |

---

## Database

The complete MySQL 8 schema lives in `restaurant_schema.sql`. Table groups:

| Group | Tables |
| --- | --- |
| Tenant | restaurants, branches |
| User | users, personal_access_tokens |
| Kitchen | stations |
| Table | dining_tables, table_sessions |
| Menu | categories, menu_items, item_variants, addon_groups, addons, menu_item_addon_groups, branch_menu_items |
| Order | orders, order_items, order_item_addons, order_status_logs |
| Service | service_requests |
| Billing | coupons, bills, bill_orders, bill_splits, bill_split_items, payments |
| Inventory | ingredients, recipes, branch_stocks, stock_movements |
| System | audit_logs, daily_sales_summaries |

### Key Design Decisions

1. **table_sessions**: one session lasts from the moment guests sit down until they leave. All orders of a table are grouped in one session, which keeps billing and split bills simple.
2. **Snapshot columns**: `order_items` stores `item_name`, `unit_price` and `variant_name` as copies. Later menu price changes do not alter old orders or reports.
3. **Server-side prices**: the frontend sends only `menu_item_id`, `variant_id`, `addon_ids` and `qty`.
4. **idempotency_key**: a double tap or network retry never creates a duplicate order.
5. **Separate statuses**: `orders.status` and `order_items.status` are separate, so item status can be tracked per station.
6. **tracking_token**: the customer's channel is `order.{token}`. It is a random token and cannot be guessed.
7. **branch_menu_items**: the menu is restaurant-level, while price and availability are branch-level.
8. **daily_sales_summaries**: filled by the scheduler every night to keep the dashboard fast.

### Important Indexes

- `orders (branch_id, status, placed_at)`: kitchen screen
- `order_items (station_id, status)`: station screen
- `order_items (menu_item_id)`: best-selling report
- `orders (branch_id, placed_at)`: daily report

---

## Order Lifecycle

```
Order:       pending -> accepted -> preparing -> ready -> served -> completed
             (cancelled is possible from pending, accepted or preparing)
Order item:  pending -> preparing -> ready -> served  (cancelled is separate)
```

Rules:

- Status can never move backward
- When all items are ready, the order becomes ready automatically
- Status changes go only through `OrderStatusService` (direct updates in controllers are forbidden)
- Every change is written to `order_status_logs`
- A served order cannot be cancelled

### End-to-end Flow

1. **Setup:** the Owner or Manager creates the branch, menu, tables and staff, then prints the QR codes and places them on the tables.
2. The customer scans the QR. The system validates `dining_tables.qr_token` and opens a `table_session`.
3. The customer fills the cart and places the order.
4. The server validates the request, calculates prices, saves the order in a DB transaction and then broadcasts the event.
5. A card appears on the kitchen screen with a sound alert. The chef taps **Preparing**.
6. The status on the customer's phone updates automatically.
7. The chef taps **Ready**. The waiter panel gets a notification. The waiter serves the food and marks it **Served**.
8. The customer can order more or send a service request at any time.
9. The customer taps **Request bill**. The table becomes `bill_requested` and the cashier is alerted.
10. The bill is generated and paid, a receipt is issued, the session is closed and the table becomes available.

### Price Calculation

```
line_total = (variant_price or branch_price or base_price + addons) x qty
subtotal   = sum(line_total)
discount   = coupon or manual discount
vat        = (subtotal - discount) x vat_percent
service    = (subtotal - discount) x service_charge_percent
grand      = subtotal - discount + vat + service
```

Price priority: `item_variants.price`, then `branch_menu_items.price_override`, then `menu_items.base_price`. All calculation lives in `PricingService` with `DECIMAL(12,2)` precision.

### Duplicate Order Protection

Before each submission the frontend generates a UUID (`idempotency_key`). The server rejects duplicates with a unique constraint on `(table_session_id, idempotency_key)` and returns the original order instead.

### Split Bill

- **Equal split:** `grand_total` divided by guest count, with the rounding difference added to the last person
- **Item-wise split:** `bill_split_items` maps each item to a person
- Each split can be paid separately; when all splits are paid, the bill is paid

---

## Real-time Channels (Laravel Reverb)

| Channel | Type | Subscriber | Events |
| --- | --- | --- | --- |
| `branch.{id}.kitchen` | Private | Kitchen | OrderPlaced, OrderItemCancelled |
| `branch.{id}.station.{sid}` | Private | Station screen | OrderItemsAssigned |
| `branch.{id}.waiters` | Private | Waiter | OrderReady, ServiceRequested, BillRequested |
| `branch.{id}.admin` | Private | Manager/Owner | DashboardStatsUpdated |
| `order.{tracking_token}` | Public (secret token) | Customer | OrderStatusUpdated |
| `menu.branch.{id}` | Public | Customer | ItemAvailabilityChanged |

Rules:

- Every event implements `ShouldBroadcast` and goes through the queue, so the API stays fast
- Keep payloads small: ids and status, not large data
- On an event, the frontend invalidates or updates the TanStack Query cache
- After a reconnect, the frontend refetches the latest data
- Private channels are authorized by user role and `branch_id`

---

## API Overview

Base URL: `/api/v1` (versioned). Responses are JSON via Laravel API Resources. Errors follow a consistent format (`message`, `errors`).

### Customer (public, via session token)

| Method | Endpoint | Purpose |
| --- | --- | --- |
| GET | `/menu/{qr_token}` | Menu for the table |
| POST | `/sessions` | Start a table session |
| POST | `/orders` | Place an order (with idempotency key) |
| GET | `/orders/{tracking_token}` | Order status |
| POST | `/service-requests` | Call waiter, water or bill request |

### Staff (Sanctum auth)

| Method | Endpoint | Role |
| --- | --- | --- |
| POST | `/auth/login`, `/auth/logout` | All |
| GET | `/kitchen/orders` | Kitchen |
| PATCH | `/order-items/{id}/status` | Kitchen, Waiter |
| PATCH | `/orders/{id}/status` | Kitchen, Waiter, Manager |
| POST | `/orders/{id}/cancel` | Manager, Owner |
| POST | `/orders` (manual) | Waiter, Cashier |
| GET | `/tables` | Waiter |
| POST | `/tables/{id}/transfer` | Waiter |
| PATCH | `/service-requests/{id}` | Waiter |
| POST | `/bills` | Cashier, Waiter |
| POST | `/bills/{id}/splits` | Cashier |
| POST | `/bills/{id}/payments` | Cashier |
| GET | `/bills/{id}/receipt` | Cashier |

### Admin

| Method | Endpoint | Purpose |
| --- | --- | --- |
| CRUD | `/categories`, `/menu-items`, `/addon-groups` | Menu management |
| PATCH | `/branch-menu-items/{id}` | Price override, availability |
| CRUD | `/tables`, `/stations`, `/staff`, `/coupons` | Setup |
| GET | `/tables/{id}/qr` | QR image/PDF |
| GET | `/reports/sales`, `/reports/items`, `/reports/peak-hours`, `/reports/staff`, `/reports/branches` | Reports |
| GET | `/audit-logs` | Audit |

---

## Project Structure

### Backend

```
app/
  Enums/            OrderStatus, ItemStatus, TableStatus, PaymentMethod, Role
  Events/           OrderPlaced, OrderStatusUpdated, ServiceRequested ...
  Http/
    Controllers/Api/V1/
    Requests/       PlaceOrderRequest, UpdateStatusRequest ...
    Resources/      OrderResource, MenuResource ...
    Middleware/     EnsureBranchAccess, ThrottleOrders
  Models/
  Policies/         OrderPolicy, BillPolicy, MenuPolicy ...
  Services/         OrderService, PricingService, BillingService ...
  Jobs/             GenerateReceiptPdf, BuildDailySummary, DeductStock
  Observers/        AuditLogObserver
database/
  migrations/ seeders/ factories/
tests/
  Feature/ Unit/
```

### Frontend

```
frontend/src
  app/              router, providers, echo setup
  features/
    customer/       menu, cart, order-tracking, service-request
    kitchen/        order-board, station-board, timers
    waiter/         table-map, notifications, manual-order
    billing/        bill, split, payment, receipt
    admin/          menu, tables, staff, reports
  components/       shared UI (button, modal, table, toast)
  hooks/            useEcho, useAuth, useOrderChannel
  lib/              api client (axios), query client
  types/
```

UI notes:

- The customer app is mobile-first with large buttons, usable with one hand
- The kitchen screen uses large fonts, high contrast, touch-friendly controls and sound alerts
- The waiter panel works on both tablet and phone
- Cart state and the session token live in the browser's localStorage; server data lives in TanStack Query

---

## Getting Started

### Backend

```bash
composer create-project laravel/laravel restaurant-api
cd restaurant-api
composer require laravel/sanctum laravel/reverb
php artisan install:broadcasting
cp .env.example .env        # set DB, Redis, REVERB_* values
php artisan migrate --seed
php artisan serve
php artisan reverb:start
php artisan queue:work
```

### Frontend

```bash
npm create vite@latest restaurant-web -- --template react
cd restaurant-web
npm i axios @tanstack/react-query react-router-dom laravel-echo pusher-js
npm run dev
```

### Docker

Docker Compose services: `app` (php-fpm), `nginx`, `mysql`, `redis`, `reverb`, queue worker, scheduler.

---

## Security

- Sanctum token auth, password hashing, login rate limiting
- RBAC: every endpoint is protected by a Policy or Gate with branch-scope checks (a manager cannot see another branch's data)
- QR token and tracking token are long random strings (40 characters), never sequential IDs
- Rate limit on the customer order endpoint (per table session and per IP)
- Prices are never accepted from the client
- All input validated with Form Requests; Eloquent and the query builder protect against SQL injection
- File uploads: validate type and size, store under safe names
- CORS restricted to the correct domains
- Audit log for price changes, cancellations, discounts and staff changes
- HTTPS is mandatory in production; `.env` secrets never go into git
- Soft deletes keep history intact

---

## Performance and Caching

- The customer menu response is cached in Redis (invalidated when the menu changes)
- Kitchen and waiter queries use eager loading to avoid N+1 problems
- Reports use `daily_sales_summaries` instead of heavy queries on the raw orders table
- Queue handles broadcasts, PDF generation, stock deduction and summary build
- Image resizing, WebP and lazy loading
- Database indexes (see above)

### Scheduled Jobs

| Job | When | Purpose |
| --- | --- | --- |
| BuildDailySummary | Every night | Fills `daily_sales_summaries` |
| CloseStaleSessions | Every hour | Closes very old open sessions |
| LowStockAlert | Daily | Notifies about low-stock ingredients |
| PruneAuditLogs | Monthly | Archives old logs |

---

## Testing

| Level | What to test |
| --- | --- |
| Unit | PricingService, status transition rules, split bill calculation |
| Feature (API) | Order placement, duplicate order, invalid price, role permissions, branch isolation |
| Real-time | Events fire (`Event::fake`), channel authorization |
| Frontend | Cart logic, status components (Vitest + Testing Library) |
| E2E (optional) | Customer order through to kitchen ready (Playwright) |

Minimum target: 80%+ coverage of the order flow and billing.

---

## Deployment

1. VPS (Ubuntu) with Nginx, PHP-FPM, MySQL and Redis
2. Supervisor keeps `queue:work` and `reverb:start` running
3. Cron: `php artisan schedule:run` every minute
4. WebSocket proxy (wss) configuration in Nginx
5. SSL (Let's Encrypt)
6. GitHub Actions: test, lint, build, deploy
7. Daily database backup
8. Monitoring: Laravel Telescope (dev), logs, uptime check

---

## Roadmap

| Phase | Work | Deliverable |
| --- | --- | --- |
| 1 | Setup: Laravel, React, Docker, auth, roles | Login works |
| 2 | Menu management | Category, item, variant, add-on, image |
| 3 | Tables and QR | Branch-wise tables, printable QR |
| 4 | Customer ordering | Menu browsing, cart, order placement |
| 5 | Kitchen display | Live orders via Reverb, status buttons |
| 6 | Customer live tracking | Real-time status |
| 7 | Waiter flow | Notifications, service requests, manual order |
| 8 | Billing | Bill, split, payment, receipt |
| 9 | Reports | Sales, best items, branch comparison |
| 10 | Polish | Tests, caching, rate limiting, deployment |
| 11 | Inventory (bonus) | Recipes and stock deduction |

---

## Scope

**In scope (v1):** QR ordering, kitchen display, waiter panel, billing, split bill, payment records, menu/branch/staff management, reports.

**Out of scope (v1):** online payment gateway integration, delivery/takeaway app, loyalty program, accounting software integration.

## Future Enhancements

- Online payment gateways (bKash, SSLCommerz, Stripe)
- Takeaway and delivery orders
- Offline-tolerant POS (PWA)
- Loyalty points and customer profiles
- More languages
- Printer integration (kitchen tickets, thermal receipts)
- AI-based demand forecasting and menu recommendations
- Multi-tenant SaaS mode (many restaurants on one platform)

---

## Glossary

| Term | Meaning |
| --- | --- |
| KDS | Kitchen Display System, the kitchen's order screen |
| Table session | One group's visit at a table, from sitting down until leaving |
| Idempotency key | A unique key that makes sending the same request twice take effect only once |
| Station | A separate kitchen section (grill, drinks, dessert) |
| Reverb | Laravel's official WebSocket server |
| RBAC | Role Based Access Control |
| Snapshot | A copy of the price/name taken at the time of the order |
"# restaurantordersystem-web" 
