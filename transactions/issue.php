<?php
require_once __DIR__ . '/../includes/header.php';

$db = getDB();
$errors = [];

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $bookId   = (int) ($_POST['book_id'] ?? 0);
    $memberId = (int) ($_POST['member_id'] ?? 0);
    $days     = max(1, (int) ($_POST['loan_days'] ?? LOAN_PERIOD_DAYS));

    if (!$bookId)   $errors[] = 'Please select a book.';
    if (!$memberId) $errors[] = 'Please select a member.';

    if (!$errors) {
        $book = $db->prepare('SELECT * FROM books WHERE id = ?');
        $book->execute([$bookId]);
        $book = $book->fetch();

        $member = $db->prepare("SELECT * FROM members WHERE id = ? AND status = 'active'");
        $member->execute([$memberId]);
        $member = $member->fetch();

        if (!$book) $errors[] = 'Selected book was not found.';
        elseif ((int)$book['available_copies'] < 1) $errors[] = 'No available copies of this book left.';

        if (!$member) $errors[] = 'Selected member was not found or is suspended.';
    }

    if (!$errors) {
        $db->beginTransaction();
        try {
            $issueDate = date('Y-m-d');
            $dueDate   = date('Y-m-d', strtotime("+$days days"));

            $ins = $db->prepare('INSERT INTO transactions (book_id, member_id, issue_date, due_date, status)
                                  VALUES (?, ?, ?, ?, "issued")');
            $ins->execute([$bookId, $memberId, $issueDate, $dueDate]);

            $upd = $db->prepare('UPDATE books SET available_copies = available_copies - 1 WHERE id = ? AND available_copies > 0');
            $upd->execute([$bookId]);

            if ($upd->rowCount() === 0) {
                throw new RuntimeException('Book became unavailable during processing.');
            }

            $db->commit();
            setFlash('success', 'Book "' . $book['title'] . '" issued to ' . $member['full_name'] . '. Due ' . formatDate($dueDate) . '.');
            redirect('transactions/history.php');
        } catch (Throwable $e) {
            $db->rollBack();
            $errors[] = 'Could not issue the book. Please try again.';
        }
    }
}

$availableBooks = $db->query('SELECT * FROM books WHERE available_copies > 0 ORDER BY title')->fetchAll();
$activeMembers  = $db->query("SELECT * FROM members WHERE status = 'active' ORDER BY full_name")->fetchAll();
?>

<h2 class="mb-4">Issue a Book</h2>

<div class="panel" style="max-width:640px;">
  <?php foreach ($errors as $e): ?>
    <div class="alert alert-danger py-2 small"><?= clean($e) ?></div>
  <?php endforeach; ?>

  <?php if (!$availableBooks): ?>
    <div class="alert alert-warning small">No books currently have available copies.</div>
  <?php elseif (!$activeMembers): ?>
    <div class="alert alert-warning small">No active members to issue a book to.</div>
  <?php endif; ?>

  <form method="POST" novalidate>
    <div class="mb-3">
      <label class="form-label fw-semibold small">Book *</label>
      <select name="book_id" class="form-select" required>
        <option value="">— Select a book —</option>
        <?php foreach ($availableBooks as $b): ?>
          <option value="<?= $b['id'] ?>"><?= clean($b['title']) ?> — <?= (int)$b['available_copies'] ?> available</option>
        <?php endforeach; ?>
      </select>
    </div>
    <div class="mb-3">
      <label class="form-label fw-semibold small">Member *</label>
      <select name="member_id" class="form-select" required>
        <option value="">— Select a member —</option>
        <?php foreach ($activeMembers as $m): ?>
          <option value="<?= $m['id'] ?>"><?= clean($m['full_name']) ?> (<?= clean($m['email']) ?>)</option>
        <?php endforeach; ?>
      </select>
    </div>
    <div class="mb-3">
      <label class="form-label fw-semibold small">Loan Period (days)</label>
      <input type="number" name="loan_days" min="1" class="form-control" value="<?= LOAN_PERIOD_DAYS ?>">
    </div>
    <button type="submit" class="btn btn-brand"><i class="bi bi-box-arrow-right"></i> Issue Book</button>
  </form>
</div>

<?php require_once __DIR__ . '/../includes/footer.php'; ?>
