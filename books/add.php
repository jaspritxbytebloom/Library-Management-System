<?php
require_once __DIR__ . '/../includes/header.php';

$db = getDB();
$errors = [];
$form = ['title' => '', 'author' => '', 'isbn' => '', 'category_id' => '', 'total_copies' => 1, 'shelf_location' => ''];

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
        $check = $db->prepare('SELECT id FROM books WHERE isbn = ?');
        $check->execute([$form['isbn']]);
        if ($check->fetch()) {
            $errors[] = 'A book with this ISBN already exists.';
        }
    }

    if (!$errors) {
        $stmt = $db->prepare('INSERT INTO books (title, author, isbn, category_id, total_copies, available_copies, shelf_location)
                               VALUES (?, ?, ?, ?, ?, ?, ?)');
        $stmt->execute([
            $form['title'], $form['author'], $form['isbn'], $form['category_id'],
            $form['total_copies'], $form['total_copies'], $form['shelf_location'] ?: null,
        ]);
        setFlash('success', 'Book "' . $form['title'] . '" added successfully.');
        redirect('books/list.php');
    }
}

$categories = $db->query('SELECT * FROM categories ORDER BY name')->fetchAll();
?>

<h2 class="mb-4">Add Book</h2>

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
      </div>
      <div class="col-md-6 mb-3">
        <label class="form-label fw-semibold small">Shelf Location</label>
        <input type="text" name="shelf_location" class="form-control" value="<?= clean($form['shelf_location']) ?>">
      </div>
    </div>
    <button type="submit" class="btn btn-brand"><i class="bi bi-check-lg"></i> Save Book</button>
    <a href="<?= APP_URL ?>/books/list.php" class="btn btn-outline-secondary">Cancel</a>
  </form>
</div>

<?php require_once __DIR__ . '/../includes/footer.php'; ?>
