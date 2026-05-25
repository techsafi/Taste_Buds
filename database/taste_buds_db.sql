-- ============================================================
-- Taste Buds Catering Management System
-- Database Schema: taste_buds_db
-- MySQL 8.x Compatible
-- ============================================================

-- Create Database
CREATE DATABASE IF NOT EXISTS taste_buds_db;
USE taste_buds_db;

-- ============================================================
-- Table: users
-- Purpose: Store system users (admin, manager, staff)
-- ============================================================
CREATE TABLE IF NOT EXISTS users (
    user_id      INT AUTO_INCREMENT PRIMARY KEY,
    full_name    VARCHAR(150) NOT NULL,
    username     VARCHAR(80) UNIQUE NOT NULL,
    email        VARCHAR(150) UNIQUE NOT NULL,
    password     VARCHAR(255) NOT NULL,          -- bcrypt hashed
    role         ENUM('admin','manager','staff') NOT NULL,
    phone        VARCHAR(20),
    status       ENUM('active','inactive') DEFAULT 'active',
    created_at   TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    updated_at   TIMESTAMP DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
    
    KEY idx_username (username),
    KEY idx_email (email),
    KEY idx_role (role),
    KEY idx_status (status)
);

-- ============================================================
-- Table: clients
-- Purpose: Store customer/client information
-- ============================================================
CREATE TABLE IF NOT EXISTS clients (
    client_id    INT AUTO_INCREMENT PRIMARY KEY,
    full_name    VARCHAR(150) NOT NULL,
    email        VARCHAR(150),
    phone        VARCHAR(20) NOT NULL,
    address      TEXT,
    company_name VARCHAR(150),
    status       ENUM('active','inactive') DEFAULT 'active',
    created_at   TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    
    KEY idx_email (email),
    KEY idx_phone (phone),
    KEY idx_status (status)
);

-- ============================================================
-- Table: food_items
-- Purpose: Manage food inventory
-- ============================================================
CREATE TABLE IF NOT EXISTS food_items (
    item_id      INT AUTO_INCREMENT PRIMARY KEY,
    item_name    VARCHAR(150) NOT NULL,
    category     VARCHAR(100),
    unit         VARCHAR(50),                    -- e.g., kg, litres, pieces
    quantity     DECIMAL(10,2) DEFAULT 0,
    unit_price   DECIMAL(10,2) NOT NULL,
    reorder_level DECIMAL(10,2) DEFAULT 5,
    description  TEXT,
    created_at   TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    updated_at   TIMESTAMP DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
    
    KEY idx_category (category),
    KEY idx_quantity (quantity)
);

-- ============================================================
-- Table: equipment
-- Purpose: Tracks catering equipment
-- ============================================================
CREATE TABLE IF NOT EXISTS equipment (
    equipment_id   INT AUTO_INCREMENT PRIMARY KEY,
    name           VARCHAR(150) NOT NULL,
    quantity       INT DEFAULT 0,
    condition_status ENUM('good','fair','poor') DEFAULT 'good',
    description    TEXT,
    purchase_date  DATE,
    last_serviced  DATE,
    created_at     TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    
    KEY idx_condition (condition_status)
);

-- ============================================================
-- Table: supplies
-- Purpose: Tracks non-food supplies (napkins, plates, etc.)
-- ============================================================
CREATE TABLE IF NOT EXISTS supplies (
    supply_id    INT AUTO_INCREMENT PRIMARY KEY,
    supply_name  VARCHAR(150) NOT NULL,
    category     VARCHAR(100),
    quantity     INT DEFAULT 0,
    unit         VARCHAR(50),
    reorder_level INT DEFAULT 10,
    unit_cost    DECIMAL(10,2),
    created_at   TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    
    KEY idx_category (category)
);

-- ============================================================
-- Table: events
-- Purpose: Manages catering events/bookings
-- ============================================================
CREATE TABLE IF NOT EXISTS events (
    event_id      INT AUTO_INCREMENT PRIMARY KEY,
    client_id     INT NOT NULL,
    event_name    VARCHAR(200) NOT NULL,
    event_type    VARCHAR(100),                  -- wedding, conference, party
    event_date    DATE NOT NULL,
    start_time    TIME,
    end_time      TIME,
    venue         VARCHAR(255),
    guest_count   INT,
    status        ENUM('pending','confirmed','completed','cancelled') DEFAULT 'pending',
    notes         TEXT,
    assigned_to   INT,                           -- FK → users.user_id
    created_at    TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    updated_at    TIMESTAMP DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
    
    FOREIGN KEY (client_id) REFERENCES clients(client_id) ON DELETE CASCADE,
    FOREIGN KEY (assigned_to) REFERENCES users(user_id) ON DELETE SET NULL,
    KEY idx_client (client_id),
    KEY idx_event_date (event_date),
    KEY idx_status (status),
    KEY idx_assigned (assigned_to)
);

-- ============================================================
-- Table: orders
-- Purpose: Manages food/service orders linked to events
-- ============================================================
CREATE TABLE IF NOT EXISTS orders (
    order_id     INT AUTO_INCREMENT PRIMARY KEY,
    client_id    INT NOT NULL,
    event_id     INT,
    order_date   DATE NOT NULL,
    delivery_date DATE,
    total_amount DECIMAL(10,2) DEFAULT 0,
    status       ENUM('pending','processing','delivered','cancelled') DEFAULT 'pending',
    notes        TEXT,
    created_by   INT,
    created_at   TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    updated_at   TIMESTAMP DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
    
    FOREIGN KEY (client_id) REFERENCES clients(client_id) ON DELETE CASCADE,
    FOREIGN KEY (event_id) REFERENCES events(event_id) ON DELETE SET NULL,
    FOREIGN KEY (created_by) REFERENCES users(user_id) ON DELETE SET NULL,
    KEY idx_client (client_id),
    KEY idx_event (event_id),
    KEY idx_order_date (order_date),
    KEY idx_status (status),
    KEY idx_created_by (created_by)
);

-- ============================================================
-- Table: order_items
-- Purpose: Line items for each order
-- ============================================================
CREATE TABLE IF NOT EXISTS order_items (
    order_item_id INT AUTO_INCREMENT PRIMARY KEY,
    order_id      INT NOT NULL,
    item_id       INT NOT NULL,
    quantity      DECIMAL(10,2) NOT NULL,
    unit_price    DECIMAL(10,2) NOT NULL,
    subtotal      DECIMAL(10,2) GENERATED ALWAYS AS (quantity * unit_price) STORED,
    
    FOREIGN KEY (order_id) REFERENCES orders(order_id) ON DELETE CASCADE,
    FOREIGN KEY (item_id) REFERENCES food_items(item_id) ON DELETE RESTRICT,
    KEY idx_order (order_id),
    KEY idx_item (item_id)
);

-- ============================================================
-- Table: payments
-- Purpose: Records payments from clients
-- ============================================================
CREATE TABLE IF NOT EXISTS payments (
    payment_id    INT AUTO_INCREMENT PRIMARY KEY,
    order_id      INT NOT NULL,
    client_id     INT NOT NULL,
    amount        DECIMAL(10,2) NOT NULL,
    payment_date  DATE NOT NULL,
    payment_method ENUM('cash','mpesa','bank_transfer','cheque') NOT NULL,
    reference_no  VARCHAR(100),
    status        ENUM('paid','partial','unpaid') DEFAULT 'unpaid',
    recorded_by   INT,
    created_at    TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    
    FOREIGN KEY (order_id) REFERENCES orders(order_id) ON DELETE CASCADE,
    FOREIGN KEY (client_id) REFERENCES clients(client_id) ON DELETE CASCADE,
    FOREIGN KEY (recorded_by) REFERENCES users(user_id) ON DELETE SET NULL,
    KEY idx_order (order_id),
    KEY idx_client (client_id),
    KEY idx_payment_date (payment_date),
    KEY idx_method (payment_method)
);

-- ============================================================
-- Table: activity_logs
-- Purpose: Audit trail for system activities
-- ============================================================
CREATE TABLE IF NOT EXISTS activity_logs (
    log_id       INT AUTO_INCREMENT PRIMARY KEY,
    user_id      INT,
    action       VARCHAR(255) NOT NULL,
    module       VARCHAR(100),
    ip_address   VARCHAR(45),
    log_time     TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    
    FOREIGN KEY (user_id) REFERENCES users(user_id) ON DELETE SET NULL,
    KEY idx_user (user_id),
    KEY idx_module (module),
    KEY idx_log_time (log_time)
);

-- ============================================================
-- SEED DATA
-- ============================================================

-- Insert Admin User (password: admin123 hashed with password_hash())
INSERT INTO users (full_name, username, email, password, role, phone, status) VALUES
('Admin User', 'admin', 'admin@tastebuds.local', '$2y$10$5Q2iuqYZZ0vJ.MzLNbJ/Z.YvLLp1g/ZqT0bz8L4bZZ5r8Kx3R.8DO', 'admin', '0700000000', 'active');

-- Insert Manager User (password: manager123)
INSERT INTO users (full_name, username, email, password, role, phone, status) VALUES
('Manager User', 'manager', 'manager@tastebuds.local', '$2y$10$4d1yM9wYvJ.MzLNbJ/Z.YvLLp1g/ZqT0bz8L4bZZ5r8Kx3R.8DO', 'manager', '0700000001', 'active');

-- Insert Staff User (password: staff123)
INSERT INTO users (full_name, username, email, password, role, phone, status) VALUES
('Staff User', 'staff', 'staff@tastebuds.local', '$2y$10$3c0xL8vLwJ.MzLNbJ/Z.YvLLp1g/ZqT0bz8L4bZZ5r8Kx3R.8DO', 'staff', '0700000002', 'active');

-- Insert Sample Clients
INSERT INTO clients (full_name, email, phone, address, company_name, status) VALUES
('John Mwangi', 'john@example.com', '0712345678', 'Nairobi, Kenya', 'XYZ Corp', 'active'),
('Sarah Kipchoge', 'sarah@example.com', '0712345679', 'Nairobi, Kenya', 'ABC Ltd', 'active'),
('Peter Kamau', 'peter@example.com', '0712345680', 'Nairobi, Kenya', NULL, 'active');

-- Insert Sample Food Items
INSERT INTO food_items (item_name, category, unit, quantity, unit_price, reorder_level, description) VALUES
('Beef Steak (kg)', 'Meat', 'kg', 50, 850.00, 10, 'Premium beef steaks'),
('Chicken Breast (kg)', 'Meat', 'kg', 75, 450.00, 15, 'Fresh chicken breasts'),
('Rice (kg)', 'Carbs', 'kg', 100, 120.00, 25, 'Basmati rice'),
('Vegetables Mix (kg)', 'Vegetables', 'kg', 40, 300.00, 10, 'Mixed fresh vegetables'),
('Ugali Flour (kg)', 'Carbs', 'kg', 60, 80.00, 20, 'Maize flour for ugali'),
('Cooking Oil (litres)', 'Oil', 'litre', 30, 650.00, 5, 'Sunflower cooking oil');

-- Insert Sample Equipment
INSERT INTO equipment (name, quantity, condition_status, description, purchase_date, last_serviced) VALUES
('Large Cooking Pot', 5, 'good', 'Heavy duty stainless steel', '2024-01-15', '2025-05-01'),
('Serving Trays', 20, 'good', 'Stainless steel serving trays', '2024-02-10', '2025-04-20'),
('Serving Spoons', 30, 'fair', 'Large serving utensils', '2023-08-05', '2024-12-15'),
('Plates (set of 12)', 10, 'good', 'Premium dinnerware sets', '2024-03-20', '2025-03-20');

-- Insert Sample Supplies
INSERT INTO supplies (supply_name, category, quantity, unit, reorder_level, unit_cost) VALUES
('Napkins (pack)', 'Disposables', 50, 'pack', 10, 150.00),
('Paper Plates', 'Disposables', 100, box', 25, 450.00),
('Plastic Cups', 'Disposables', 200, 'box', 50, 300.00),
('Tablecloths', 'Linens', 15, 'piece', 3, 500.00);

-- ============================================================
-- End of Schema
-- ============================================================
