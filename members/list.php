<?php
require_once __DIR__ . '/../includes/header.php';

$db = getDB();
$search = trim($_GET['q'] ?? '');

$sql = 'SELECT * FROM members WHERE 1=1';
$params = [];
if ($search !== '') {
    $sql .= ' AND (full_name LIKE ? OR email LIKE ? OR phone LIKE ?)';
    $like = "%$search%";
    array_push($params, $like, $like, $like);
}
$sql .= ' ORDER BY full_name ASC';

$stmt = $db->prepare($sql);
$stmt->execute($params);
$members = $stmt->fetchAll();
?>

<div class="d-flex justify-content-between align-items-center mb-4">
  <h2 class="mb-0">Members</h2>
  <a href="<?= APP_URL ?>/members/add.php" class="btn btn-brand"><i class="bi bi-plus-lg"></i> Add Member</a>
</div>

<div class="panel mb-3">
  <form method="GET" class="row g-2">
    <div class="col-9 col-md-10">
      <input type="text" name="q" class="form-control" placeholder="Search by name, email or phone"
             value="<?= clean($search) ?>">
    </div>
    <div class="col-3 col-md-2">
      <button class="btn btn-outline-brand w-100" type="submit"><i class="bi bi-search"></i></button>
    </div>
  </form>
</div>

<div class="panel">
  <div class="table-responsive">
    <table class="table table-hover align-middle mb-0">
      <thead>
        <tr><th>Name</th><th>Email</th><th>Phone</th><th>Joined</th><th>Status</th><th></th></tr>
      </thead>
      <tbody>
        <?php if (!$members): ?>
          <tr><td colspan="6" class="text-center text-muted py-4">No members found.</td></tr>
        <?php endif; ?>
        <?php foreach ($members as $m): ?>
          <tr>
            <td class="fw-semibold"><?= clean($m['full_name']) ?></td>
            <td><?= clean($m['email']) ?></td>
            <td><?= clean($m['phone'] ?? '—') ?></td>
            <td><?= formatDate($m['membership_date']) ?></td>
            <td><span class="ticket ticket-<?= $m['status'] ?>"><?= ucfirst($m['status']) ?></span></td>
            <td class="text-end">
              <a href="<?= APP_URL ?>/members/edit.php?id=<?= $m['id'] ?>" class="btn btn-sm btn-outline-brand"><i class="bi bi-pencil"></i></a>
              <a href="<?= APP_URL ?>/members/delete.php?id=<?= $m['id'] ?>" class="btn btn-sm btn-outline-danger"
                 data-confirm="Delete member '<?= clean($m['full_name']) ?>'? This cannot be undone."><i class="bi bi-trash"></i></a>
            </td>
          </tr>
        <?php endforeach; ?>
      </tbody>
    </table>
  </div>
</div>

<?php require_once __DIR__ . '/../includes/footer.php'; ?>
