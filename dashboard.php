<?php
require_once __DIR__ . '/includes/header.php';

$db = getDB();

$totalBooks    = (int) $db->query('SELECT COALESCE(SUM(total_copies),0) FROM books')->fetchColumn();
$totalMembers  = (int) $db->query("SELECT COUNT(*) FROM members WHERE status = 'active'")->fetchColumn();
$issuedCount   = (int) $db->query("SELECT COUNT(*) FROM transactions WHERE status = 'issued'")->fetchColumn();
$overdueCount  = (int) $db->query("SELECT COUNT(*) FROM transactions WHERE status = 'issued' AND due_date < CURDATE()")->fetchColumn();

$recent = $db->query("
    SELECT t.id, b.title, m.full_name, t.issue_date, t.due_date, t.status
    FROM transactions t
    JOIN books b   ON b.id = t.book_id
    JOIN members m ON m.id = t.member_id
    ORDER BY t.id DESC
    LIMIT 8
")->fetchAll();
?>

<h2 class="mb-4">Dashboard</h2>

<div class="row g-3 mb-4">
  <div class="col-6 col-lg-3">
    <div class="stat-card">
      <div class="stat-label">Total Copies</div>
      <div class="stat-value"><?= $totalBooks ?></div>
    </div>
  </div>
  <div class="col-6 col-lg-3">
    <div class="stat-card">
      <div class="stat-label">Active Members</div>
      <div class="stat-value"><?= $totalMembers ?></div>
    </div>
  </div>
  <div class="col-6 col-lg-3">
    <div class="stat-card">
      <div class="stat-label">Books Issued</div>
      <div class="stat-value"><?= $issuedCount ?></div>
    </div>
  </div>
  <div class="col-6 col-lg-3">
    <div class="stat-card" style="border-top-color:#8C3B3B;">
      <div class="stat-label">Overdue</div>
      <div class="stat-value" style="color:#8C3B3B;"><?= $overdueCount ?></div>
    </div>
  </div>
</div>

<div class="panel">
  <h3 class="h5 mb-3">Recent Transactions</h3>
  <div class="table-responsive">
    <table class="table table-hover align-middle mb-0">
      <thead>
        <tr><th>#</th><th>Book</th><th>Member</th><th>Issued</th><th>Due</th><th>Status</th></tr>
      </thead>
      <tbody>
        <?php if (!$recent): ?>
          <tr><td colspan="6" class="text-center text-muted py-4">No transactions yet. Issue a book to get started.</td></tr>
        <?php endif; ?>
        <?php foreach ($recent as $r): ?>
          <tr>
            <td>#<?= (int)$r['id'] ?></td>
            <td><?= clean($r['title']) ?></td>
            <td><?= clean($r['full_name']) ?></td>
            <td><?= formatDate($r['issue_date']) ?></td>
            <td><?= formatDate($r['due_date']) ?></td>
            <td>
              <?php if ($r['status'] === 'returned'): ?>
                <span class="ticket ticket-returned">Returned</span>
              <?php elseif (isOverdue($r['due_date'], $r['status'])): ?>
                <span class="ticket ticket-overdue">Overdue</span>
              <?php else: ?>
                <span class="ticket ticket-issued">Issued</span>
              <?php endif; ?>
            </td>
          </tr>
        <?php endforeach; ?>
      </tbody>
    </table>
  </div>
</div>

<?php require_once __DIR__ . '/includes/footer.php'; ?>
