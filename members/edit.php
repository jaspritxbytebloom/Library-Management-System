<?php
require_once __DIR__ . '/../includes/header.php';

$db = getDB();
$id = (int) ($_GET['id'] ?? 0);

$stmt = $db->prepare('SELECT * FROM members WHERE id = ?');
$stmt->execute([$id]);
$member = $stmt->fetch();

if (!$member) {
    setFlash('error', 'Member not found.');
    redirect('members/list.php');
}

$errors = [];
$form = $member;

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $form = [
        'full_name'       => trim($_POST['full_name'] ?? ''),
        'email'           => trim($_POST['email'] ?? ''),
        'phone'           => trim($_POST['phone'] ?? ''),
        'address'         => trim($_POST['address'] ?? ''),
        'membership_date' => $_POST['membership_date'] ?: $member['membership_date'],
        'status'          => in_array($_POST['status'] ?? '', ['active','suspended'], true) ? $_POST['status'] : 'active',
    ];

    if ($form['full_name'] === '') $errors[] = 'Full name is required.';
    if (!filter_var($form['email'], FILTER_VALIDATE_EMAIL)) $errors[] = 'A valid email address is required.';

    if (!$errors) {
        $check = $db->prepare('SELECT id FROM members WHERE email = ? AND id != ?');
        $check->execute([$form['email'], $id]);
        if ($check->fetch()) $errors[] = 'Another member already uses this email.';
    }

    if (!$errors) {
        $upd = $db->prepare('UPDATE members SET full_name=?, email=?, phone=?, address=?, membership_date=?, status=? WHERE id=?');
        $upd->execute([
            $form['full_name'], $form['email'], $form['phone'] ?: null, $form['address'] ?: null,
            $form['membership_date'], $form['status'], $id,
        ]);
        setFlash('success', 'Member updated successfully.');
        redirect('members/list.php');
    }
}
?>

<h2 class="mb-4">Edit Member</h2>

<div class="panel" style="max-width:640px;">
  <?php foreach ($errors as $e): ?>
    <div class="alert alert-danger py-2 small"><?= clean($e) ?></div>
  <?php endforeach; ?>

  <form method="POST" novalidate>
    <div class="mb-3">
      <label class="form-label fw-semibold small">Full Name *</label>
      <input type="text" name="full_name" class="form-control" required value="<?= clean($form['full_name']) ?>">
    </div>
    <div class="row">
      <div class="col-md-6 mb-3">
        <label class="form-label fw-semibold small">Email *</label>
        <input type="email" name="email" class="form-control" required value="<?= clean($form['email']) ?>">
      </div>
      <div class="col-md-6 mb-3">
        <label class="form-label fw-semibold small">Phone</label>
        <input type="text" name="phone" class="form-control" value="<?= clean($form['phone']) ?>">
      </div>
    </div>
    <div class="mb-3">
      <label class="form-label fw-semibold small">Address</label>
      <input type="text" name="address" class="form-control" value="<?= clean($form['address']) ?>">
    </div>
    <div class="row">
      <div class="col-md-6 mb-3">
        <label class="form-label fw-semibold small">Membership Date</label>
        <input type="date" name="membership_date" class="form-control" value="<?= clean($form['membership_date']) ?>">
      </div>
      <div class="col-md-6 mb-3">
        <label class="form-label fw-semibold small">Status</label>
        <select name="status" class="form-select">
          <option value="active" <?= $form['status'] === 'active' ? 'selected' : '' ?>>Active</option>
          <option value="suspended" <?= $form['status'] === 'suspended' ? 'selected' : '' ?>>Suspended</option>
        </select>
      </div>
    </div>
    <button type="submit" class="btn btn-brand"><i class="bi bi-check-lg"></i> Update Member</button>
    <a href="<?= APP_URL ?>/members/list.php" class="btn btn-outline-secondary">Cancel</a>
  </form>
</div>

<?php require_once __DIR__ . '/../includes/footer.php'; ?>
