<?php
$depth    = 2;
$rootPath = '../../';
require_once $rootPath . 'config.php';
require_once $rootPath . 'includes/auth_check.php';
require_once $rootPath . 'includes/flash.php';

$id      = (int)($_GET['id']     ?? 0);
$pet_id  = (int)($_GET['pet_id'] ?? 0);
$uid     = $_SESSION['user_id'];
$isAdmin = $_SESSION['role'] === 'admin';

// Verify access via pet ownership
$stmt = $pdo->prepare("
    SELECT hr.*, p.name AS pet_name, p.species, p.user_id
    FROM health_records hr
    JOIN pets p ON p.id = hr.pet_id
    WHERE hr.id = :id AND hr.pet_id = :pet_id
");
$stmt->execute([':id' => $id, ':pet_id' => $pet_id]);
$record = $stmt->fetch();

if (!$record || (!$isAdmin && $record['user_id'] != $uid)) {
    setFlash('Record not found or access denied.', 'danger');
    header("Location: {$rootPath}index.php"); exit();
}

$errors = [];

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $record_type = $_POST['record_type'] ?? '';
    $record_date = $_POST['record_date'] ?? '';
    $description = trim($_POST['description'] ?? '');
    $vet_name    = trim($_POST['vet_name']    ?? '');
    $next_due    = ($_POST['next_due'] !== '') ? $_POST['next_due'] : null;

    if (empty($record_type)) $errors[] = 'Record type is required.';
    if (empty($record_date)) $errors[] = 'Date is required.';

    if (empty($errors)) {
        $upd = $pdo->prepare("
            UPDATE health_records
            SET record_type=:rt, record_date=:rd, description=:desc, vet_name=:vn, next_due=:nd
            WHERE id=:id
        ");
        $upd->execute([
            ':rt'   => $record_type,
            ':rd'   => $record_date,
            ':desc' => $description,
            ':vn'   => $vet_name,
            ':nd'   => $next_due,
            ':id'   => $id,
        ]);
        setFlash('Health record updated successfully!', 'success');
        header("Location: ../pets/view.php?id=$pet_id"); exit();
    }
    $record = array_merge($record, $_POST);
}

$pageTitle = 'Edit Record — ' . htmlspecialchars($record['pet_name']);
require_once $rootPath . 'includes/header.php';
?>

<nav aria-label="breadcrumb" class="mb-3">
  <ol class="breadcrumb">
    <li class="breadcrumb-item"><a href="<?= $rootPath ?>index.php">Dashboard</a></li>
    <li class="breadcrumb-item"><a href="../pets/view.php?id=<?= $pet_id ?>"><?= htmlspecialchars($record['pet_name']) ?></a></li>
    <li class="breadcrumb-item active">Edit Record</li>
  </ol>
</nav>

<div class="page-header">
  <h2><i class="bi bi-pencil-square"></i> Edit Health Record</h2>
  <a href="../pets/view.php?id=<?= $pet_id ?>" class="btn btn-outline-secondary btn-sm">
    <i class="bi bi-arrow-left"></i> Back
  </a>
</div>

<?php if (!empty($errors)): ?>
  <div class="alert alert-danger">
    <ul class="mb-0"><?php foreach ($errors as $e): ?><li><?= htmlspecialchars($e) ?></li><?php endforeach; ?></ul>
  </div>
<?php endif; ?>

<div class="form-card">
  <form method="post" novalidate>
    <div class="row g-3">

      <div class="col-md-6">
        <label class="form-label">Record Type <span class="text-danger">*</span></label>
        <select name="record_type" class="form-select" required>
          <?php foreach (['Vet Visit','Vaccination','Deworming','Other'] as $rt): ?>
            <option <?= $record['record_type'] === $rt ? 'selected' : '' ?>><?= $rt ?></option>
          <?php endforeach; ?>
        </select>
      </div>

      <div class="col-md-6">
        <label class="form-label">Date <span class="text-danger">*</span></label>
        <input type="date" name="record_date" class="form-control"
               value="<?= htmlspecialchars($record['record_date']) ?>" required>
      </div>

      <div class="col-12">
        <label class="form-label">Description / Diagnosis</label>
        <textarea name="description" class="form-control" rows="3"><?= htmlspecialchars($record['description'] ?? '') ?></textarea>
      </div>

      <div class="col-md-6">
        <label class="form-label">Vet / Clinic Name</label>
        <input type="text" name="vet_name" class="form-control"
               value="<?= htmlspecialchars($record['vet_name'] ?? '') ?>">
      </div>

      <div class="col-md-6">
        <label class="form-label">Next Due Date</label>
        <input type="date" name="next_due" class="form-control"
               value="<?= htmlspecialchars($record['next_due'] ?? '') ?>">
      </div>

    </div>
    <hr class="my-4">
    <div class="d-flex gap-2">
      <button type="submit" class="btn btn-warning px-4"><i class="bi bi-save"></i> Update Record</button>
      <a href="../pets/view.php?id=<?= $pet_id ?>" class="btn btn-outline-secondary px-4">Cancel</a>
    </div>
  </form>
</div>

<?php require_once $rootPath . 'includes/footer.php'; ?>
