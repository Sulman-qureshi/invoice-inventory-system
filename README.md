# StockLedger — Invoice & Inventory Management System

A business management system built with **PHP (PDO) and MySQL** for a wholesale/distribution business: create invoices, track payments, and keep an eye on stock levels with automatic low-stock alerts.

> **Portfolio demo project.** Built as a demonstration of PHP/MySQL development skills. All customers, products, and figures are sample demo data; this was not built for a client.

![StockLedger dashboard](docs/screenshot.png)

## Features

- **Dashboard KPIs** — monthly revenue, outstanding payments, invoices issued, low-stock count
- **Invoice management** — create invoices with line items, search by number/customer, filter by Paid / Pending / Overdue, one-click "Mark Paid"
- **Automatic stock deduction** — creating an invoice reduces product stock and logs a stock movement, inside a database transaction
- **Inventory tracking** — stock level bars, warehouse capacity, reorder levels, Critical / Low / In Stock badges
- **Low-stock alerts** — sidebar alert card and a dedicated alerts panel
- **Sales reporting** — monthly sales bar chart and payment-collection donut summary
- **Overdue automation** — pending invoices past their due date flip to Overdue automatically

## Tech Stack

| Layer | Technology |
|---|---|
| Backend | PHP 8.1+ (no framework, clean MVC structure) |
| Database | MySQL 8 via PDO with prepared statements |
| Frontend | Server-rendered views + vanilla JavaScript |
| Security | Prepared statements everywhere, escaped output, transactions for stock changes |

## Project Structure

```
02-php-invoice-inventory/
├── preview/                    # Zero-install interactive demo (open index.html)
│   ├── index.html
│   ├── styles.css
│   └── app.js
├── public/
│   ├── index.php               # Front controller / router
│   └── assets/styles.css
├── app/
│   ├── Controllers/            # Dashboard, Invoice, Product
│   ├── Models/                 # Product, Customer, Invoice (PDO)
│   └── Views/                  # Server-rendered pages
├── config/database.php         # PDO connection (env-based credentials)
└── database/
    ├── schema.sql              # Tables, keys, indexes
    └── seed.sql                # Demo customers, products, invoices
```

## How to Run

### Quick preview (no install)

Open `preview/index.html` in any browser. Invoice search/filter, "Mark Paid", the create-invoice modal (with live total + stock update), stock bars, and alerts all work with local sample data.

### Full PHP/MySQL app

Requires PHP 8.1+ with `pdo_mysql` and MySQL 8 (XAMPP/Laragon also work).

```bash
# 1. Create the database and demo data
mysql -u root -p < database/schema.sql
mysql -u root -p < database/seed.sql

# 2. Configure credentials if needed (defaults: root / no password)
export DB_HOST=127.0.0.1 DB_NAME=stockledger DB_USER=root DB_PASS=yourpassword

# 3. Start the built-in server
php -S localhost:8000 -t public
# Open http://localhost:8000
```

### Database design notes

- `invoices` + `invoice_items` model multi-line invoices with subtotal, tax, and total.
- `stock_movements` is an audit log of every stock change (invoice, restock, adjustment).
- Foreign keys protect referential integrity; indexes cover status/due-date and low-stock queries.
- Invoice creation runs in a transaction: if any line lacks stock, nothing is written.

## LinkedIn Project Entry

**Name:** Invoice & Inventory Management System — PHP & MySQL (Demo Project)

**Description:** A PHP and MySQL business management demo for invoicing and inventory control, featuring invoice creation with automatic stock deduction, payment tracking with overdue detection, low-stock alerts, and a sales dashboard with revenue reporting. Built as a portfolio project to demonstrate PDO prepared statements, relational database design, and transaction-safe stock handling.

**Skills:** PHP · MySQL · Back-End Web Development · Database Development · Web Development
