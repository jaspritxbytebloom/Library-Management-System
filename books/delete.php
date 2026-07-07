<?php
require_once __DIR__ . '/../includes/functions.php';
requireLogin();

$db = getDB();
$id = (int) ($_GET['id'] ?? 0);

$stmt = $db->prepare('SELECT * FROM books WHERE id = ?');
$stmt->execute([$id]);
$book = $stmt->fetch();

if (!$book) {
    setFlash('error', 'Book not found.');
    redirect('books/list.php');
}

$active = $db->prepare("SELECT COUNT(*) FROM transactions WHERE book_id = ? AND status = 'issued'");
$active->execute([$id]);

if ((int)$active->fetchColumn() > 0) {
    setFlash('error', 'Cannot delete "' . $book['title'] . '" — it has copies currently on loan.');
    redirect('books/list.php');
}

$del = $db->prepare('DELETE FROM books WHERE id = ?');
$del->execute([$id]);

setFlash('success', 'Book "' . $book['title'] . '" deleted.');
redirect('books/list.php');
