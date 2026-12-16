<?php

function formatDate(?string $dateString, bool $withTime = false): string
{
    if (empty($dateString)) {
        return '—';
    }
    $timestamp = strtotime($dateString);
    return $withTime ? date('d.m.Y H:i', $timestamp) : date('d.m.Y', $timestamp);
}