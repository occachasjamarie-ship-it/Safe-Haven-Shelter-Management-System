<?php
declare(strict_types=1);

function e(mixed $value): string
{
    return htmlspecialchars((string) $value, ENT_QUOTES, 'UTF-8');
}

function redirect(string $url): never
{
    header('Location: ' . $url);
    exit;
}

function make_id(string $prefix): string
{
    return $prefix . '-' . strtoupper(bin2hex(random_bytes(3)));
}
