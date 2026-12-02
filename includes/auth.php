<?php
if (session_status() === PHP_SESSION_NONE) {
    session_start();
}

const ADMIN_USER = 'admin';
const ADMIN_PASS = 'admin123';

function verifikasiLoginAdmin(string $username, string $password): bool
{
    if (hash_equals(ADMIN_USER, trim($username)) && hash_equals(ADMIN_PASS, $password)) {
        session_regenerate_id(true);
        $_SESSION['is_admin'] = true;
        return true;
    }
    return false;
}

function isAdminLoggedIn(): bool
{
    return !empty($_SESSION['is_admin']);
}

function wajibLoginAdmin(string $redirectTo = '../login.php'): void
{
    if (!isAdminLoggedIn()) {
        header("Location: {$redirectTo}");
        exit;
    }
}

function logoutAdmin(): void
{
    $_SESSION = [];
    session_destroy();
}