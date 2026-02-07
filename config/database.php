<?php
/**
 * Database Configuration for Score Management System
 */

define('DB_HOST', 'localhost');
define('DB_NAME', 'score_management');
define('DB_USER', 'root');
define('DB_PASS', '123456');

try {
    $pdo = new PDO(
        "mysql:host=" . DB_HOST . ";dbname=" . DB_NAME . ";charset=utf8mb4",
        DB_USER,
        DB_PASS,
        [
            PDO::ATTR_ERRMODE => PDO::ERRMODE_EXCEPTION,
            PDO::ATTR_DEFAULT_FETCH_MODE => PDO::FETCH_ASSOC,
            PDO::ATTR_EMULATE_PREPARES => false
        ]
    );
} catch (PDOException $e) {
    die("Database connection failed: " . $e->getMessage());
}

session_start();

function isLoggedIn() {
    return isset($_SESSION['user_id']);
}

function getUserRole() {
    return $_SESSION['role_name'] ?? null;
}

function isAdmin() {
    return getUserRole() === 'Admin';
}

function isTeacher() {
    return getUserRole() === 'Teacher';
}

function isStudent() {
    return getUserRole() === 'Student';
}

function isParent() {
    return getUserRole() === 'Parent';
}

function redirect($url) {
    header("Location: $url");
    exit;
}

function sanitize($data) {
    return htmlspecialchars(strip_tags(trim($data)));
}

function formatDate($date) {
    return date('d/m/Y', strtotime($date));
}

if (!function_exists('getGrade')) {
    function getGrade($score) {
        $s = floatval($score);
        if ($s >= 90) return 'A';
        if ($s >= 80) return 'B';
        if ($s >= 70) return 'C';
        if ($s >= 60) return 'D';
        return 'F';
    }
}

if (!function_exists('getGradeClass')) {
    function getGradeClass($score) {
        $s = floatval($score);
        if ($s >= 80) return 'status-active';
        if ($s >= 60) return 'status-pending';
        return 'status-inactive';
    }
}
