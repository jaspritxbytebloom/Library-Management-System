<?php
require_once __DIR__ . '/../includes/header.php';

$db = getDB();

$overdue = $db->query("
    SELECT t.*, b.title, m.full_name, m.email, m.phone
    FROM transactions t
    JOIN books b   ON b.id = t.book_id
    JOIN members m ON m.id = t.member_id
    WHERE t.status = 'issued' AND t.due_date < CURDATE()
    ORDER BY t.due_date ASC
")->fetchAll();
?>

<h2 class="mb-4">Overdue Books Report</h2>

<div class="panel">
  <div class="table-responsive">
    <table class="table table-hover align-middle mb-0">
      <thead>
        <tr><th>Book</th><th>Member</th><th>Contact</th><th>Due Date</th><th>Days Late</th><th>Estimated Fine</th></tr>
      </thead>
      <tbody>
        <?php if (!$overdue): ?>
          <tr><td colspan="6" class="text-center text-muted py-4">
            <i class="bi bi-emoji-smile"></i> No overdue books right now.
          </td></tr>
        <?php endif; ?>
        <?php foreach ($overdue as $o):
          $daysLate = (new DateTime($o['due_date']))->diff(new DateTime('today'))->days;
          $fine = calculateFine($o['due_date']);
        ?>
          <tr>
            <td class="fw-semibold"><?= clean($o['title']) ?></td>
            <td><?= clean($o['full_name']) ?></td>
            <td><?= clean($o['email']) ?><?= $o['phone'] ? ' · ' . clean($o['phone']) : '' ?></td>
            <td><?= formatDate($o['due_date']) ?></td>
            <td><span class="ticket ticket-overdue"><?= $daysLate ?> day<?= $daysLate === 1 ? '' : 's' ?></span></td>
            <td><?= formatMoney($fine) ?></td>
          </tr>
        <?php endforeach; ?>
      </tbody>
    </table>
  </div>
</div>

<?php require_once __DIR__ . '/../includes/footer.php'; ?>
