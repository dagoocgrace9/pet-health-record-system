<?php
$depth    = 2;
$rootPath = '../../';
require_once $rootPath . 'config.php';
require_once $rootPath . 'includes/auth_check.php';
require_once $rootPath . 'includes/flash.php';

$id      = (int)($_GET['id'] ?? 0);
$uid     = $_SESSION['user_id'];
$isAdmin = $_SESSION['role'] === 'admin';

$stmt = $pdo->prepare("SELECT * FROM pets WHERE id = :id");
$stmt->execute([':id' => $id]);
$pet = $stmt->fetch();

if (!$pet || (!$isAdmin && $pet['user_id'] != $uid)) {
    setFlash('Pet not found or access denied.', 'danger');
    header("Location: {$rootPath}index.php"); exit();
}

$errors = [];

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
        $upd = $pdo->prepare("
            UPDATE pets SET name=:name, species=:species, breed=:breed,
            age=:age, gender=:gender, owner_name=:owner_name, owner_phone=:owner_phone
            WHERE id=:id
        ");
        $upd->execute([
            ':name'        => $name,
            ':species'     => $species,
            ':breed'       => $breed,
            ':age'         => $age,
            ':gender'      => $gender,
            ':owner_name'  => $owner_name,
            ':owner_phone' => $owner_phone,
            ':id'          => $id,
        ]);
        setFlash("$name updated successfully!", 'success');
        header("Location: view.php?id=$id"); exit();
    }

    // Re-populate from POST on error
    $pet = array_merge($pet, $_POST);
}

$pageTitle = 'Edit ' . htmlspecialchars($pet['name']);
require_once $rootPath . 'includes/header.php';
?>

<nav aria-label="breadcrumb" class="mb-3">
  <ol class="breadcrumb">
    <li class="breadcrumb-item"><a href="<?= $rootPath ?>index.php">Dashboard</a></li>
    <li class="breadcrumb-item"><a href="view.php?id=<?= $id ?>"><?= htmlspecialchars($pet['name']) ?></a></li>
    <li class="breadcrumb-item active">Edit</li>
  </ol>
</nav>

<div class="page-header">
  <h2><i class="bi bi-pencil"></i> Edit Pet</h2>
  <a href="view.php?id=<?= $id ?>" class="btn btn-outline-secondary btn-sm">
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
        <label class="form-label">Pet Name <span class="text-danger">*</span></label>
        <input type="text" name="name" class="form-control" value="<?= htmlspecialchars($pet['name']) ?>" required>
      </div>

      <div class="col-md-6">
        <label class="form-label">Species <span class="text-danger">*</span></label>
        <select name="species" class="form-select" required>
          <?php foreach (['Dog','Cat','Bird','Rabbit','Other'] as $sp): ?>
            <option <?= $pet['species'] === $sp ? 'selected' : '' ?>><?= $sp ?></option>
          <?php endforeach; ?>
        </select>
      </div>

      <div class="col-md-6">
        <label class="form-label">Breed</label>
        <input type="text" name="breed" class="form-control" value="<?= htmlspecialchars($pet['breed'] ?? '') ?>">
      </div>

      <div class="col-md-3">
        <label class="form-label">Age (years)</label>
        <input type="number" name="age" class="form-control" min="0" value="<?= $pet['age'] ?? '' ?>">
      </div>

      <div class="col-md-3">
        <label class="form-label">Gender</label>
        <select name="gender" class="form-select">
          <option value="">—</option>
          <option <?= ($pet['gender'] ?? '') === 'Male'   ? 'selected' : '' ?>>Male</option>
          <option <?= ($pet['gender'] ?? '') === 'Female' ? 'selected' : '' ?>>Female</option>
        </select>
      </div>

      <div class="col-md-6">
        <label class="form-label">Owner Name <span class="text-danger">*</span></label>
        <input type="text" name="owner_name" class="form-control" value="<?= htmlspecialchars($pet['owner_name']) ?>" required>
      </div>

      <div class="col-md-6">
        <label class="form-label">Owner Phone</label>
        <input type="text" name="owner_phone" class="form-control" value="<?= htmlspecialchars($pet['owner_phone'] ?? '') ?>">
      </div>

    </div>
    <hr class="my-4">
    <div class="d-flex gap-2">
      <button type="submit" class="btn btn-warning px-4"><i class="bi bi-save"></i> Update Pet</button>
      <a href="view.php?id=<?= $id ?>" class="btn btn-outline-secondary px-4">Cancel</a>
    </div>
  </form>
</div>

<?php require_once $rootPath . 'includes/footer.php'; ?>
