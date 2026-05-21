<?php

if (!function_exists('format_money')) {
    function format_money($amount, string $currency = 'USD'): string
    {
        return number_format((float)$amount, 2) . ' ' . $currency;
    }
}

if (!function_exists('initials')) {
    function initials(?string $name): string
    {
        if (!$name) return '?';
        $parts = preg_split('/\s+/', trim($name));
        $a = strtoupper(substr($parts[0] ?? '', 0, 1));
        $b = strtoupper(substr($parts[1] ?? '', 0, 1));
        return $a . $b;
    }
}
