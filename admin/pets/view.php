<?php
$depth    = 2;
$rootPath = '../../';
require_once $rootPath . 'config.php';
require_once $rootPath . 'includes/auth_check.php';
require_once $rootPath . 'includes/flash.php';

$id  = (int)($_GET['id'] ?? 0);
$uid = $_SESSION['user_id'];
$isAdmin = $_SESSION['role'] === 'admin';

$stmt = $pdo->prepare("SELECT * FROM pets WHERE id = :id");
$stmt->execute([':id' => $id]);
$pet = $stmt->fetch();

if (!$pet || (!$isAdmin && $pet['user_id'] != $uid)) {
    setFlash('Pet not found or access denied.', 'danger');
    header("Location: {$rootPath}index.php"); exit();
}

// Health records
$hrStmt = $pdo->prepare("SELECT * FROM health_records WHERE pet_id = :pid ORDER BY record_date DESC");
$hrStmt->execute([':pid' => $id]);
$records = $hrStmt->fetchAll();

$pageTitle = htmlspecialchars($pet['name']) . "'s Records";
require_once $rootPath . 'includes/header.php';

$sp = strtolower($pet['species']);
$spClass = in_array($sp, ['dog','cat','bird','rabbit']) ? "species-$sp" : 'species-other';
?>

<!-- Breadcrumb -->
<nav aria-label="breadcrumb" class="mb-3">
  <ol class="breadcrumb">
    <li class="breadcrumb-item"><a href="<?= $rootPath ?>index.php">Dashboard</a></li>
    <li class="breadcrumb-item active"><?= htmlspecialchars($pet['name']) ?></li>
  </ol>
</nav>

<!-- Pet profile card -->
<div class="card pet-card mb-4">
  <div class="card-header d-flex justify-content-between align-items-center">
    <span class="fs-5 fw-bold">
      <i class="bi bi-heart-fill text-danger me-1"></i>
      <?= htmlspecialchars($pet['name']) ?>
    </span>
    <span class="species-badge <?= $spClass ?>"><?= htmlspecialchars($pet['species']) ?></span>
  </div>
  <div class="card-body">
    <div class="row g-2">
      <div class="col-sm-4"><span class="text-muted small">Breed</span><div><?= htmlspecialchars($pet['breed'] ?: '—') ?></div></div>
      <div class="col-sm-4"><span class="text-muted small">Age</span><div><?= $pet['age'] !== null ? $pet['age'] . ' year(s)' : '—' ?></div></div>
      <div class="col-sm-4"><span class="text-muted small">Gender</span><div><?= htmlspecialchars($pet['gender'] ?: '—') ?></div></div>
      <div class="col-sm-4"><span class="text-muted small">Owner</span><div><strong><?= htmlspecialchars($pet['owner_name']) ?></strong></div></div>
      <div class="col-sm-4"><span class="text-muted small">Phone</span><div><?= htmlspecialchars($pet['owner_phone'] ?: '—') ?></div></div>
      <div class="col-sm-4"><span class="text-muted small">Added on</span><div><?= date('M d, Y', strtotime($pet['created_at'])) ?></div></div>
    </div>
  </div>
  <div class="card-footer bg-transparent d-flex gap-2">
    <a href="edit.php?id=<?= $pet['id'] ?>" class="btn btn-sm btn-outline-warning">
      <i class="bi bi-pencil"></i> Edit Pet
    </a>
    <a href="delete.php?id=<?= $pet['id'] ?>"
       class="btn btn-sm btn-outline-danger btn-delete"
       data-name="<?= htmlspecialchars($pet['name']) ?>">
      <i class="bi bi-trash"></i> Delete Pet
    </a>
  </div>
</div>

<!-- Health Records -->
<div class="page-header">
  <h5 class="mb-0"><i class="bi bi-journal-medical"></i> Health Records (<?= count($records) ?>)</h5>
  <a href="../records/add.php?pet_id=<?= $pet['id'] ?>" class="btn btn-success btn-sm">
    <i class="bi bi-plus-circle"></i> Add Record
  </a>
</div>

<?php if (empty($records)): ?>
  <div class="empty-state">
    <i class="bi bi-journal-x"></i>
    <p>No health records yet for <?= htmlspecialchars($pet['name']) ?>.</p>
    <a href="../records/add.php?pet_id=<?= $pet['id'] ?>" class="btn btn-success btn-sm">
      <i class="bi bi-plus-circle"></i> Add First Record
    </a>
  </div>
<?php else: ?>
  <div class="table-responsive">
    <table class="table table-hover align-middle">
      <thead>
        <tr>
          <th>#</th>
          <th>Type</th>
          <th>Date</th>
          <th>Description</th>
          <th>Vet</th>
          <th>Next Due</th>
          <th>Actions</th>
        </tr>
      </thead>
      <tbody>
        <?php foreach ($records as $i => $r):
          $typeKey = strtolower(str_replace(' ', '-', $r['record_type']));
        ?>
        <tr>
          <td class="text-muted small"><?= $i + 1 ?></td>
          <td><span class="record-badge type-<?= $typeKey ?>"><?= htmlspecialchars($r['record_type']) ?></span></td>
          <td><?= date('M d, Y', strtotime($r['record_date'])) ?></td>
          <td class="small"><?= htmlspecialchars($r['description'] ?: '—') ?></td>
          <td class="small"><?= htmlspecialchars($r['vet_name'] ?: '—') ?></td>
          <td>
            <?php if ($r['next_due']): ?>
              <span class="next-due-date small" data-date="<?= $r['next_due'] ?>">
                <?= date('M d, Y', strtotime($r['next_due'])) ?>
              </span>
            <?php else: ?>
              <span class="text-muted small">—</span>
            <?php endif; ?>
          </td>
          <td>
            <a href="../records/edit.php?id=<?= $r['id'] ?>&pet_id=<?= $pet['id'] ?>" class="btn btn-sm btn-outline-warning">
              <i class="bi bi-pencil"></i>
            </a>
            <a href="../records/delete.php?id=<?= $r['id'] ?>&pet_id=<?= $pet['id'] ?>"
               class="btn btn-sm btn-outline-danger btn-delete"
               data-name="this health record">
              <i class="bi bi-trash"></i>
            </a>
          </td>
        </tr>
        <?php endforeach; ?>
      </tbody>
    </table>
  </div>
<?php endif; ?>

<?php require_once $rootPath . 'includes/footer.php'; ?>
