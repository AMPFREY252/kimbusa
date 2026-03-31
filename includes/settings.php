<?php
/**
 * Global Settings Integration for KIMBUSA Website
 * This file provides settings functions used across all pages
 */

// Database configuration
define('DB_HOST', 'localhost');
define('DB_NAME', 'kimbusa');
define('DB_USER', 'root');
define('DB_PASS', '');
define('DB_CHARSET', 'utf8mb4');

// Connect to database
try {
    $dsn = "mysql:host=" . DB_HOST . ";dbname=" . DB_NAME . ";charset=" . DB_CHARSET;
    $options = [
        PDO::ATTR_ERRMODE => PDO::ERRMODE_EXCEPTION,
        PDO::ATTR_DEFAULT_FETCH_MODE => PDO::FETCH_ASSOC,
        PDO::ATTR_EMULATE_PREPARES => false,
    ];
    $pdo = new PDO($dsn, DB_USER, DB_PASS, $options);
} catch (PDOException $e) {
    die("Database connection failed: " . $e->getMessage());
}

// Settings functions
function getSiteSetting($key, $default = '') {
    global $pdo;
    
    try {
        $stmt = $pdo->prepare("SELECT setting_value FROM settings WHERE setting_key = ?");
        $stmt->execute([$key]);
        $result = $stmt->fetch();
        
        return $result ? $result['setting_value'] : $default;
    } catch (Exception $e) {
        return $default;
    }
}

function getAllSiteSettings() {
    global $pdo;
    
    try {
        $stmt = $pdo->query("SELECT setting_key, setting_value FROM settings");
        $settings = [];
        
        while ($row = $stmt->fetch()) {
            $settings[$row['setting_key']] = $row['setting_value'];
        }
        
        return $settings;
    } catch (Exception $e) {
        return [];
    }
}

// Initialize settings
$settings = getAllSiteSettings();

// Define constants from settings for easy access
define('SITE_NAME', $settings['site_name'] ?? 'KIMBUSA');
define('SITE_DESCRIPTION', $settings['site_description'] ?? 'Kigezi Mbarara University Students Association');
define('ADMIN_EMAIL', $settings['admin_email'] ?? 'kigezimuststudents@gmail.com');
define('CONTACT_PHONE', $settings['contact_phone'] ?? '+256 123 456 789');
define('MEMBERSHIP_FEE', $settings['membership_fee'] ?? '50000');
define('RENEWAL_FEE', $settings['renewal_fee'] ?? '30000');
define('DEFAULT_MEMBER_STATUS', $settings['default_member_status'] ?? 'pending');
define('AUTO_APPROVE_MEMBERS', $settings['auto_approve_members'] ?? 0);

// Helper functions for common settings usage
function getSiteName() {
    return SITE_NAME;
}

function getSiteDescription() {
    return SITE_DESCRIPTION;
}

function getAdminEmail() {
    return ADMIN_EMAIL;
}

function getContactPhone() {
    return CONTACT_PHONE;
}

function getMembershipFee() {
    return MEMBERSHIP_FEE;
}

function getRenewalFee() {
    return RENEWAL_FEE;
}

function shouldAutoApprove() {
    return AUTO_APPROVE_MEMBERS;
}

function getDefaultMemberStatus() {
    return DEFAULT_MEMBER_STATUS;
}

// Format currency
function formatCurrency($amount) {
    return 'UGX ' . number_format($amount, 0);
}

// Get contact information as array
function getContactInfo() {
    return [
        'email' => ADMIN_EMAIL,
        'phone' => CONTACT_PHONE,
        'name' => SITE_NAME
    ];
}

// SEO and meta tags helper
function getSiteMetaTags() {
    return [
        'site_name' => SITE_NAME,
        'description' => SITE_DESCRIPTION,
        'contact_email' => ADMIN_EMAIL
    ];
}

// Initialize session for settings
if (session_status() === PHP_SESSION_NONE) {
    session_start();
}

// Store settings in session for easy access
$_SESSION['site_settings'] = $settings;
?>
