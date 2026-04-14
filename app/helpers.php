<?php

declare(strict_types=1);

function h(?string $s): string
{
    return htmlspecialchars((string) $s, ENT_QUOTES | ENT_SUBSTITUTE, 'UTF-8');
}

function base_url(string $path = ''): string
{
    $base = rtrim((string) ($GLOBALS['APP_CONFIG']['computed_base_url'] ?? ''), '/');
    $path = ltrim($path, '/');
    return $path === '' ? ($base ?: '/') : $base . '/' . $path;
}

function redirect(string $to): void
{
    header('Location: ' . $to);
    exit;
}

function csrf_token(): string
{
    if (empty($_SESSION['csrf_token'])) {
        $_SESSION['csrf_token'] = bin2hex(random_bytes(32));
    }
    return $_SESSION['csrf_token'];
}

function csrf_field(): string
{
    return '<input type="hidden" name="_csrf" value="' . h(csrf_token()) . '">';
}

function verify_csrf(): bool
{
    $t = $_POST['_csrf'] ?? '';
    return is_string($t) && isset($_SESSION['csrf_token']) && hash_equals($_SESSION['csrf_token'], $t);
}

function money_ve(?float $n): string
{
    if ($n === null) {
        return '';
    }
    return 'USD ' . number_format($n, 2, ',', '.');
}

function disponibilidad_label(string $k): string
{
    return match ($k) {
        'disponible' => 'Disponible',
        'reservado' => 'Reservado',
        'vendido' => 'Vendido',
        'en_negociacion' => 'En negociación',
        'proximamente' => 'Próximamente',
        default => $k,
    };
}

function condicion_label(string $k): string
{
    return match ($k) {
        'nuevo' => 'Nuevo',
        'semi_nuevo' => 'Semi nuevo',
        'usado' => 'Usado',
        'reacondicionado' => 'Reacondicionado',
        default => $k,
    };
}

function slugify(string $text): string
{
    $text = iconv('UTF-8', 'ASCII//TRANSLIT//IGNORE', $text) ?: $text;
    $text = preg_replace('~[^\pL\pN]+~u', '-', $text) ?? '';
    $text = trim((string) $text, '-');
    $text = strtolower($text);
    return $text !== '' ? $text : 'item';
}

function media_url(?string $path): string
{
    $path = trim((string) $path);
    if ($path === '') {
        return base_url('assets/img/placeholder-equipment.svg');
    }
    if (str_starts_with($path, 'http://') || str_starts_with($path, 'https://')) {
        return $path;
    }
    return base_url(ltrim(str_replace('\\', '/', $path), '/'));
}

function flash(string $key, ?string $message = null): ?string
{
    if ($message !== null) {
        $_SESSION['flash'][$key] = $message;
        return null;
    }
    $m = $_SESSION['flash'][$key] ?? null;
    unset($_SESSION['flash'][$key]);
    return is_string($m) ? $m : null;
}
