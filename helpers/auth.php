<?php
/**
 * Authentication Helper Functions
 * Taste Buds Catering Management System
 */

/**
 * Require user to be logged in
 * Redirects to login page if not authenticated
 * 
 * @return void
 */
function require_login() {
    if (!is_logged_in()) {
        redirect(APP_URL . '/index.php?action=login');
    }
}

/**
 * Require specific role
 * Redirects to dashboard/403 if user doesn't have role
 * 
 * @param string $role Required role
 * @return void
 */
function require_role($role) {
    require_login();
    
    if (!has_role($role)) {
        http_response_code(403);
        die('Access Denied: You do not have permission to access this page.');
    }
}

/**
 * Require one of multiple roles
 * 
 * @param array $roles Array of roles to check
 * @return void
 */
function require_any_role($roles) {
    require_login();
    
    if (!has_any_role($roles)) {
        http_response_code(403);
        die('Access Denied: You do not have permission to access this page.');
    }
}

/**
 * Hash password using bcrypt
 * 
 * @param string $password Plain text password
 * @return string Hashed password
 */
function hash_password($password) {
    return password_hash($password, PASSWORD_BCRYPT, [
        'cost' => 12,
        'cost' => 12
    ]);
}

/**
 * Verify password against hash
 * 
 * @param string $password Plain text password
 * @param string $hash Hashed password
 * @return bool True if password matches hash
 */
function verify_password($password, $hash) {
    return password_verify($password, $hash);
}

/**
 * Start secure session
 * 
 * @return void
 */
function start_secure_session() {
    if (session_status() === PHP_SESSION_NONE) {
        // Session security settings
        ini_set('session.use_only_cookies', 1);
        ini_set('session.use_strict_mode', 1);
        
        // Session timeout
        ini_set('session.gc_maxlifetime', SESSION_TIMEOUT * 60);
        
        // Session cookie settings
        session_set_cookie_params([
            'lifetime' => SESSION_TIMEOUT * 60,
            'path' => '/',
            'domain' => '',
            'secure' => false, // Set to true in production with HTTPS
            'httponly' => true,
            'samesite' => 'Lax'
        ]);
        
        session_start();
        
        // Regenerate session ID on first request
        if (!isset($_SESSION['session_started'])) {
            session_regenerate_id(true);
            $_SESSION['session_started'] = true;
        }
        
        // Check session timeout
        check_session_timeout();
    }
}

/**
 * Check and enforce session timeout
 * 
 * @return void
 */
function check_session_timeout() {
    if (!isset($_SESSION['user_id'])) {
        return;
    }
    
    $timeout = SESSION_TIMEOUT * 60; // Convert to seconds
    $last_activity = $_SESSION['last_activity'] ?? time();
    
    if (time() - $last_activity > $timeout) {
        session_destroy();
        redirect(APP_URL . '/index.php?action=login&expired=1');
    }
    
    $_SESSION['last_activity'] = time();
}

/**
 * Log in user
 * Sets session variables and regenerates session ID
 * 
 * @param array $user User data array
 * @return void
 */
function login_user($user) {
    // Regenerate session ID for security
    session_regenerate_id(true);
    
    // Set session variables
    $_SESSION['user_id'] = $user['user_id'];
    $_SESSION['full_name'] = $user['full_name'];
    $_SESSION['username'] = $user['username'];
    $_SESSION['email'] = $user['email'];
    $_SESSION['role'] = $user['role'];
    $_SESSION['phone'] = $user['phone'];
    $_SESSION['logged_in'] = true;
    $_SESSION['login_time'] = time();
    $_SESSION['last_activity'] = time();
}

/**
 * Log out current user
 * Destroys session and clears all session data
 * 
 * @return void
 */
function logout_user() {
    // Clear all session variables
    $_SESSION = [];
    
    // Delete session cookie
    if (isset($_COOKIE[session_name()])) {
        setcookie(session_name(), '', time() - 3600, '/');
    }
    
    // Destroy session
    session_destroy();
}

/**
 * Check if login attempt has exceeded limit
 * Prevents brute force attacks
 * 
 * @param string $username Username attempted
 * @param int $max_attempts Maximum login attempts allowed
 * @return bool True if limit exceeded
 */
function is_login_attempt_limited($username, $max_attempts = 5) {
    $lockout_duration = 15 * 60; // 15 minutes in seconds
    
    if (!isset($_SESSION['login_attempts'])) {
        $_SESSION['login_attempts'] = [];
    }
    
    if (!isset($_SESSION['login_attempts'][$username])) {
        $_SESSION['login_attempts'][$username] = [
            'count' => 0,
            'first_attempt' => time()
        ];
        return false;
    }
    
    $attempt_data = $_SESSION['login_attempts'][$username];
    $time_since_first = time() - $attempt_data['first_attempt'];
    
    // Reset if lockout duration has passed
    if ($time_since_first > $lockout_duration) {
        $_SESSION['login_attempts'][$username] = [
            'count' => 0,
            'first_attempt' => time()
        ];
        return false;
    }
    
    return $attempt_data['count'] >= $max_attempts;
}

/**
 * Record login attempt
 * 
 * @param string $username Username attempted
 * @return void
 */
function record_login_attempt($username) {
    if (!isset($_SESSION['login_attempts'])) {
        $_SESSION['login_attempts'] = [];
    }
    
    if (!isset($_SESSION['login_attempts'][$username])) {
        $_SESSION['login_attempts'][$username] = [
            'count' => 1,
            'first_attempt' => time()
        ];
    } else {
        $_SESSION['login_attempts'][$username]['count']++;
    }
}

/**
 * Clear login attempts for user
 * 
 * @param string $username Username
 * @return void
 */
function clear_login_attempts($username) {
    if (isset($_SESSION['login_attempts'][$username])) {
        unset($_SESSION['login_attempts'][$username]);
    }
}

?>
