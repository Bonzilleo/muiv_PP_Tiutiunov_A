<?php

define('BASE_URL', '/github_pp');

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
    $base = defined('BASE_URL') ? rtrim(BASE_URL, '/') : '';
    header('Location: ' . $base . '/' . ltrim($path, '/'));
    exit;
}