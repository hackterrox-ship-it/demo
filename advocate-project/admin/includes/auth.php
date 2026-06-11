<?php
/**
 * Admin Authentication System
 * Secure login with brute force protection
 */

session_start();
require_once __DIR__ . '/../../includes/config.php';

function isLoggedIn() {
    return isset($_SESSION['admin_id']) && isset($_SESSION['admin_logged_in']) && $_SESSION['admin_logged_in'] === true;
}

function requireLogin() {
    if (!isLoggedIn()) {
        header('Location: login.php');
        exit;
    }
}

function adminLogin($username, $password) {
    $db = getDB();
    
    $stmt = $db->prepare("SELECT * FROM admins WHERE username = ? AND is_active = 1");
    $stmt->execute([$username]);
    $admin = $stmt->fetch();
    
    if (!$admin) {
        return ['success' => false, 'message' => 'Invalid username or password.'];
    }
    
    // Check if account is locked
    if ($admin['lock_until'] && strtotime($admin['lock_until']) > time()) {
        $remaining = ceil((strtotime($admin['lock_until']) - time()) / 60);
        return ['success' => false, 'message' => "Too many failed attempts. Please try again after {$remaining} minutes."];
    }
    
    // Verify password
    if (!password_verify($password, $admin['password'])) {
        // Increment failed attempts
        $attempts = $admin['failed_attempts'] + 1;
        $lockUntil = null;
        
        if ($attempts >= MAX_LOGIN_ATTEMPTS) {
            $lockUntil = date('Y-m-d H:i:s', time() + LOCKOUT_DURATION);
            $attempts = 0;
        }
        
        $stmt = $db->prepare("UPDATE admins SET failed_attempts = ?, last_failed_attempt = NOW(), lock_until = ? WHERE id = ?");
        $stmt->execute([$attempts, $lockUntil, $admin['id']]);
        
        if ($lockUntil) {
            return ['success' => false, 'message' => 'Too many failed attempts. Please try again after 1 hour.'];
        }
        
        $remaining = MAX_LOGIN_ATTEMPTS - $attempts;
        return ['success' => false, 'message' => "Invalid password. {$remaining} attempts remaining."];
    }
    
    // Successful login - reset failed attempts
    $stmt = $db->prepare("UPDATE admins SET failed_attempts = 0, lock_until = NULL, last_login = NOW() WHERE id = ?");
    $stmt->execute([$admin['id']]);
    
    // Set session
    $_SESSION['admin_id'] = $admin['id'];
    $_SESSION['admin_username'] = $admin['username'];
    $_SESSION['admin_name'] = $admin['full_name'];
    $_SESSION['admin_role'] = $admin['role'];
    $_SESSION['admin_logged_in'] = true;
    $_SESSION['login_time'] = time();
    
    // Regenerate session ID
    session_regenerate_id(true);
    
    // Audit log
    logAdminAction($admin['id'], 'login', 'admin', $admin['id']);
    
    return ['success' => true];
}

function adminLogout() {
    if (isset($_SESSION['admin_id'])) {
        logAdminAction($_SESSION['admin_id'], 'logout', 'admin', $_SESSION['admin_id']);
    }
    session_unset();
    session_destroy();
    header('Location: login.php');
    exit;
}

function logAdminAction($adminId, $action, $entityType = null, $entityId = null, $oldValue = null, $newValue = null) {
    try {
        $db = getDB();
        $stmt = $db->prepare("INSERT INTO audit_logs (admin_id, action, entity_type, entity_id, old_value, new_value, ip_address) VALUES (?, ?, ?, ?, ?, ?, ?)");
        $stmt->execute([$adminId, $action, $entityType, $entityId, $oldValue, $newValue, $_SERVER['REMOTE_ADDR'] ?? '']);
    } catch (Exception $e) {
        error_log("Audit log error: " . $e->getMessage());
    }
}

function getAdminCSRF() {
    if (empty($_SESSION['admin_csrf'])) {
        $_SESSION['admin_csrf'] = bin2hex(random_bytes(32));
    }
    return $_SESSION['admin_csrf'];
}

function validateAdminCSRF($token) {
    return isset($_SESSION['admin_csrf']) && hash_equals($_SESSION['admin_csrf'], $token);
}
