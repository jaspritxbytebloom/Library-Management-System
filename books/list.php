<?php
require_once __DIR__ . '/../includes/header.php';

$db = getDB();

$search     = trim($_GET['q'] ?? '');
$categoryId = $_GET['category'] ?? '';

$sql = "SELECT b.*, c.name AS category_name
        FROM books b
        LEFT JOIN categories c ON c.id = b.category_id
        WHERE 1=1";
$params = [];

if ($search !== '') {
    $sql .= " AND (b.title LIKE ? OR b.author LIKE ? OR b.isbn LIKE ?)";
    $like = "%$search%";
    array_push($params, $like, $like, $like);
}
if ($categoryId !== '') {
    $sql .= " AND b.category_id = ?";
    $params[] = $categoryId;
}
$sql .= " ORDER BY b.title ASC";

$stmt = $db->prepare($sql);
$stmt->execute($params);
$books = $stmt->fetchAll();

$categories = $db->query('SELECT * FROM categories ORDER BY name')->fetchAll();
?>

<div class="d-flex justify-content-between align-items-center mb-4">
  <h2 class="mb-0">Books</h2>
  <a href="<?= APP_URL ?>/books/add.php" class="btn btn-brand"><i class="bi bi-plus-lg"></i> Add Book</a>
</div>

<div class="panel mb-3">
  <form method="GET" class="row g-2">
    <div class="col-12 col-md-6">
      <input type="text" name="q" class="form-control" placeholder="Search by title, author or ISBN"
             value="<?= clean($search) ?>">
    </div>
    <div class="col-8 col-md-4">
      <select name="category" class="form-select">
        <option value="">All categories</option>
        <?php foreach ($categories as $cat): ?>
          <option value="<?= $cat['id'] ?>" <?= (string)$categoryId === (string)$cat['id'] ? 'selected' : '' ?>>
            <?= clean($cat['name']) ?>
          </option>
        <?php endforeach; ?>
      </select>
    </div>
    <div class="col-4 col-md-2">
      <button class="btn btn-outline-brand w-100" type="submit"><i class="bi bi-search"></i> Filter</button>
    </div>
  </form>
</div>

<div class="panel">
  <div class="table-responsive">
    <table class="table table-hover align-middle mb-0">
      <thead>
        <tr>
          <th>Title</th><th>Author</th><th>ISBN</th><th>Category</th>
          <th>Available</th><th>Shelf</th><th></th>
        </tr>
      </thead>
      <tbody>
        <?php if (!$books): ?>
          <tr><td colspan="7" class="text-center text-muted py-4">No books found.</td></tr>
        <?php endif; ?>
        <?php foreach ($books as $b): ?>
          <tr>
            <td class="fw-semibold"><?= clean($b['title']) ?></td>
            <td><?= clean($b['author']) ?></td>
            <td><?= clean($b['isbn']) ?></td>
            <td><?= clean($b['category_name'] ?? '—') ?></td>
            <td>
              <?= (int)$b['available_copies'] ?> / <?= (int)$b['total_copies'] ?>
              <?php if ((int)$b['available_copies'] === 0): ?>
                <span class="ticket ticket-overdue ms-1">None left</span>
              <?php endif; ?>
            </td>
            <td><?= clean($b['shelf_location'] ?? '—') ?></td>
            <td class="text-end">
              <a href="<?= APP_URL ?>/books/edit.php?id=<?= $b['id'] ?>" class="btn btn-sm btn-outline-brand"><i class="bi bi-pencil"></i></a>
              <a href="<?= APP_URL ?>/books/delete.php?id=<?= $b['id'] ?>" class="btn btn-sm btn-outline-danger"
                 data-confirm="Delete '<?= clean($b['title']) ?>'? This cannot be undone."><i class="bi bi-trash"></i></a>
            </td>
          </tr>
        <?php endforeach; ?>
      </tbody>
    </table>
  </div>
</div>

<?php require_once __DIR__ . '/../includes/footer.php'; ?>
