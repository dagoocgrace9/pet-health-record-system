<?php
$depth    = 2;
$rootPath = '../../';
require_once $rootPath . 'config.php';
require_once $rootPath . 'includes/auth_check.php';
require_once $rootPath . 'includes/flash.php';

$pageTitle = 'Add Pet';
$errors    = [];

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $name        = trim($_POST['name']        ?? '');
    $species     = trim($_POST['species']     ?? '');
    $breed       = trim($_POST['breed']       ?? '');
    $age         = $_POST['age'] !== '' ? (int)$_POST['age'] : null;
    $gender      = $_POST['gender']      ?? null;
    $owner_name  = trim($_POST['owner_name']  ?? '');
    $owner_phone = trim($_POST['owner_phone'] ?? '');

    if (empty($name))       $errors[] = 'Pet name is required.';
    if (empty($species))    $errors[] = 'Species is required.';
    if (empty($owner_name)) $errors[] = 'Owner name is required.';

    if (empty($errors)) {
        $stmt = $pdo->prepare("
            INSERT INTO pets (user_id, name, species, breed, age, gender, owner_name, owner_phone)
            VALUES (:uid, :name, :species, :breed, :age, :gender, :owner_name, :owner_phone)
        ");
        $stmt->execute([
            ':uid'         => $_SESSION['user_id'],
            ':name'        => $name,
            ':species'     => $species,
            ':breed'       => $breed,
            ':age'         => $age,
            ':gender'      => $gender,
            ':owner_name'  => $owner_name,
            ':owner_phone' => $owner_phone,
        ]);
        setFlash("$name has been added successfully!", 'success');
        header("Location: {$rootPath}index.php"); exit();
    }
}

require_once $rootPath . 'includes/header.php';
?>

<!-- Breadcrumb -->
<nav aria-label="breadcrumb" class="mb-3">
  <ol class="breadcrumb">
    <li class="breadcrumb-item"><a href="<?= $rootPath ?>index.php">Dashboard</a></li>
    <li class="breadcrumb-item active">Add Pet</li>
  </ol>
</nav>

<div class="page-header">
  <h2><i class="bi bi-plus-circle"></i> Add New Pet</h2>
  <a href="<?= $rootPath ?>index.php" class="btn btn-outline-secondary btn-sm">
    <i class="bi bi-arrow-left"></i> Back
  </a>
</div>

<?php if (!empty($errors)): ?>
  <div class="alert alert-danger">
    <ul class="mb-0">
      <?php foreach ($errors as $e): ?>
        <li><?= htmlspecialchars($e) ?></li>
      <?php endforeach; ?>
    </ul>
  </div>
<?php endif; ?>

<div class="form-card">
  <form method="post" novalidate>

    <div class="row g-3">

      <div class="col-md-6">
        <label class="form-label">Pet Name <span class="text-danger">*</span></label>
        <input type="text" name="name" class="form-control"
               value="<?= htmlspecialchars($_POST['name'] ?? '') ?>"
               placeholder="e.g. Choco" required>
      </div>

      <div class="col-md-6">
        <label class="form-label">Species <span class="text-danger">*</span></label>
        <select name="species" class="form-select" required>
          <option value="">Select species...</option>
          <?php foreach (['Dog','Cat','Bird','Rabbit','Other'] as $sp): ?>
            <option <?= (($_POST['species'] ?? '') === $sp) ? 'selected' : '' ?>><?= $sp ?></option>
          <?php endforeach; ?>
        </select>
      </div>

      <div class="col-md-6">
        <label class="form-label">Breed</label>
        <input type="text" name="breed" class="form-control"
               value="<?= htmlspecialchars($_POST['breed'] ?? '') ?>"
               placeholder="e.g. Aspin">
      </div>

      <div class="col-md-3">
        <label class="form-label">Age (years)</label>
        <input type="number" name="age" class="form-control" min="0" max="50"
               value="<?= htmlspecialchars($_POST['age'] ?? '') ?>">
      </div>

      <div class="col-md-3">
        <label class="form-label">Gender</label>
        <select name="gender" class="form-select">
          <option value="">—</option>
          <option <?= (($_POST['gender'] ?? '') === 'Male')   ? 'selected' : '' ?>>Male</option>
          <option <?= (($_POST['gender'] ?? '') === 'Female') ? 'selected' : '' ?>>Female</option>
        </select>
      </div>

      <div class="col-md-6">
        <label class="form-label">Owner Name <span class="text-danger">*</span></label>
        <input type="text" name="owner_name" class="form-control"
               value="<?= htmlspecialchars($_POST['owner_name'] ?? '') ?>"
               placeholder="e.g. Juan Dela Cruz" required>
      </div>

      <div class="col-md-6">
        <label class="form-label">Owner Phone</label>
        <input type="text" name="owner_phone" class="form-control"
               value="<?= htmlspecialchars($_POST['owner_phone'] ?? '') ?>"
               placeholder="e.g. 09171234567">
      </div>

    </div>

    <hr class="my-4">
    <div class="d-flex gap-2">
      <button type="submit" class="btn btn-success px-4">
        <i class="bi bi-save"></i> Save Pet
      </button>
      <a href="<?= $rootPath ?>index.php" class="btn btn-outline-secondary px-4">Cancel</a>
    </div>

  </form>
</div>

<?php require_once $rootPath . 'includes/footer.php'; ?>
