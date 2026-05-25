<?php
/**
 * Helper Functions
 * Taste Buds Catering Management System
 * 
 * Common utility functions for sanitization, formatting, and output
 */

/**
 * Sanitize output to prevent XSS attacks
 * 
 * @param mixed $data Data to sanitize
 * @param string $type Type of sanitization (html, url, js, attr)
 * @return string Sanitized output
 */
function sanitize_output($data, $type = 'html') {
    if (is_null($data)) {
        return '';
    }
    
    switch ($type) {
        case 'html':
            return htmlspecialchars($data, ENT_QUOTES, 'UTF-8');
        case 'url':
            return urlencode($data);
        case 'js':
            return json_encode($data);
        case 'attr':
            return htmlspecialchars($data, ENT_QUOTES, 'UTF-8');
        default:
            return htmlspecialchars($data, ENT_QUOTES, 'UTF-8');
    }
}

/**
 * Sanitize input data (typically from $_POST, $_GET)
 * Removes extra whitespace and basic XSS prevention
 * 
 * @param string $data Input data to sanitize
 * @return string Sanitized input
 */
function sanitize_input($data) {
    $data = trim($data);
    $data = stripslashes($data);
    $data = htmlspecialchars($data, ENT_QUOTES, 'UTF-8');
    return $data;
}

/**
 * Validate email address
 * 
 * @param string $email Email to validate
 * @return bool True if valid, false otherwise
 */
function is_valid_email($email) {
    return filter_var($email, FILTER_VALIDATE_EMAIL) !== false;
}

/**
 * Validate phone number (basic check)
 * 
 * @param string $phone Phone number
 * @return bool True if valid format
 */
function is_valid_phone($phone) {
    return preg_match('/^[0-9\-\+\(\)\s]{7,20}$/', $phone);
}

/**
 * Format currency (Kenyan Shilling)
 * 
 * @param float $amount Amount to format
 * @return string Formatted currency string
 */
function format_currency($amount) {
    return 'KES ' . number_format((float)$amount, 2, '.', ',');
}

/**
 * Format date
 * 
 * @param string $date Date string
 * @param string $format Output format (default: 'd M Y')
 * @return string Formatted date
 */
function format_date($date, $format = 'd M Y') {
    if (empty($date) || $date === '0000-00-00') {
        return 'N/A';
    }
    return date($format, strtotime($date));
}

/**
 * Format datetime
 * 
 * @param string $datetime DateTime string
 * @param string $format Output format (default: 'd M Y H:i')
 * @return string Formatted datetime
 */
function format_datetime($datetime, $format = 'd M Y H:i') {
    if (empty($datetime)) {
        return 'N/A';
    }
    return date($format, strtotime($datetime));
}

/**
 * Generate CSRF token
 * 
 * @return string CSRF token
 */
function generate_csrf_token() {
    if (empty($_SESSION['csrf_token'])) {
        $_SESSION['csrf_token'] = bin2hex(random_bytes(32));
    }
    return $_SESSION['csrf_token'];
}

/**
 * Validate CSRF token
 * 
 * @param string $token Token to validate
 * @return bool True if token is valid
 */
function validate_csrf_token($token) {
    if (empty($_SESSION['csrf_token']) || empty($token)) {
        return false;
    }
    return hash_equals($_SESSION['csrf_token'], $token);
}

/**
 * Create CSRF token hidden input field
 * 
 * @return string HTML hidden input with CSRF token
 */
function csrf_token_field() {
    $token = generate_csrf_token();
    return '<input type="hidden" name="csrf_token" value="' . $token . '">';
}

/**
 * Redirect to URL
 * 
 * @param string $url URL to redirect to
 * @param int $code HTTP status code
 * @return void
 */
function redirect($url, $code = 302) {
    header("Location: $url", true, $code);
    exit;
}

/**
 * Set flash message in session
 * 
 * @param string $type Message type (success, error, warning, info)
 * @param string $message Message text
 * @return void
 */
function set_flash_message($type, $message) {
    $_SESSION['flash_message'] = [
        'type' => $type,
        'text' => $message
    ];
}

/**
 * Get and clear flash message
 * 
 * @return array|null Flash message array or null
 */
function get_flash_message() {
    if (!isset($_SESSION['flash_message'])) {
        return null;
    }
    
    $message = $_SESSION['flash_message'];
    unset($_SESSION['flash_message']);
    return $message;
}

/**
 * Display flash message as HTML
 * 
 * @return string HTML alert
 */
function display_flash_message() {
    $message = get_flash_message();
    
    if (!$message) {
        return '';
    }
    
    $type = $message['type'];
    $text = sanitize_output($message['text']);
    
    $alert_class = match($type) {
        'success' => 'alert-success',
        'error' => 'alert-danger',
        'warning' => 'alert-warning',
        'info' => 'alert-info',
        default => 'alert-secondary'
    };
    
    return "<div class=\"alert {$alert_class} alert-dismissible fade show\" role=\"alert\">
                {$text}
                <button type=\"button\" class=\"btn-close\" data-bs-dismiss=\"alert\"></button>
            </div>";
}

/**
 * Get user's IP address
 * 
 * @return string User's IP address
 */
function get_client_ip() {
    if (!empty($_SERVER['HTTP_CLIENT_IP'])) {
        $ip = $_SERVER['HTTP_CLIENT_IP'];
    } elseif (!empty($_SERVER['HTTP_X_FORWARDED_FOR'])) {
        $ip = explode(',', $_SERVER['HTTP_X_FORWARDED_FOR'])[0];
    } else {
        $ip = $_SERVER['REMOTE_ADDR'] ?? '0.0.0.0';
    }
    
    return filter_var($ip, FILTER_VALIDATE_IP) ? $ip : '0.0.0.0';
}

/**
 * Check if current user is logged in
 * 
 * @return bool True if logged in
 */
function is_logged_in() {
    return isset($_SESSION['user_id']) && !empty($_SESSION['user_id']);
}

/**
 * Check if current user has specific role
 * 
 * @param string $role Role to check
 * @return bool True if user has role
 */
function has_role($role) {
    return isset($_SESSION['role']) && $_SESSION['role'] === $role;
}

/**
 * Check if current user has one of multiple roles
 * 
 * @param array $roles Array of roles to check
 * @return bool True if user has any of the roles
 */
function has_any_role($roles) {
    return isset($_SESSION['role']) && in_array($_SESSION['role'], $roles);
}

/**
 * Check if current user is admin
 * 
 * @return bool True if user is admin
 */
function is_admin() {
    return has_role('admin');
}

/**
 * Check if current user is manager
 * 
 * @return bool True if user is manager
 */
function is_manager() {
    return has_role('manager');
}

/**
 * Check if current user is staff
 * 
 * @return bool True if user is staff
 */
function is_staff() {
    return has_role('staff');
}

/**
 * Get current logged-in user ID
 * 
 * @return int|null User ID or null if not logged in
 */
function get_current_user_id() {
    return $_SESSION['user_id'] ?? null;
}

/**
 * Get current logged-in user's role
 * 
 * @return string|null User role or null if not logged in
 */
function get_current_user_role() {
    return $_SESSION['role'] ?? null;
}

/**
 * Paginate array
 * 
 * @param array $data Data to paginate
 * @param int $current_page Current page number
 * @param int $per_page Items per page
 * @return array Paginated data with metadata
 */
function paginate($data, $current_page = 1, $per_page = 25) {
    $total_items = count($data);
    $total_pages = ceil($total_items / $per_page);
    $offset = ($current_page - 1) * $per_page;
    
    return [
        'data' => array_slice($data, $offset, $per_page),
        'current_page' => $current_page,
        'per_page' => $per_page,
        'total_items' => $total_items,
        'total_pages' => $total_pages,
        'has_prev' => $current_page > 1,
        'has_next' => $current_page < $total_pages
    ];
}

/**
 * Log activity to database
 * 
 * @param PDO $pdo Database connection
 * @param string $action Action performed
 * @param string $module Module name
 * @param int|null $user_id User ID (defaults to current user)
 * @return bool True if logged successfully
 */
function log_activity($pdo, $action, $module, $user_id = null) {
    try {
        $user_id = $user_id ?? get_current_user_id();
        $ip = get_client_ip();
        
        $stmt = $pdo->prepare("
            INSERT INTO activity_logs (user_id, action, module, ip_address)
            VALUES (?, ?, ?, ?)
        ");
        
        return $stmt->execute([$user_id, $action, $module, $ip]);
    } catch (PDOException $e) {
        error_log('Activity log error: ' . $e->getMessage());
        return false;
    }
}

?>
