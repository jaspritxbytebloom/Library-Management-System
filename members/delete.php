<?php
require_once __DIR__ . '/../includes/functions.php';
requireLogin();

$db = getDB();
$id = (int) ($_GET['id'] ?? 0);

$stmt = $db->prepare('SELECT * FROM members WHERE id = ?');
$stmt->execute([$id]);
$member = $stmt->fetch();

if (!$member) {
    setFlash('error', 'Member not found.');
    redirect('members/list.php');
}

$active = $db->prepare("SELECT COUNT(*) FROM transactions WHERE member_id = ? AND status = 'issued'");
$active->execute([$id]);

if ((int)$active->fetchColumn() > 0) {
    setFlash('error', 'Cannot delete "' . $member['full_name'] . '" — they still have books on loan.');
    redirect('members/list.php');
}

$del = $db->prepare('DELETE FROM members WHERE id = ?');
$del->execute([$id]);

setFlash('success', 'Member "' . $member['full_name'] . '" deleted.');
redirect('members/list.php');
