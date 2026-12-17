<?php
declare(strict_types=1);
session_start();
require_once __DIR__ . '/../config/database.php';
require_once __DIR__ . '/../classes/User.php';
require_once __DIR__ . '/../classes/Patient.php';
require_once __DIR__ . '/../classes/Admin.php';
require_once __DIR__ . '/../classes/QueueCategory.php';
require_once __DIR__ . '/../classes/Queue.php';

try {
    $db = (new Database())->connect();
} catch (PDOException $e) {
    http_response_code(500);
    die('Database belum terhubung. Pastikan MySQL aktif dan database siklinik_db sudah diimpor. Detail: ' . htmlspecialchars($e->getMessage()));
}

function e($value): string { return htmlspecialchars((string)$value, ENT_QUOTES, 'UTF-8'); }
function loggedIn(): bool { return isset($_SESSION['user_id'], $_SESSION['role']); }
function requireRole(string $role): void {
    if (!loggedIn() || $_SESSION['role'] !== $role) {
        header('Location: login.php'); exit;
    }
}
function currentUserObject(): User {
    if (($_SESSION['role'] ?? '') === 'admin') {
        return new Admin((int)$_SESSION['user_id'], (string)$_SESSION['name'], (string)$_SESSION['username']);
    }
    return new Patient((int)$_SESSION['user_id'], (string)$_SESSION['name'], (string)$_SESSION['username']);
}
