<?php

// AUTHENTICATION HELPERS
// These functions handle sessions and
// role-based access control (RBAC).
// Include this file in any page that needs
// login protection.


// Start session if not already started
if (session_status() === PHP_SESSION_NONE) {
    session_start();
}

// ---- Check if user is logged in ----
// Returning true/false
function isLoggedIn() {
    return isset($_SESSION['user_id']);
}

// ---- Require login - redirect if not logged in ----
function requireLogin() {
    if (!isLoggedIn()) {
        header("Location: /job_portal/login.php");
        exit();
    }
}

// ---- Require a specific role ----
// Usage: requireRole('student')  or  requireRole('employer')
function requireRole($role) {
    requireLogin();
    if ($_SESSION['role'] !== $role && $_SESSION['role'] !== 'admin') {
        header("Location: /job_portal/login.php?error=unauthorized");
        exit();
    }
}

// ---- Require only a specific role (no admin bypass) ----
function requireExactRole($role) {
    requireLogin();
    if ($_SESSION['role'] !== $role) {
        header("Location: /job_portal/login.php?error=unauthorized");
        exit();
    }
}

// ---- Get current user's ID ----
function userId() {
    return $_SESSION['user_id'] ?? null;
}

// ---- Get current user's role ----
function userRole() {
    return $_SESSION['role'] ?? null;
}

// ---- Get current user's name ----
function userName() {
    return $_SESSION['full_name'] ?? 'User';
}

// ---- Redirect to role dashboard ----
function redirectToDashboard() {
    $role = userRole();
    if ($role === 'student')   header("Location: /job_portal/student/dashboard.php");
    if ($role === 'employer')  header("Location: /job_portal/employer/dashboard.php");
    if ($role === 'admin')     header("Location: /job_portal/admin/dashboard.php");
    exit();
}
?>
