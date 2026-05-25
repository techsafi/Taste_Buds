# Catering Management System — Implementation Plan
### Case of Taste Buds Catering | PHP & MySQL Stack

---

## Table of Contents
1. [Project Overview](#1-project-overview)
2. [System Architecture](#2-system-architecture)
3. [Technology Stack](#3-technology-stack)
4. [Database Design](#4-database-design)
5. [Module Breakdown](#5-module-breakdown)
6. [Phase-by-Phase Implementation Plan](#6-phase-by-phase-implementation-plan)
7. [Folder & File Structure](#7-folder--file-structure)
8. [Security Considerations](#8-security-considerations)
9. [Testing Plan](#9-testing-plan)
10. [Deployment Plan](#10-deployment-plan)
11. [Sample Report Types](#11-sample-report-types)

---

## 1. Project Overview

**System Name:** Taste Buds Catering Management System (TBCMS)  
**Client:** Taste Buds Catering  
**Backend Language:** PHP (v8.x)  
**Database:** MySQL (v8.x)  
**Frontend:** HTML5, CSS3, JavaScript (Vanilla + optional Bootstrap 5)  
**Architecture:** MVC-inspired (no full framework — plain PHP)

### System Objectives (Mapped from Study)

| # | Objective | Module |
|---|-----------|--------|
| 1 | Authenticate users via secure login | Authentication Module |
| 2 | Manage catering resources (food, equipment, supplies) | Inventory/Resource Module |
| 3 | Manage operations (orders, events, bookings) | Operations Module |
| 4 | Manage records (staff, clients, users) | Records Management Module |
| 5 | Generate reports | Reports Module |

---

## 2. System Architecture

```
[Browser / Client]
      |
      | HTTP Requests
      v
[PHP Front Controller / Router] — index.php
      |
      |— /auth      → Login, Logout, Session Management
      |— /dashboard → Role-based Dashboard
      |— /resources → Food Items, Equipment, Supplies
      |— /operations→ Orders, Events, Bookings
      |— /records   → Staff, Clients, Users
      |— /reports   → PDF/HTML Reports
      |
      v
[PHP Business Logic Layer — Controllers]
      |
      v
[PHP Data Access Layer — Models]
      |
      v
[MySQL Database — taste_buds_db]
```

### User Roles

| Role | Access Level |
|------|-------------|
| Admin | Full system access |
| Manager | All modules except user management |
| Staff | Operations and own task view |
| Client | View own bookings/orders only (optional portal) |

---

## 3. Technology Stack

| Component | Technology | Purpose |
|-----------|-----------|---------|
| Server Language | PHP 8.x | Business logic, routing, session management |
| Database | MySQL 8.x | Persistent data storage |
| Frontend | HTML5 + CSS3 | UI structure and styling |
| CSS Framework | Bootstrap 5 | Responsive layout, components |
| JavaScript | Vanilla JS / jQuery | Form validation, AJAX, dynamic UI |
| Charts | Chart.js | Dashboard graphs and report visuals |
| PDF Export | mPDF or TCPDF (PHP library) | Printable reports |
| Web Server | Apache (XAMPP/WAMP for dev) | Serve PHP files |
| Version Control | Git + GitHub | Source code management |

---

## 4. Database Design

### Database Name: `taste_buds_db`

---

### 4.1 Table: `users`
Stores all system users (admin, manager, staff).

```sql
CREATE TABLE users (
    user_id      INT AUTO_INCREMENT PRIMARY KEY,
    full_name    VARCHAR(150) NOT NULL,
    username     VARCHAR(80) UNIQUE NOT NULL,
    email        VARCHAR(150) UNIQUE NOT NULL,
    password     VARCHAR(255) NOT NULL,          -- bcrypt hashed
    role         ENUM('admin','manager','staff') NOT NULL,
    phone        VARCHAR(20),
    status       ENUM('active','inactive') DEFAULT 'active',
    created_at   TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    updated_at   TIMESTAMP DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP
);
```

---

### 4.2 Table: `clients`
Stores customer/client information.

```sql
CREATE TABLE clients (
    client_id    INT AUTO_INCREMENT PRIMARY KEY,
    full_name    VARCHAR(150) NOT NULL,
    email        VARCHAR(150),
    phone        VARCHAR(20) NOT NULL,
    address      TEXT,
    company_name VARCHAR(150),
    status       ENUM('active','inactive') DEFAULT 'active',
    created_at   TIMESTAMP DEFAULT CURRENT_TIMESTAMP
);
```

---

### 4.3 Table: `food_items`
Manages food inventory.

```sql
CREATE TABLE food_items (
    item_id      INT AUTO_INCREMENT PRIMARY KEY,
    item_name    VARCHAR(150) NOT NULL,
    category     VARCHAR(100),
    unit         VARCHAR(50),                    -- e.g., kg, litres, pieces
    quantity     DECIMAL(10,2) DEFAULT 0,
    unit_price   DECIMAL(10,2) NOT NULL,
    reorder_level DECIMAL(10,2) DEFAULT 5,
    description  TEXT,
    created_at   TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    updated_at   TIMESTAMP DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP
);
```

---

### 4.4 Table: `equipment`
Tracks catering equipment.

```sql
CREATE TABLE equipment (
    equipment_id   INT AUTO_INCREMENT PRIMARY KEY,
    name           VARCHAR(150) NOT NULL,
    quantity       INT DEFAULT 0,
    condition_status ENUM('good','fair','poor') DEFAULT 'good',
    description    TEXT,
    purchase_date  DATE,
    last_serviced  DATE,
    created_at     TIMESTAMP DEFAULT CURRENT_TIMESTAMP
);
```

---

### 4.5 Table: `supplies`
Tracks non-food supplies (napkins, plates, etc.).

```sql
CREATE TABLE supplies (
    supply_id    INT AUTO_INCREMENT PRIMARY KEY,
    supply_name  VARCHAR(150) NOT NULL,
    category     VARCHAR(100),
    quantity     INT DEFAULT 0,
    unit         VARCHAR(50),
    reorder_level INT DEFAULT 10,
    unit_cost    DECIMAL(10,2),
    created_at   TIMESTAMP DEFAULT CURRENT_TIMESTAMP
);
```

---

### 4.6 Table: `events`
Manages catering events/bookings.

```sql
CREATE TABLE events (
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
    FOREIGN KEY (client_id) REFERENCES clients(client_id),
    FOREIGN KEY (assigned_to) REFERENCES users(user_id)
);
```

---

### 4.7 Table: `orders`
Manages food/service orders linked to events.

```sql
CREATE TABLE orders (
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
    FOREIGN KEY (client_id) REFERENCES clients(client_id),
    FOREIGN KEY (event_id) REFERENCES events(event_id),
    FOREIGN KEY (created_by) REFERENCES users(user_id)
);
```

---

### 4.8 Table: `order_items`
Line items for each order.

```sql
CREATE TABLE order_items (
    order_item_id INT AUTO_INCREMENT PRIMARY KEY,
    order_id      INT NOT NULL,
    item_id       INT NOT NULL,
    quantity      DECIMAL(10,2) NOT NULL,
    unit_price    DECIMAL(10,2) NOT NULL,
    subtotal      DECIMAL(10,2) GENERATED ALWAYS AS (quantity * unit_price) STORED,
    FOREIGN KEY (order_id) REFERENCES orders(order_id),
    FOREIGN KEY (item_id) REFERENCES food_items(item_id)
);
```

---

### 4.9 Table: `payments`
Records payments from clients.

```sql
CREATE TABLE payments (
    payment_id    INT AUTO_INCREMENT PRIMARY KEY,
    order_id      INT NOT NULL,
    client_id     INT NOT NULL,
    amount        DECIMAL(10,2) NOT NULL,
    payment_date  DATE NOT NULL,
    payment_method ENUM('cash','mpesa','bank_transfer','cheque') NOT NULL,
    reference_no  VARCHAR(100),
    status        ENUM('paid','partial','unpaid') DEFAULT 'unpaid',
    recorded_by   INT,
    FOREIGN KEY (order_id) REFERENCES orders(order_id),
    FOREIGN KEY (client_id) REFERENCES clients(client_id),
    FOREIGN KEY (recorded_by) REFERENCES users(user_id)
);
```

---

### 4.10 Table: `activity_logs`
Audit trail for system activities.

```sql
CREATE TABLE activity_logs (
    log_id       INT AUTO_INCREMENT PRIMARY KEY,
    user_id      INT,
    action       VARCHAR(255) NOT NULL,
    module       VARCHAR(100),
    ip_address   VARCHAR(45),
    log_time     TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    FOREIGN KEY (user_id) REFERENCES users(user_id)
);
```

---

## 5. Module Breakdown

### Module 1: Authentication & Access Control
- Login form with username/password validation
- Password hashing with `password_hash()` / `password_verify()`
- Session management (`$_SESSION`)
- Role-based redirection after login
- Logout with session destruction
- "Remember Me" (optional cookie-based)
- Login attempt limiting (brute force protection)

### Module 2: Dashboard
- Role-specific dashboard view
- Summary cards: Total Orders, Upcoming Events, Low Stock Alerts, Revenue Today
- Recent activity feed
- Charts: Orders per month (Chart.js), Revenue trend, Event status distribution

### Module 3: Resource Management
**3a. Food Inventory**
- Add / Edit / Delete food items
- Track stock quantities; trigger alerts when below reorder level
- Stock-in form (receiving supplies)
- Stock deduction on order processing

**3b. Equipment Management**
- Add / Edit / Delete equipment records
- Track condition status
- Equipment assignment to events

**3c. Supplies Management**
- Add / Edit / Delete supplies
- Reorder level alerts

### Module 4: Operations Management
**4a. Event Management**
- Create, update, view, cancel events
- Assign staff to events
- Event calendar view (optional)
- Event status workflow: Pending → Confirmed → Completed

**4b. Order Management**
- Create orders linked to clients and events
- Add line items (food items with qty)
- Auto-calculate totals
- Status workflow: Pending → Processing → Delivered

**4c. Booking Management**
- View all bookings in a calendar or table format
- Filter by date, status, client

**4d. Payment Management**
- Record payments against orders
- Partial vs. full payment tracking
- M-Pesa / cash / bank transfer options

### Module 5: Records Management
**5a. Client Management**
- Add / Edit / View / Deactivate clients
- Client history (orders, events, payments)

**5b. Staff Management**
- Add / Edit / View staff details
- Staff assignment to events
- View staff workload

**5c. User Account Management** *(Admin only)*
- Create system user accounts
- Assign roles
- Reset passwords
- Activate/deactivate accounts

### Module 6: Reports
- Orders Report (by date range, client, status)
- Events Report (upcoming, completed, cancelled)
- Inventory Report (stock levels, low-stock items)
- Payment/Revenue Report (daily, weekly, monthly)
- Activity Log Report (who did what and when)
- Export to PDF using mPDF/TCPDF
- Print-friendly views

---

## 6. Phase-by-Phase Implementation Plan

---

### PHASE 0 — Environment Setup (Week 1)
**Goal:** Prepare the development environment before writing any application code.

- [ ] Install XAMPP or WAMP (Apache + PHP + MySQL)
- [ ] Install VS Code with PHP IntelliSense extension
- [ ] Initialize Git repository
- [ ] Create project folder: `taste_buds_cms/`
- [ ] Create MySQL database: `taste_buds_db`
- [ ] Run all CREATE TABLE SQL scripts
- [ ] Insert seed/test data (admin user, sample food items)
- [ ] Download Bootstrap 5, Chart.js, mPDF via Composer or manually
- [ ] Set up `config/database.php` with DB credentials
- [ ] Test DB connection script

**Deliverable:** Working dev environment with database ready.

---

### PHASE 1 — Core Foundation (Week 2)
**Goal:** Build the structural skeleton shared by all modules.

- [ ] Build `index.php` front controller / router
- [ ] Create base layout: `templates/header.php`, `templates/footer.php`, `templates/sidebar.php`
- [ ] Build helper functions: `helpers/auth.php`, `helpers/functions.php`
- [ ] Build session management logic
- [ ] Create 404 / error pages
- [ ] Set up CSS base styles and responsive grid

**Deliverable:** Navigable shell with consistent layout.

---

### PHASE 2 — Authentication Module (Week 2–3)
**Goal:** Implement secure login and role-based access.

- [ ] Build `views/auth/login.php` — login form
- [ ] Build `controllers/AuthController.php`
  - Validate input (sanitize, check empty)
  - Query DB for username match
  - `password_verify()` against stored hash
  - Set `$_SESSION['user_id']`, `$_SESSION['role']`
  - Log login event to `activity_logs`
- [ ] Build logout route — destroy session, redirect to login
- [ ] Build `middleware/auth_check.php` — guard all protected pages
- [ ] Build role-based redirect logic
- [ ] Test with Admin, Manager, Staff accounts

**Deliverable:** Fully working login/logout with session protection.

---

### PHASE 3 — Dashboard (Week 3)
**Goal:** Build the role-aware home screen.

- [ ] Build `controllers/DashboardController.php`
  - Query: count of today's orders
  - Query: upcoming events (next 7 days)
  - Query: low-stock food items
  - Query: total revenue this month
- [ ] Build `views/dashboard/index.php`
  - Summary stat cards
  - Chart.js bar chart — orders per month
  - Chart.js doughnut — event status breakdown
  - Recent orders/events table
- [ ] Apply role filtering (staff sees limited cards)

**Deliverable:** Informative, role-sensitive dashboard.

---

### PHASE 4 — Resource Management Module (Week 4–5)
**Goal:** Build full CRUD for food items, equipment, and supplies.

#### 4a. Food Inventory
- [ ] `controllers/FoodController.php` — index, create, store, edit, update, delete
- [ ] `views/food/index.php` — searchable table with low-stock highlight
- [ ] `views/food/create.php` + `edit.php` — form with validation
- [ ] Stock-in form (add received quantities)
- [ ] Low-stock alert logic (badge/notification)

#### 4b. Equipment
- [ ] `controllers/EquipmentController.php`
- [ ] Views: list, create, edit
- [ ] Condition status filter

#### 4c. Supplies
- [ ] `controllers/SupplyController.php`
- [ ] Views: list, create, edit
- [ ] Reorder alert

**Deliverable:** Fully functional resource management with alerts.

---

### PHASE 5 — Operations Module (Week 6–8)
**Goal:** The core of the system — events, orders, payments.

#### 5a. Client Management (prerequisite for operations)
- [ ] `controllers/ClientController.php` — full CRUD
- [ ] `views/clients/` — list, create, edit, view history

#### 5b. Event Management
- [ ] `controllers/EventController.php`
- [ ] `views/events/` — list (filterable), create, edit, view
- [ ] Assign staff to events (dropdown from `users` table)
- [ ] Event status update buttons

#### 5c. Order Management
- [ ] `controllers/OrderController.php`
- [ ] `views/orders/create.php` — dynamic line item addition (JS)
  - Select client, select/create event
  - Add food items row by row (JS adds rows)
  - Auto-calculate subtotal and grand total
- [ ] `views/orders/index.php` — filterable order list
- [ ] `views/orders/view.php` — full order detail
- [ ] Status update (Processing → Delivered)
- [ ] Inventory deduction on order processing

#### 5d. Payment Management
- [ ] `controllers/PaymentController.php`
- [ ] `views/payments/record.php` — record payment against order
- [ ] Payment history per order
- [ ] Outstanding balance computation

**Deliverable:** End-to-end operations workflow.

---

### PHASE 6 — Records Management Module (Week 9)
**Goal:** Staff and user account management.

- [ ] `controllers/StaffController.php` (view/edit staff profiles)
- [ ] `controllers/UserController.php` — Admin only
  - Create users with hashed passwords
  - Assign roles
  - Activate/deactivate accounts
- [ ] `views/users/` — user list, create, edit
- [ ] Profile page (any user can view/edit their own profile)
- [ ] Change password form

**Deliverable:** Complete personnel and user records.

---

### PHASE 7 — Reports Module (Week 10)
**Goal:** Meaningful reports with PDF export.

- [ ] Install mPDF: `composer require mpdf/mpdf`
- [ ] `controllers/ReportController.php`
- [ ] Reports to build:
  - **Orders Report** — date range filter, group by status
  - **Revenue Report** — daily/weekly/monthly totals, payments received vs. outstanding
  - **Events Report** — upcoming, completed, by type
  - **Inventory Report** — current stock levels, low-stock items
  - **Activity Log Report** — user actions audit trail
- [ ] HTML report views with print-friendly CSS
- [ ] PDF export button using mPDF on each report
- [ ] Charts in reports using Chart.js (rendered in browser view)

**Deliverable:** Fully exportable reports for all key system data.

---

### PHASE 8 — Testing & Debugging (Week 11)
**Goal:** Ensure system is stable, secure, and correct.

- [ ] Test all CRUD operations with valid and invalid data
- [ ] Test role-based access (attempt to access restricted pages)
- [ ] Test SQL injection prevention (parameterized queries)
- [ ] Test XSS prevention (`htmlspecialchars()` on all output)
- [ ] Test session expiry behavior
- [ ] Test PDF export for all report types
- [ ] Test inventory alerts trigger correctly
- [ ] Fix all identified bugs
- [ ] Cross-browser test (Chrome, Firefox, Edge)
- [ ] Mobile responsiveness check

**Deliverable:** Tested, stable system ready for deployment.

---

### PHASE 9 — Deployment (Week 12)
**Goal:** Move from development to production server.

- [ ] Set up production hosting (cPanel / VPS with Apache + PHP + MySQL)
- [ ] Export `taste_buds_db` and import to production MySQL
- [ ] Upload project files via FTP/SFTP or Git pull
- [ ] Update `config/database.php` with production DB credentials
- [ ] Set `display_errors = Off` in php.ini
- [ ] Set file/folder permissions correctly (755 for dirs, 644 for files)
- [ ] Create initial admin account in production
- [ ] Test all features in production environment
- [ ] Train end users (manager and staff)

**Deliverable:** Live, accessible system.

---

## 7. Folder & File Structure

```
taste_buds_cms/
│
├── config/
│   ├── database.php          # DB connection (PDO)
│   └── constants.php         # App-wide constants
│
├── controllers/
│   ├── AuthController.php
│   ├── DashboardController.php
│   ├── FoodController.php
│   ├── EquipmentController.php
│   ├── SupplyController.php
│   ├── EventController.php
│   ├── OrderController.php
│   ├── PaymentController.php
│   ├── ClientController.php
│   ├── UserController.php
│   └── ReportController.php
│
├── models/
│   ├── User.php
│   ├── Client.php
│   ├── FoodItem.php
│   ├── Equipment.php
│   ├── Supply.php
│   ├── Event.php
│   ├── Order.php
│   ├── Payment.php
│   └── ActivityLog.php
│
├── views/
│   ├── auth/
│   │   └── login.php
│   ├── dashboard/
│   │   └── index.php
│   ├── food/
│   │   ├── index.php
│   │   ├── create.php
│   │   └── edit.php
│   ├── equipment/
│   ├── supplies/
│   ├── events/
│   ├── orders/
│   │   ├── index.php
│   │   ├── create.php
│   │   └── view.php
│   ├── payments/
│   ├── clients/
│   ├── users/
│   └── reports/
│       ├── orders.php
│       ├── revenue.php
│       ├── events.php
│       ├── inventory.php
│       └── activity_log.php
│
├── templates/
│   ├── header.php
│   ├── sidebar.php
│   └── footer.php
│
├── helpers/
│   ├── auth.php              # Session check helpers
│   └── functions.php        # Sanitize, format, flash messages
│
├── middleware/
│   └── auth_check.php       # Guard for protected pages
│
├── assets/
│   ├── css/
│   │   └── style.css
│   ├── js/
│   │   ├── main.js
│   │   └── orders.js        # Dynamic order line items
│   └── img/
│       └── logo.png
│
├── database/
│   └── taste_buds_db.sql    # Full DB schema + seed data
│
├── vendor/                  # Composer packages (mPDF, etc.)
├── composer.json
├── .htaccess                # URL rewriting / security headers
└── index.php                # Front controller / router
```

---

## 8. Security Considerations

| Risk | Mitigation |
|------|-----------|
| SQL Injection | Use PDO with prepared statements everywhere |
| XSS (Cross-site Scripting) | `htmlspecialchars()` on all user-supplied output |
| CSRF Attacks | CSRF tokens on all POST forms |
| Brute Force Login | Rate limiting / lockout after 5 failed attempts |
| Password Storage | `password_hash(PASSWORD_BCRYPT)` — never plain text |
| Unauthorized Access | Role check middleware on every protected route |
| Session Hijacking | `session_regenerate_id()` on login, HTTPS in production |
| Directory Traversal | Disable directory listing in `.htaccess` |
| Sensitive Config | Store `database.php` outside web root if possible |
| File Uploads | Validate MIME type and extension if uploads are added |

### `.htaccess` Baseline
```apache
Options -Indexes
RewriteEngine On
RewriteCond %{REQUEST_FILENAME} !-f
RewriteCond %{REQUEST_FILENAME} !-d
RewriteRule ^(.*)$ index.php?url=$1 [QSA,L]

# Deny access to sensitive files
<FilesMatch "(database\.php|\.env|composer\.json)">
    Order allow,deny
    Deny from all
</FilesMatch>
```

---

## 9. Testing Plan

### Unit-Level Tests
- Each model method tested with valid and edge-case inputs
- DB query results verified against known seed data

### Integration Tests
| Test Case | Expected Result |
|-----------|----------------|
| Login with valid credentials | Redirect to dashboard |
| Login with wrong password | Error message, no session |
| Staff accesses admin user page | Redirect to 403 / dashboard |
| Create order with line items | Order saved, inventory deducted |
| Record payment exceeding total | Validation error shown |
| Generate PDF report | Valid PDF downloaded |
| Add food item below reorder level | Low-stock alert visible |

### UAT (User Acceptance Testing)
- Manager tests order creation end to end
- Staff tests event assignment and status update
- Admin tests user creation and role assignment
- Test on mobile device for responsiveness

---

## 10. Deployment Plan

### Pre-Deployment Checklist
- [ ] All features tested and bugs resolved
- [ ] Database exported and backed up
- [ ] `display_errors` set to Off
- [ ] HTTPS configured (SSL certificate)
- [ ] Admin password set to strong value
- [ ] All test/debug output removed from code
- [ ] `.htaccess` configured and tested

### Post-Deployment
- [ ] Verify all pages load correctly on production URL
- [ ] Test login and all CRUD operations
- [ ] Set up database backup schedule (daily export via cron job)
- [ ] Document system URL, admin credentials (stored securely)
- [ ] Conduct user training session with screenshots/manual

---

## 11. Sample Report Types

### Report 1: Monthly Revenue Summary
Fields: Month, Total Orders, Amount Invoiced, Amount Received, Outstanding Balance

### Report 2: Event Schedule Report
Fields: Event Name, Client, Date, Venue, Guest Count, Assigned Staff, Status

### Report 3: Inventory Stock Report
Fields: Item Name, Category, Current Qty, Reorder Level, Status (OK / LOW STOCK)

### Report 4: Order Detail Report
Fields: Order ID, Client, Event, Items Ordered, Qty, Unit Price, Subtotal, Total, Payment Status

### Report 5: Activity Log Report
Fields: Date/Time, User, Action, Module, IP Address

---

## Summary Timeline

| Phase | Activity | Duration |
|-------|----------|---------|
| Phase 0 | Environment Setup | Week 1 |
| Phase 1 | Core Foundation | Week 2 |
| Phase 2 | Authentication Module | Week 2–3 |
| Phase 3 | Dashboard | Week 3 |
| Phase 4 | Resource Management | Week 4–5 |
| Phase 5 | Operations Module | Week 6–8 |
| Phase 6 | Records Management | Week 9 |
| Phase 7 | Reports Module | Week 10 |
| Phase 8 | Testing & Debugging | Week 11 |
| Phase 9 | Deployment | Week 12 |

**Total Estimated Duration: 12 Weeks**

---

*Document prepared for: Taste Buds Catering Management System Project*  
*Stack: PHP 8.x | MySQL 8.x | Bootstrap 5 | Chart.js | mPDF*
