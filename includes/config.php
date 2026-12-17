<?php
declare(strict_types=1);

if (session_status() === PHP_SESSION_NONE) {
    session_start();
}

// Brand & Business Configuration
define('SITE_NAME', 'Tranquil Bay Seafoods');
define('SITE_TAGLINE', 'A Family Legacy Since 1950');
define('SITE_FOUNDED', '1950');
define('SITE_FOUNDER', 'Betty Peiris');
define('CONTACT_PERSON', 'Sadeesh Wimukthi Peiris');
define('CONTACT_EMAIL', 'info@tranquilbayseafoods.com');
define('CONTACT_PHONE_LOCAL', '0763130014');
define('CONTACT_PHONE_INTL', '+94 76 313 0014');
define('WHATSAPP_NUMBER', '94763130014'); // +94763130014 without + for wa.me
define('OFFICE_ADDRESS', '381/0/2, Peragus Junction Road, Wennappuwa');
define('OFFICE_POSTCODE', '61170');
define('OFFICE_COUNTRY', 'Sri Lanka');
define('LOGO_PATH', 'assets/images/logo.jpg');
define('LOGO_SM_PATH', 'assets/images/logo-sm.jpg');

// MySQL / phpMyAdmin Database Configuration (XAMPP Defaults)
define('DB_HOST', '127.0.0.1');
define('DB_PORT', '3306');
define('DB_NAME', 'tranquil_bay_seafoods');
define('DB_USER', 'root');
define('DB_PASS', '');
define('DB_CHARSET', 'utf8mb4');

// Admin Dashboard Credentials (change password before production)
define('ADMIN_USERNAME', 'admin');
define('ADMIN_PASSWORD', 'Tranquil@1950');

/**
 * Generate or retrieve CSRF token for forms.
 */
function csrf_token(): string
{
    if (empty($_SESSION['csrf_token'])) {
        $_SESSION['csrf_token'] = bin2hex(random_bytes(32));
    }
    return $_SESSION['csrf_token'];
}

/**
 * Verify submitted CSRF token.
 */
function verify_csrf(?string $token): bool
{
    if (empty($_SESSION['csrf_token']) || empty($token)) {
        return false;
    }
    return hash_equals($_SESSION['csrf_token'], $token);
}

/**
 * Escape HTML safely.
 */
function e(?string $value): string
{
    return htmlspecialchars((string) $value, ENT_QUOTES | ENT_SUBSTITUTE, 'UTF-8');
}
