# TIKETIN — Online Ticket Booking & Management System

**Bramantya Saputra — 5025241098** · PBKK Week 14 (Quiz)

A web app for booking event tickets, built with **CodeIgniter 4.7, PHP 8.2+, MySQL 8 / MariaDB and Bootstrap 5**.
It implements the MVP from `../PRD/PRD_Aplikasi_TIKETIN_CodeIgniter4.pdf`.

Customers find an event, choose tickets, pay, and get e-tickets with QR codes (also as PDF).
Organizers manage their events, ticket categories, bookings and reports. Officers scan QR codes at the gate.
Admins manage everything.

---

## 1. Quick start (XAMPP / Windows)

**Requirements:** PHP 8.2+ with the `intl`, `mbstring`, `mysqli`, `gd` and `zip` extensions, Composer, and MySQL/MariaDB.

> XAMPP ships with `intl`, `gd` and `zip` turned off. Open `C:\xampp\php\php.ini` and remove the `;` in front of
> `extension=intl`, `extension=gd` and `extension=zip`. Without `intl`, CodeIgniter shows *Class "Locale" not found*.

```bash
cd tiketin
composer install
cp .env.example .env          # then set your DB user/password and tiketin.webhookSecret
```

Create the database, then build the tables and load the demo data:

```sql
CREATE DATABASE tiketin CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci;
```

```bash
php spark migrate
php spark db:seed TiketinSeeder
php spark serve               # http://localhost:8080
```

### Demo accounts (password: `password123`)

| Role | Email | Lands on |
|---|---|---|
| Super Admin | admin@tiketin.test | `/admin/dashboard` |
| Event Organizer | organizer@tiketin.test | `/admin/dashboard` (own events only) |
| Ticket Officer | officer@tiketin.test | `/admin/checkin` (assigned to every demo event) |
| Customer | customer@tiketin.test | `/customer/dashboard` |

The seeder also adds 5 event categories and 4 published events with Early Bird, Regular and VIP style tickets.

### Expiring unpaid bookings

Pending bookings expire after `tiketin.paymentTimeout` minutes (15 by default) and their seats go back on sale.
The app already does this whenever a booking, dashboard or checkout page loads. To release seats even when nobody
is using the site, run this every minute from cron or Windows Task Scheduler:

```bash
php spark bookings:expire
```

### Tests

```bash
vendor/bin/phpunit
```

The tests use an in-memory SQLite database, so they need the `sqlite3` extension (`extension=sqlite3` in php.ini).
They cover the price formula, seat reservation, overselling, the per-order limit, webhook signature, amount
and replay checks, ticket issuing, one-time check-in, officer assignment, booking expiry, and building every
report as PDF and Excel.

---

## 2. Try the full flow in 2 minutes

1. Log in as **customer** → open an event → choose a quantity → **Pesan Sekarang**. The booking is created and the seats are held.
2. Choose a payment method → **Bayar**. You land on the **sandbox payment gateway** page → **Bayar**.
3. The booking becomes **Paid** and e-tickets are issued. **Tiket Saya** shows the QR codes and has a **PDF** download.
4. Log in as **officer** → **Check-in** → scan the QR code with a camera, or paste the token.
   The first scan says *Check-in berhasil*. A second scan says *Tiket sudah digunakan*.
5. Log in as **admin** or **organizer** → **Laporan** → export to PDF or Excel.

---

## 3. How it is built

```
app/
├── Config/
│   ├── Routes.php           All routes (PRD §10), grouped by portal, with role filters
│   ├── Filters.php          'auth' / 'role:...' aliases, global CSRF (except webhooks/*)
│   └── Tiketin.php          Admin fee, payment timeout, webhook secret, payment methods
├── Filters/AuthFilter.php   Login check + RBAC; logs out a deactivated user on their next request
├── Controllers/
│   ├── HomeController, EventController (public), AuthController
│   ├── WebhookController            POST /webhooks/payment (no session, HMAC signature)
│   ├── SandboxGatewayController     Simulated gateway that sends a signed callback
│   ├── Customer/  Dashboard, Booking, Payment, Ticket (QR + PDF), Profile
│   └── Admin/     Dashboard, User, Category, Event, Ticket, Booking, Payment,
│                  ETicket, Validation (QR check-in), Report
├── Services/                Business logic, kept out of the controllers (PRD §18)
│   ├── BookingService       Create a booking, reserve seats, cancel or expire it, release seats
│   ├── PaymentService       Payment attempts, webhook verification, mark as paid
│   ├── TicketService        Issue e-tickets, atomic QR check-in
│   ├── QRCodeService        QR code as an SVG data URI (chillerlan/php-qrcode)
│   └── ReportService        6 reports → table / PDF (Dompdf) / Excel (PhpSpreadsheet)
├── Models/                  One model per table; soft deletes on master data
├── Database/Migrations      13 tables from PRD §8, with foreign keys and unique keys
├── Database/Seeds           TiketinSeeder (demo data)
├── Commands/ExpireBookings  php spark bookings:expire
└── Views/                   Bootstrap 5 layouts: customer (layouts/main) and management (layouts/admin)
```

### Database (13 tables)

`roles`, `users`, `event_categories`, `events`, `ticket_categories`, `bookings`, `booking_items`, `payments`,
`e_tickets`, `check_ins`, `payment_logs`, `activity_logs`, `event_officers`, laid out as in the ERD in PRD §8.2.
These columns are unique: `email`, `slug`, `booking_code`, `payment_reference`, `ticket_code`, `qr_token`.
`bookings` also stores `customer_name/email/phone`, the buyer details entered at checkout.

### Key business rules and how they are enforced

| Rule (PRD) | Implementation |
|---|---|
| **No overselling** (§8.4) | Seats are reserved with a single conditional `UPDATE … SET reserved_qty = reserved_qty + n WHERE reserved_qty + sold_qty + n <= quota`. If no row changes, nothing is reserved. When two buyers want the last seat, the database lets only one of them have it. |
| Seats released on expiry or cancellation | `BookingService::release()` only acts on a booking that is still `pending`, so it never runs twice on the same booking. |
| Paid → reserved seats become sold, then tickets are issued | `PaymentService::markPaid()` runs as one database transaction: payment `pending→paid`, booking `pending→paid`, `reserved→sold`, then e-tickets. Any other pending payment attempts are marked failed. |
| **Only one successful payment per booking** (§8.3) | The booking moves to paid only if it is still `pending`. |
| **Webhook security** (§11.5) | HMAC-SHA256 signature in the `X-Signature` header, payment reference and amount must match, only legal status changes are allowed, a repeated `event_id` is acknowledged and ignored, and every callback is stored in `payment_logs`. |
| Price snapshot | `booking_items.unit_price` keeps the price paid even if the event's price changes later. |
| Total (§11.1) | `(price × qty) + admin fee − discount`. Example: 2 × Rp250,000 + Rp5,000 = Rp505,000. |
| **QR security** (§11.4) | Each QR holds a random 40-hex-character token, not the ticket number. Check-in is an atomic `UPDATE … SET status='used' WHERE status='valid'`, so if two officers scan the same ticket at once, only one succeeds. Every scan is logged with the officer and time, accepted or rejected. Officers can only validate events they are assigned to, and organizers only their own events. |
| Ownership (§3) | Organizers only see and edit their own events, tickets, bookings, payments, reports and check-ins. Customers only see their own bookings and tickets. |
| Security (§6) | Passwords hashed with `password_hash`; CSRF on every form; the query builder escapes input, which blocks SQL injection; output goes through `esc()` to block XSS; the session ID is regenerated at login; uploaded posters are checked by their real file type (jpeg/png/webp, max 2 MB), saved under a random name, and PHP execution is blocked in `public/uploads/.htaccess`; `.env` is git-ignored. |
| Audit (NFR-015) | `activity_logs` records logins (including failed ones), registrations, bookings, payments, and user/event/ticket changes. |

### Routes (main ones)

| Method | URL | Who |
|---|---|---|
| GET | `/`, `/events`, `/events/{slug}` | everyone |
| GET/POST | `/login`, `/register`, `/auth/login`, `/auth/register`, `/logout` | everyone |
| GET/POST | `/customer/dashboard`, `/customer/bookings[/{code}]`, `/customer/payments`, `/customer/tickets[/{code}/pdf]`, `/customer/profile` | logged in |
| GET | `/admin/dashboard`, `/admin/checkin` (+POST) | admin, organizer, officer |
| CRUD | `/admin/events`, `/admin/events/{id}/tickets`, `/admin/bookings`, `/admin/payments` (+verify), `/admin/etickets`, `/admin/reports[/export]` | admin, organizer |
| CRUD | `/admin/users`, `/admin/categories` | admin |
| POST | `/webhooks/payment` | payment gateway (signed) |

PUT and DELETE are sent from HTML forms with a hidden `_method` field, as CodeIgniter expects.

### Payment gateway

There is no real gateway yet. **SandboxGatewayController** stands in for one: its *Bayar* button builds the same signed
JSON callback a gateway would send and runs it through the real webhook handler. To connect Midtrans, Xendit or
another provider, create the charge in `PaymentService::create()` and translate the provider's callback format in
`WebhookController`. Everything after that (checks, idempotency, issuing tickets) stays the same.

Testing the webhook by hand:

```bash
BODY='{"event_id":"evt-1","reference":"PAY-XXXX","status":"paid","amount":"505000.00"}'
SIG=$(printf '%s' "$BODY" | openssl dgst -sha256 -hmac "$WEBHOOK_SECRET" | cut -d' ' -f2)
curl -X POST http://localhost:8080/webhooks/payment -H "X-Signature: $SIG" -d "$BODY"
```

Admins and organizers can also mark a pending payment as paid by hand (**Pembayaran → Verifikasi**), for example after
checking a bank transfer. This goes through the same `markPaid()` path.

### Reports (PDF + Excel, filterable by date)

Event list · Sales per ticket category · Revenue per event · Payment transactions · Attendee list · Attendance.

---

## 4. Not included yet (outside the PRD MVP §15.1, or needs external accounts)

- **Real payment gateway**: only the sandbox above (see *Payment gateway*).
- **Sending e-tickets by email** (FR-050) and **forgot/reset password** (FR-004): both need an SMTP account. Set up `Config\Email` and add them when one is available.
- **Admin approval step before an event is published**: the PRD makes it optional. Organizers publish their own events.
- **Settings page**: admin fee, payment timeout and webhook secret are set in `.env`.
- **Refunds**: the `refunded` status exists in the schema, but there is no refund workflow. If a payment arrives after its booking expired, it is rejected with HTTP 409 and must be refunded by hand.
- Everything under PRD §15.2 (vouchers, seating plans, WhatsApp notifications, mobile apps, ...).

## 5. Production notes

- Set `CI_ENVIRONMENT = production`, use an `https://` `app.baseURL`, and set `app.forceGlobalSecureRequests = true` (HTTPS is required by NFR-003).
- Point the web server's document root at `public/`.
- Use a long random `tiketin.webhookSecret`.
- Schedule `php spark bookings:expire` and regular database backups (NFR-014).
- The CDN assets (Bootstrap, Bootstrap Icons, DataTables, Chart.js, html5-qrcode) need internet access. The camera scanner only works over HTTPS or on `localhost`.
