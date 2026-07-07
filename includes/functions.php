<?php
require_once __DIR__ . '/../config/database.php';

/** Redirect helper */
function redirect(string $path): void
{
    header('Location: ' . APP_URL . '/' . ltrim($path, '/'));
    exit;
}

/** Block access unless an admin is logged in */
function requireLogin(): void
{
    if (empty($_SESSION['user_id'])) {
        redirect('login.php');
    }
}

/** Basic output-safe sanitisation for user-supplied strings */
function clean(?string $value): string
{
    return htmlspecialchars(trim($value ?? ''), ENT_QUOTES, 'UTF-8');
}

/** Store a one-time flash message in the session */
function setFlash(string $type, string $message): void
{
    $_SESSION['flash'] = ['type' => $type, 'message' => $message];
}

/** Retrieve (and clear) the current flash message, if any */
function getFlash(): ?array
{
    if (!empty($_SESSION['flash'])) {
        $flash = $_SESSION['flash'];
        unset($_SESSION['flash']);
        return $flash;
    }
    return null;
}

/** Format a number as currency, e.g. R 125.00 */
function formatMoney(float $amount): string
{
    return CURRENCY_SYMBOL . ' ' . number_format($amount, 2);
}

/** Format a DATE/DATETIME string for display, e.g. 05 Jul 2026 */
function formatDate(?string $date): string
{
    if (empty($date)) return '-';
    return date('d M Y', strtotime($date));
}

/**
 * Calculate the fine owed for a loan given its due date and the date
 * it is/was returned (defaults to today if not yet returned).
 */
function calculateFine(string $dueDate, ?string $returnDate = null): float
{
    $due = new DateTime($dueDate);
    $returned = $returnDate ? new DateTime($returnDate) : new DateTime('today');

    if ($returned <= $due) {
        return 0.00;
    }

    $daysLate = $due->diff($returned)->days;
    return round($daysLate * FINE_PER_DAY, 2);
}

/** Is a given issued loan currently overdue (and not yet returned)? */
function isOverdue(string $dueDate, string $status): bool
{
    return $status === 'issued' && strtotime($dueDate) < strtotime('today');
}
