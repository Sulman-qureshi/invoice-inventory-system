-- StockLedger — Invoice & Inventory Management System
-- MySQL 8 schema (portfolio demo project)

CREATE DATABASE IF NOT EXISTS stockledger
  CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci;
USE stockledger;

CREATE TABLE users (
    id            BIGINT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
    name          VARCHAR(120) NOT NULL,
    email         VARCHAR(190) NOT NULL UNIQUE,
    password_hash VARCHAR(255) NOT NULL,
    role          ENUM('admin', 'staff') NOT NULL DEFAULT 'staff',
    created_at    TIMESTAMP NOT NULL DEFAULT CURRENT_TIMESTAMP
) ENGINE = InnoDB;

CREATE TABLE customers (
    id         BIGINT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
    name       VARCHAR(160) NOT NULL,
    email      VARCHAR(190) NULL,
    phone      VARCHAR(40) NULL,
    address    VARCHAR(255) NULL,
    created_at TIMESTAMP NOT NULL DEFAULT CURRENT_TIMESTAMP
) ENGINE = InnoDB;

CREATE TABLE products (
    id            BIGINT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
    name          VARCHAR(160) NOT NULL,
    sku           VARCHAR(60) NOT NULL UNIQUE,
    unit_price    DECIMAL(12, 2) NOT NULL DEFAULT 0,
    stock_qty     INT NOT NULL DEFAULT 0,
    capacity      INT NOT NULL DEFAULT 0,
    reorder_level INT NOT NULL DEFAULT 10,
    created_at    TIMESTAMP NOT NULL DEFAULT CURRENT_TIMESTAMP,
    updated_at    TIMESTAMP NOT NULL DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
    INDEX idx_products_stock (stock_qty, reorder_level)
) ENGINE = InnoDB;

CREATE TABLE invoices (
    id          BIGINT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
    invoice_no  VARCHAR(30) NOT NULL UNIQUE,
    customer_id BIGINT UNSIGNED NOT NULL,
    issued_on   DATE NOT NULL,
    due_on      DATE NOT NULL,
    status      ENUM('pending', 'paid', 'overdue', 'cancelled') NOT NULL DEFAULT 'pending',
    subtotal    DECIMAL(12, 2) NOT NULL DEFAULT 0,
    tax         DECIMAL(12, 2) NOT NULL DEFAULT 0,
    total       DECIMAL(12, 2) NOT NULL DEFAULT 0,
    paid_at     TIMESTAMP NULL,
    created_at  TIMESTAMP NOT NULL DEFAULT CURRENT_TIMESTAMP,
    CONSTRAINT fk_invoices_customer
        FOREIGN KEY (customer_id) REFERENCES customers (id) ON DELETE RESTRICT,
    INDEX idx_invoices_status_due (status, due_on)
) ENGINE = InnoDB;

CREATE TABLE invoice_items (
    id          BIGINT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
    invoice_id  BIGINT UNSIGNED NOT NULL,
    product_id  BIGINT UNSIGNED NOT NULL,
    quantity    INT NOT NULL,
    unit_price  DECIMAL(12, 2) NOT NULL,
    line_total  DECIMAL(12, 2) NOT NULL,
    CONSTRAINT fk_items_invoice
        FOREIGN KEY (invoice_id) REFERENCES invoices (id) ON DELETE CASCADE,
    CONSTRAINT fk_items_product
        FOREIGN KEY (product_id) REFERENCES products (id) ON DELETE RESTRICT
) ENGINE = InnoDB;

CREATE TABLE stock_movements (
    id          BIGINT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
    product_id  BIGINT UNSIGNED NOT NULL,
    change_qty  INT NOT NULL,               -- negative = stock out, positive = stock in
    reason      VARCHAR(120) NOT NULL,      -- e.g. 'invoice', 'restock', 'adjustment'
    reference   VARCHAR(60) NULL,           -- e.g. invoice number
    created_at  TIMESTAMP NOT NULL DEFAULT CURRENT_TIMESTAMP,
    CONSTRAINT fk_movements_product
        FOREIGN KEY (product_id) REFERENCES products (id) ON DELETE CASCADE,
    INDEX idx_movements_product (product_id, created_at)
) ENGINE = InnoDB;
