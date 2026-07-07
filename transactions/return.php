<?php
require_once __DIR__ . '/../includes/functions.php';
requireLogin();

if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    redirect('transactions/history.php');
}

$db = getDB();
$id = (int) ($_POST['id'] ?? 0);

$stmt = $db->prepare("SELECT * FROM transactions WHERE id = ? AND status = 'issued'");
$stmt->execute([$id]);
$txn = $stmt->fetch();

if (!$txn) {
    setFlash('error', 'Transaction not found or already returned.');
    redirect('transactions/history.php');
}

$returnDate = date('Y-m-d');
$fine = calculateFine($txn['due_date'], $returnDate);

$db->beginTransaction();
try {
    $upd = $db->prepare('UPDATE transactions SET status = "returned", return_date = ?, fine_amount = ? WHERE id = ?');
    $upd->execute([$returnDate, $fine, $id]);

    $bookUpd = $db->prepare('UPDATE books SET available_copies = available_copies + 1 WHERE id = ?');
    $bookUpd->execute([$txn['book_id']]);

    $db->commit();

    $msg = 'Book marked as returned.';
    if ($fine > 0) {
        $msg .= ' A late fine of ' . formatMoney($fine) . ' applies.';
    }
    setFlash($fine > 0 ? 'warning' : 'success', $msg);
} catch (Throwable $e) {
    $db->rollBack();
    setFlash('error', 'Could not process the return. Please try again.');
}

redirect('transactions/history.php');
