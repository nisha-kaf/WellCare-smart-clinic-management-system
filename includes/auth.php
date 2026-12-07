<?php
/**
 * includes/auth.php
 * Session & authentication helpers
 */

if (session_status() === PHP_SESSION_NONE) {
    session_start();
}

/**
 * Is a user logged in?
 */
function is_logged_in(): bool {
    return isset($_SESSION['user_id']);
}

/**
 * Current logged-in user info (array) or null
 */
function current_user(): ?array {
    if (!is_logged_in()) return null;
    return [
        'id'        => $_SESSION['user_id'],
        'name'      => $_SESSION['user_name']  ?? '',
        'email'     => $_SESSION['user_email'] ?? '',
        'role'      => $_SESSION['user_role']  ?? '',
    ];
}

/**
 * Require login — otherwise redirect to login page
 */
function require_login(): void {
    if (!is_logged_in()) {
        header('Location: /wellcare/login.php');
        exit;
    }
}

/**
 * Require a specific role — otherwise redirect to their own dashboard
 */
function require_role(string $role): void {
    require_login();
    if (($_SESSION['user_role'] ?? '') !== $role) {
        redirect_to_dashboard($_SESSION['user_role'] ?? 'patient');
    }
}

/**
 * Redirect user to their role's dashboard
 */
function redirect_to_dashboard(string $role): void {
    switch ($role) {
        case 'admin':
            header('Location: /wellcare/admin/dashboard.php');
            exit;
        case 'doctor':
            header('Location: /wellcare/doctor/dashboard.php');
            exit;
        case 'patient':
        default:
            header('Location: /wellcare/patient/dashboard.php');
            exit;
    }
}

/**
 * Log in a user (set session)
 */
function login_user(array $user): void {
    // Regenerate session id to prevent session fixation
    session_regenerate_id(true);

    $_SESSION['user_id']    = (int) $user['id'];
    $_SESSION['user_name']  = $user['full_name'];
    $_SESSION['user_email'] = $user['email'];
    $_SESSION['user_role']  = $user['role'];
}

/**
 * Log out current user
 */
function logout_user(): void {
    $_SESSION = [];
    if (ini_get('session.use_cookies')) {
        $params = session_get_cookie_params();
        setcookie(
            session_name(), '', time() - 42000,
            $params['path'], $params['domain'],
            $params['secure'], $params['httponly']
        );
    }
    session_destroy();
}