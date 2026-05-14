<?php
$depth    = 2;
$rootPath = '../../';
require_once $rootPath . 'config.php';
require_once $rootPath . 'includes/auth_check.php';
require_once $rootPath . 'includes/flash.php';

$pet_id  = (int)($_GET['pet_id'] ?? 0);
$uid     = $_SESSION['user_id'];
$isAdmin = $_SESSION['role'] === 'admin';

$stmt = $pdo->prepare("SELECT * FROM pets WHERE id = :id");
$stmt->execute([':id' => $pet_id]);
$pet = $stmt->fetch();

if (!$pet || (!$isAdmin && $pet['user_id'] != $uid)) {
    setFlash('Pet not found or access denied.', 'danger');
    header("Location: {$rootPath}index.php"); exit();
}

$errors = [];

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $record_type = $_POST['record_type'] ?? '';
    $record_date = $_POST['record_date'] ?? '';
    $description = trim($_POST['description'] ?? '');
    $vet_name    = trim($_POST['vet_name']    ?? '');
    $next_due    = $_POST['next_due'] !== '' ? $_POST['next_due'] : null;

    if (empty($record_type)) $errors[] = 'Record type is required.';
    if (empty($record_date)) $errors[] = 'Date is required.';

    if (empty($errors)) {
        $ins = $pdo->prepare("
            INSERT INTO health_records (pet_id, record_type, record_date, description, vet_name, next_due)
            VALUES (:pet_id, :record_type, :record_date, :description, :vet_name, :next_due)
        ");
        $ins->execute([
            ':pet_id'      => $pet_id,
            ':record_type' => $record_type,
            ':record_date' => $record_date,
            ':description' => $description,
            ':vet_name'    => $vet_name,
            ':next_due'    => $next_due,
        ]);
        setFlash('Health record added successfully!', 'success');
        header("Location: ../pets/view.php?id=$pet_id"); exit();
    }
}

$pageTitle = 'Add Record — ' . htmlspecialchars($pet['name']);
require_once $rootPath . 'includes/header.php';
?>

<nav aria-label="breadcrumb" class="mb-3">
  <ol class="breadcrumb">
    <li class="breadcrumb-item"><a href="<?= $rootPath ?>index.php">Dashboard</a></li>
    <li class="breadcrumb-item"><a href="../pets/view.php?id=<?= $pet_id ?>"><?= htmlspecialchars($pet['name']) ?></a></li>
    <li class="breadcrumb-item active">Add Record</li>
  </ol>
</nav>

<div class="page-header">
  <h2><i class="bi bi-journal-plus"></i> Add Health Record</h2>
  <a href="../pets/view.php?id=<?= $pet_id ?>" class="btn btn-outline-secondary btn-sm">
    <i class="bi bi-arrow-left"></i> Back
  </a>
</div>

<p class="text-muted mb-3">
  Pet: <strong><?= htmlspecialchars($pet['name']) ?></strong>
  (<?= htmlspecialchars($pet['species']) ?>)
</p>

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
          <option value="">Select type...</option>
          <?php foreach (['Vet Visit','Vaccination','Deworming','Other'] as $rt): ?>
            <option <?= (($_POST['record_type'] ?? '') === $rt) ? 'selected' : '' ?>><?= $rt ?></option>
          <?php endforeach; ?>
        </select>
      </div>

      <div class="col-md-6">
        <label class="form-label">Date <span class="text-danger">*</span></label>
        <input type="date" name="record_date" class="form-control"
               value="<?= htmlspecialchars($_POST['record_date'] ?? date('Y-m-d')) ?>" required>
      </div>

      <div class="col-12">
        <label class="form-label">Description / Diagnosis</label>
        <textarea name="description" class="form-control" rows="3"
                  placeholder="e.g. Anti-rabies vaccine administered."><?= htmlspecialchars($_POST['description'] ?? '') ?></textarea>
      </div>

      <div class="col-md-6">
        <label class="form-label">Vet / Clinic Name</label>
        <input type="text" name="vet_name" class="form-control"
               value="<?= htmlspecialchars($_POST['vet_name'] ?? '') ?>"
               placeholder="e.g. Dr. Reyes">
      </div>

      <div class="col-md-6">
        <label class="form-label">Next Due Date <span class="text-muted">(optional)</span></label>
        <input type="date" name="next_due" class="form-control"
               value="<?= htmlspecialchars($_POST['next_due'] ?? '') ?>">
      </div>

    </div>
    <hr class="my-4">
    <div class="d-flex gap-2">
      <button type="submit" class="btn btn-success px-4"><i class="bi bi-save"></i> Save Record</button>
      <a href="../pets/view.php?id=<?= $pet_id ?>" class="btn btn-outline-secondary px-4">Cancel</a>
    </div>
  </form>
</div>

<?php require_once $rootPath . 'includes/footer.php'; ?>
