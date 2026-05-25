<?php
/**
 * Application Constants
 * Taste Buds Catering Management System
 */

// Application Details
define('APP_NAME', 'Taste Buds Catering Management System');
define('APP_VERSION', '1.0.0');
define('APP_URL', 'http://localhost/Taste_Buds');

// User Roles
define('ROLE_ADMIN', 'admin');
define('ROLE_MANAGER', 'manager');
define('ROLE_STAFF', 'staff');

// User Status
define('STATUS_ACTIVE', 'active');
define('STATUS_INACTIVE', 'inactive');

// Event Status
define('EVENT_PENDING', 'pending');
define('EVENT_CONFIRMED', 'confirmed');
define('EVENT_COMPLETED', 'completed');
define('EVENT_CANCELLED', 'cancelled');

// Order Status
define('ORDER_PENDING', 'pending');
define('ORDER_PROCESSING', 'processing');
define('ORDER_DELIVERED', 'delivered');
define('ORDER_CANCELLED', 'cancelled');

// Payment Methods
define('PAYMENT_CASH', 'cash');
define('PAYMENT_MPESA', 'mpesa');
define('PAYMENT_BANK_TRANSFER', 'bank_transfer');
define('PAYMENT_CHEQUE', 'cheque');

// Payment Status
define('PAYMENT_PAID', 'paid');
define('PAYMENT_PARTIAL', 'partial');
define('PAYMENT_UNPAID', 'unpaid');

// Equipment Condition
define('CONDITION_GOOD', 'good');
define('CONDITION_FAIR', 'fair');
define('CONDITION_POOR', 'poor');

// Session timeout (in minutes)
define('SESSION_TIMEOUT', 30);

// Password requirements
define('MIN_PASSWORD_LENGTH', 8);

// Items per page for pagination
define('ITEMS_PER_PAGE', 25);

// Low stock threshold percentage
define('LOW_STOCK_THRESHOLD', 20);
?>
