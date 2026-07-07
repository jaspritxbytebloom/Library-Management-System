<?php
require_once __DIR__ . '/../includes/header.php';

$db = getDB();
$id = (int) ($_GET['id'] ?? 0);

$stmt = $db->prepare('SELECT * FROM books WHERE id = ?');
$stmt->execute([$id]);
$book = $stmt->fetch();

if (!$book) {
    setFlash('error', 'Book not found.');
    redirect('books/list.php');
}

$errors = [];
$form = $book;

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $form = [
        'title'          => trim($_POST['title'] ?? ''),
        'author'         => trim($_POST['author'] ?? ''),
        'isbn'           => trim($_POST['isbn'] ?? ''),
        'category_id'    => $_POST['category_id'] ?: null,
        'total_copies'   => max(1, (int)($_POST['total_copies'] ?? 1)),
        'shelf_location' => trim($_POST['shelf_location'] ?? ''),
    ];

    if ($form['title'] === '')  $errors[] = 'Title is required.';
    if ($form['author'] === '') $errors[] = 'Author is required.';
    if ($form['isbn'] === '')   $errors[] = 'ISBN is required.';

    if (!$errors) {
        $check = $db->prepare('SELECT id FROM books WHERE isbn = ? AND id != ?');
        $check->execute([$form['isbn'], $id]);
        if ($check->fetch()) {
            $errors[] = 'Another book already uses this ISBN.';
        }
    }

    if (!$errors) {
        // Keep available_copies consistent if total_copies was changed
        $delta = $form['total_copies'] - (int)$book['total_copies'];
        $newAvailable = (int)$book['available_copies'] + $delta;
        $newAvailable = max(0, min($newAvailable, $form['total_copies']));

        $upd = $db->prepare('UPDATE books SET title=?, author=?, isbn=?, category_id=?, total_copies=?, available_copies=?, shelf_location=? WHERE id=?');
        $upd->execute([
            $form['title'], $form['author'], $form['isbn'], $form['category_id'],
            $form['total_copies'], $newAvailable, $form['shelf_location'] ?: null, $id,
        ]);
        setFlash('success', 'Book updated successfully.');
        redirect('books/list.php');
    }
}

$categories = $db->query('SELECT * FROM categories ORDER BY name')->fetchAll();
?>

<h2 class="mb-4">Edit Book</h2>

<div class="panel" style="max-width:640px;">
  <?php foreach ($errors as $e): ?>
    <div class="alert alert-danger py-2 small"><?= clean($e) ?></div>
  <?php endforeach; ?>

  <form method="POST" novalidate>
    <div class="mb-3">
      <label class="form-label fw-semibold small">Title *</label>
      <input type="text" name="title" class="form-control" required value="<?= clean($form['title']) ?>">
    </div>
    <div class="mb-3">
      <label class="form-label fw-semibold small">Author *</label>
      <input type="text" name="author" class="form-control" required value="<?= clean($form['author']) ?>">
    </div>
    <div class="row">
      <div class="col-md-6 mb-3">
        <label class="form-label fw-semibold small">ISBN *</label>
        <input type="text" name="isbn" class="form-control" required value="<?= clean($form['isbn']) ?>">
      </div>
      <div class="col-md-6 mb-3">
        <label class="form-label fw-semibold small">Category</label>
        <select name="category_id" class="form-select">
          <option value="">— None —</option>
          <?php foreach ($categories as $cat): ?>
            <option value="<?= $cat['id'] ?>" <?= (string)$form['category_id'] === (string)$cat['id'] ? 'selected' : '' ?>>
              <?= clean($cat['name']) ?>
            </option>
          <?php endforeach; ?>
        </select>
      </div>
    </div>
    <div class="row">
      <div class="col-md-6 mb-3">
        <label class="form-label fw-semibold small">Total Copies *</label>
        <input type="number" min="1" name="total_copies" class="form-control" required value="<?= (int)$form['total_copies'] ?>">
        <div class="form-text">Currently <?= (int)$book['available_copies'] ?> of <?= (int)$book['total_copies'] ?> available.</div>
      </div>
      <div class="col-md-6 mb-3">
        <label class="form-label fw-semibold small">Shelf Location</label>
        <input type="text" name="shelf_location" class="form-control" value="<?= clean($form['shelf_location']) ?>">
      </div>
    </div>
    <button type="submit" class="btn btn-brand"><i class="bi bi-check-lg"></i> Update Book</button>
    <a href="<?= APP_URL ?>/books/list.php" class="btn btn-outline-secondary">Cancel</a>
  </form>
</div>

<?php require_once __DIR__ . '/../includes/footer.php'; ?>
