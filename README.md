# Queue Management System

A single-queue customer ticket management system built with Laravel, Blade, Tailwind CSS, and MySQL.

## Features

### Customer
- Generate queue tickets using a customer name.
- View ticket number and current status.
- See how many customers are ahead.
- Automatic status updates through polling every 4 seconds.
- No customer login required.

### Staff
- Secure staff login.
- View waiting, serving, completed, and skipped tickets.
- Call the next waiting customer.
- Complete or skip the currently serving ticket.
- Skip a specific waiting ticket.
- Automatic dashboard updates through polling every 4 seconds.
- The seeded staff account (admin) can register other staff accounts from the dashboard.

### Queue Management
- Automatically generated ticket numbers.
- FIFO (First In, First Out) processing.
- Only one ticket can be serving at a time.
- Database-level queue locking for concurrent queue operations.
- Invalid status transitions are rejected.

## Technology Stack

- Backend: Laravel 13 (PHP 8.3+)
- Frontend: Blade, April UI components, Tailwind CSS 4, JavaScript, Alpine.js, Vite
- Database: MySQL (tests use SQLite in memory)
- Authentication: Laravel Breeze
- Testing: PHPUnit / Laravel testing framework
- UI: April UI (Blade components) on Tailwind CSS 4 and Alpine.js

## UI and Frontend

The frontend uses [April UI](https://aprilui.dev/) components for all pages. This includes the customer ticket pages, the staff dashboard, the staff registration page, and all login and password pages.

April UI is a Blade component library. The views use components such as `april:card`, `april:button`, `april:button-link`, `april:input`, `april:label`, `april:badge`, `april:alert`, `april:checkbox`, `april:avatar`, and `april:separator`.

- April UI CSS is imported in `resources/css/app.css`.
- April UI JavaScript is imported in `resources/js/app.js`.
- Tailwind CSS 4 runs through the `@tailwindcss/vite` plugin in `vite.config.js`.
- Alpine.js and April UI handle dropdowns, alerts, and other browser interactions.
- The theme uses April UI's default colour tokens (`background`, `foreground`, `primary`, `muted`, `destructive`, and others).
- Views are responsive with mobile-first grids and layouts.

## Requirements

- PHP (version compatible with the Laravel project, 8.3 or newer)
- Composer
- Node.js and npm
- MySQL

## Installation

1. Clone the repository:

   ```bash
   git clone <repository-url>
   cd queue-management
   ```

2. Install PHP dependencies:

   ```bash
   composer install
   ```

3. Install frontend dependencies:

   ```bash
   npm install
   ```

4. Create the environment file:

   ```bash
   cp .env.example .env
   ```

5. Generate the application key:

   ```bash
   php artisan key:generate
   ```

6. Configure your MySQL database credentials in `.env`.

7. Run migrations and seed the staff account:

   ```bash
   php artisan migrate --seed
   ```

8. Build frontend assets:

   ```bash
   npm run build
   ```

9. Start the application:

   ```bash
   php artisan serve
   ```

Visit `http://127.0.0.1:8000`.

For frontend hot reload during development, run `npm run dev` in a second terminal.

## Staff Login

Seed the staff account with `php artisan db:seed` (or `php artisan migrate --seed`).
The seeder is `database/seeders/StaffSeeder.php`.

| Email | Password |
| --- | --- |
| `staff@queue.com` | `password123` |

This seeded account is an admin. It sees a **Register Other Staff** button on the dashboard. New staff accounts created there are normal staff (not admins).

Do not use these development credentials in production.

## Usage

### Customer flow
1. Open `/` and enter a customer name (2 to 100 characters).
2. The system creates a ticket with status `waiting` and redirects to `/tickets/{id}`.
3. The page shows the ticket number (ticket ID), the current status, and how many waiting customers are ahead.
4. The page polls `GET /tickets/{id}/status` every 4 seconds and updates the status.

### Staff flow
1. Log in at `/login` and open `/dashboard`.
2. The dashboard shows waiting, serving, completed, and skipped tickets.
3. Use **Call Next** to serve the oldest waiting ticket.
4. Use **Complete** or **Skip** for the currently serving ticket.
5. Use **Skip** on a specific waiting ticket to remove it from the queue.
6. The dashboard polls `GET /staff/dashboard/status` every 4 seconds.

## Routes

| Method | URI | Name | Handler | Access |
| --- | --- | --- | --- | --- |
| GET | `/` | `customer.index` | `CustomerController@index` | Public |
| POST | `/tickets` | `customer.store` | `CustomerController@store` | Public |
| GET | `/tickets/{id}` | `customer.ticket` | `CustomerController@show` | Public |
| GET | `/tickets/{id}/status` | `customer.ticket.status` | `CustomerController@status` | Public (JSON) |
| GET | `/dashboard` | `dashboard` | `StaffDashboardController@index` | Staff (auth) |
| GET | `/staff/dashboard` | `staff.dashboard` | Redirects to `/dashboard` | Staff (auth) |
| POST | `/staff/call-next` | `staff.call-next` | `StaffQueueController@callNext` | Staff (auth) |
| POST | `/staff/complete` | `staff.complete` | `StaffQueueController@completeCurrent` | Staff (auth) |
| POST | `/staff/skip` | `staff.skip` | `StaffQueueController@skipCurrent` | Staff (auth) |
| POST | `/staff/tickets/{id}/skip` | `staff.tickets.skip` | `StaffQueueController@skipTicket` | Staff (auth) |
| GET | `/staff/dashboard/status` | `staff.dashboard.status` | `StaffDashboardController@status` | Staff (auth, JSON) |
| GET | `/staff/register` | `staff.register` | `StaffRegistrationController@create` | Admin staff only |
| POST | `/staff/register` | `staff.register.store` | `StaffRegistrationController@store` | Admin staff only |

Authentication routes (login, logout, register, password reset, email verification, password confirmation) come from Laravel Breeze in `routes/auth.php`.

## Queue Rules

- Ticket numbers are the auto-increment ticket IDs.
- A new ticket always starts with status `waiting`.
- Only one ticket can have status `serving` at a time.
- **Call Next** picks the waiting ticket with the lowest ID and sets it to `serving` with the current staff member as `served_by`.
- **Complete** changes the serving ticket to `completed`.
- **Skip** changes the serving ticket to `skipped`.
- A waiting ticket can be skipped only while it is still `waiting`.
- Queued operations run inside a database transaction and lock the single `queue_locks` row (`lock_key = 'queue'`).
- Customers ahead are counted only from tickets with status `waiting` and a lower ID.

## Database Schema

### `users`
- `id` - BIGINT, primary key
- `name` - VARCHAR
- `email` - VARCHAR, unique
- `email_verified_at` - TIMESTAMP, nullable
- `password` - VARCHAR
- `remember_token` - VARCHAR
- `created_at`, `updated_at` - TIMESTAMP

### `tickets`
- `id` - BIGINT, primary key (used as the ticket number)
- `customer_name` - VARCHAR(100)
- `status` - ENUM(`waiting`, `serving`, `completed`, `skipped`), default `waiting`, indexed
- `served_by` - BIGINT, nullable, foreign key to `users.id` (set to null when the user is deleted)
- `created_at`, `updated_at` - TIMESTAMP

### `queue_locks`
- `id` - BIGINT, primary key
- `lock_key` - VARCHAR, unique (one row with value `queue`, created by the migration)
- `created_at`, `updated_at` - TIMESTAMP

Other migrations create the default Laravel `cache` and `jobs` tables.

## Diagrams

### Entity Relationship Diagram

![Queue Management System - ER Diagram](docs/diagrams/erdiagram.png)

The ER diagram shows three tables:
- `users` serves many `tickets` through `tickets.served_by`.
- `tickets` holds customer tickets and their status.
- `queue_locks` holds one global queue lock row to serialize queue operations.

### Sequence Diagram

![Queue Management System - Sequence Diagram](docs/diagrams/sequenceDiagram.svg)

The sequence diagram shows the main flows between the Customer, Staff, browsers, controllers, `QueueService`, and the MySQL database:

1. **Customer generates ticket** - `POST /tickets` validates the name, calls `createTicket`, inserts a `waiting` ticket, and redirects to the ticket page.
2. **Staff calls next customer** - `POST /staff/call-next` starts a transaction, locks the global queue row, checks that no ticket is serving, locks and picks the oldest waiting ticket, sets it to `serving` and `served_by`, then commits. It rolls back with a validation error if a ticket is already serving or no one is waiting.
3. **Customer checks ticket status** - every 4 seconds the browser calls `GET /tickets/{id}/status`, which returns the ticket status and the number of waiting customers ahead as JSON.
4. **Staff completes or skips current ticket** - `POST /staff/complete` or `POST /staff/skip` runs in a transaction, acquires the global lock, updates the serving ticket to `completed` or `skipped`, commits, and redirects to the dashboard.

## Project Structure

- `app/Http/Controllers/` - `CustomerController`, `StaffDashboardController`, `StaffQueueController`, and Breeze auth controllers
- `app/Models/` - `Ticket`, `QueueLock`, `User`
- `app/Services/QueueService.php` - all queue logic, transactional locking, and status transitions
- `database/migrations/` - tables for users, tickets, queue locks, cache, and jobs
- `database/seeders/` - `DatabaseSeeder` and `StaffSeeder`
- `resources/views/` - Blade views for customer tickets, staff dashboard, auth, and layouts
- `routes/web.php`, `routes/auth.php` - web and authentication routes
- `docs/diagrams/` - ER diagram (`erdiagram.png`) and sequence diagram (`sequenceDiagram.svg`)
- `tests/Feature/QueueManagementTest.php` - queue behavior tests
- `tests/Feature/Auth/` - authentication tests

## Running Tests

```bash
php artisan test
```

The test suite covers ticket creation and validation, sequential ticket numbers, calling the next customer, rejecting a second serving ticket, completing and skipping tickets, skipping a specific waiting ticket, invalid transitions, customers ahead count, status JSON endpoints, and staff authentication.

## Assumptions and Limitations

- The system supports one shared queue.
- Only staff members can access queue management operations.
- Customers do not need accounts.
- Ticket IDs are used as queue numbers.
- Live updates use periodic polling rather than WebSockets.
- The application is designed for a single queue, not multiple service centers or counters.
