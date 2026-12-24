<?php

// Функция перенаправляет пользователя на страницу входа, если он не авторизован
function requireLogin(): void
{
    if (!isCurrentUserLoggedIn()) {
        redirect('login.php');
    }
}

function formatDate(?string $dateString, bool $withTime = false): string
{
    if (empty($dateString)) {
        return '—';
    }
    $timestamp = strtotime($dateString);
    return $withTime ? date('d.m.Y H:i', $timestamp) : date('d.m.Y', $timestamp);
}

function isCurrentUserLoggedIn(): bool
{
    return isset($_SESSION['user']['user_id']);
}

function getCurrentUserRole(): string
{
    return $_SESSION['user']['role_code'] ?? 'guest';
}

function redirect(string $path): void
{
    $base = '';
    header('Location: ' . $base . '/' . ltrim($path, '/'));
    exit;
}

function requireRole(array $allowedRoles): void
{
    requireLogin();

    $currentRole = getCurrentUserRole();
    if (!in_array($currentRole, $allowedRoles, true)) {
        if (in_array($currentRole, ['admin', 'manager'], true)) {
            redirect('admin_dashboard/index.php');
        }
        redirect('user_dashboard/dashboard.php');
    }
}