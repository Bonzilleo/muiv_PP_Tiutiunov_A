<?php

function loginUserSession(array $userRow): void
{
    if (session_status() === PHP_SESSION_NONE) {
        session_start();
    }
    
    session_regenerate_id(true);
    $_SESSION['user'] = [
        'user_id'             => (int)$userRow['user_id'],
        'role_id'             => (int)$userRow['role_id'],
        'role_code'           => $userRow['role_code'],
        'role_name'           => $userRow['role_name'],
        'email'               => $userRow['email'],
        'full_name'           => $userRow['full_name'],
        'student_card_number' => $userRow['student_card_number'] ?? '',
        'faculty'             => $userRow['faculty'] ?? '',
        'study_group'         => $userRow['study_group'] ?? '',
        'avatar_path'         => $userRow['avatar_path'] ?? '',
    ];
}