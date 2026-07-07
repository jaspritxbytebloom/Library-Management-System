<?php
require_once __DIR__ . '/../includes/header.php';

$db = getDB();
$filter = $_GET['status'] ?? 'all';

$sql = "SELECT t.*, b.title, m.full_name
        FROM transactions t
        JOIN books b   ON b.id = t.book_id
        JOIN members m ON m.id = t.member_id
        WHERE 1=1";
$params = [];

if ($filter === 'issued') {
    $sql .= " AND t.status = 'issued'";
} elseif ($filter === 'returned') {
    $sql .= " AND t.status = 'returned'";
} elseif ($filter === 'overdue') {
    $sql .= " AND t.status = 'issued' AND t.due_date < CURDATE()";
}

$sql .= " ORDER BY t.id DESC";
$stmt = $db->prepare($sql);
$stmt->execute($params);
$transactions = $stmt->fetchAll();
?>

<div class="d-flex justify-content-between align-items-center mb-4">
  <h2 class="mb-0">Transaction History</h2>
  <a href="<?= APP_URL ?>/transactions/issue.php" class="btn btn-brand"><i class="bi bi-plus-lg"></i> Issue Book</a>
</div>

<div class="panel mb-3">
  <form method="GET" class="d-flex gap-2">
    <select name="status" class="form-select" style="max-width:220px;" onchange="this.form.submit()">
      <option value="all" <?= $filter === 'all' ? 'selected' : '' ?>>All transactions</option>
      <option value="issued" <?= $filter === 'issued' ? 'selected' : '' ?>>Currently issued</option>
      <option value="overdue" <?= $filter === 'overdue' ? 'selected' : '' ?>>Overdue only</option>
      <option value="returned" <?= $filter === 'returned' ? 'selected' : '' ?>>Returned</option>
    </select>
  </form>
</div>

<div class="panel">
  <div class="table-responsive">
    <table class="table table-hover align-middle mb-0">
      <thead>
        <tr>
          <th>#</th><th>Book</th><th>Member</th><th>Issued</th><th>Due</th>
          <th>Returned</th><th>Fine</th><th>Status</th><th></th>
        </tr>
      </thead>
      <tbody>
        <?php if (!$transactions): ?>
          <tr><td colspan="9" class="text-center text-muted py-4">No transactions found.</td></tr>
        <?php endif; ?>
        <?php foreach ($transactions as $t): ?>
          <?php $overdue = isOverdue($t['due_date'], $t['status']); ?>
          <tr>
            <td>#<?= (int)$t['id'] ?></td>
            <td><?= clean($t['title']) ?></td>
            <td><?= clean($t['full_name']) ?></td>
            <td><?= formatDate($t['issue_date']) ?></td>
            <td><?= formatDate($t['due_date']) ?></td>
            <td><?= formatDate($t['return_date']) ?></td>
            <td><?= formatMoney((float)$t['fine_amount']) ?></td>
            <td>
              <?php if ($t['status'] === 'returned'): ?>
                <span class="ticket ticket-returned">Returned</span>
              <?php elseif ($overdue): ?>
                <span class="ticket ticket-overdue">Overdue</span>
              <?php else: ?>
                <span class="ticket ticket-issued">Issued</span>
              <?php endif; ?>
            </td>
            <td class="text-end">
              <?php if ($t['status'] === 'issued'): ?>
                <form method="POST" action="<?= APP_URL ?>/transactions/return.php" class="d-inline">
                  <input type="hidden" name="id" value="<?= $t['id'] ?>">
                  <button type="submit" class="btn btn-sm btn-outline-brand"
                          onclick="return confirm('Mark this book as returned?')">
                    <i class="bi bi-box-arrow-in-left"></i> Return
                  </button>
                </form>
              <?php endif; ?>
            </td>
          </tr>
        <?php endforeach; ?>
      </tbody>
    </table>
  </div>
</div>

<?php require_once __DIR__ . '/../includes/footer.php'; ?>
