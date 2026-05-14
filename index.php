<?php
$depth    = 0;
$rootPath = '';
require_once 'config.php';
require_once 'includes/auth_check.php';
require_once 'includes/flash.php';

$pageTitle = 'Dashboard';
$uid       = $_SESSION['user_id'];
$isAdmin   = $_SESSION['role'] === 'admin';

// Fetch pets (admin sees all, user sees own)
if ($isAdmin) {
    $stmt = $pdo->query("
        SELECT p.*, u.full_name AS user_name, COUNT(hr.id) AS record_count
        FROM pets p
        LEFT JOIN users u ON u.id = p.user_id
        LEFT JOIN health_records hr ON hr.pet_id = p.id
        GROUP BY p.id ORDER BY p.created_at DESC
    ");
} else {
    $stmt = $pdo->prepare("
        SELECT p.*, COUNT(hr.id) AS record_count
        FROM pets p
        LEFT JOIN health_records hr ON hr.pet_id = p.id
        WHERE p.user_id = :uid
        GROUP BY p.id ORDER BY p.created_at DESC
    ");
    $stmt->execute([':uid' => $uid]);
}
$pets = $stmt->fetchAll();

// Stats
$totalPets    = count($pets);
$totalRecords = $isAdmin
    ? $pdo->query("SELECT COUNT(*) FROM health_records")->fetchColumn()
    : $pdo->prepare("SELECT COUNT(*) FROM health_records hr JOIN pets p ON p.id=hr.pet_id WHERE p.user_id=?") && 0;

if (!$isAdmin) {
    $s = $pdo->prepare("SELECT COUNT(*) FROM health_records hr JOIN pets p ON p.id=hr.pet_id WHERE p.user_id=?");
    $s->execute([$uid]);
    $totalRecords = $s->fetchColumn();
}

$dueQuery = $isAdmin
    ? "SELECT COUNT(*) FROM health_records WHERE next_due IS NOT NULL AND next_due BETWEEN CURDATE() AND DATE_ADD(CURDATE(), INTERVAL 7 DAY)"
    : "SELECT COUNT(*) FROM health_records hr JOIN pets p ON p.id=hr.pet_id WHERE p.user_id=$uid AND hr.next_due IS NOT NULL AND hr.next_due BETWEEN CURDATE() AND DATE_ADD(CURDATE(), INTERVAL 7 DAY)";
$upcomingDue = $pdo->query($dueQuery)->fetchColumn();

require_once 'includes/header.php';
?>

<!-- Page header -->
<div class="page-header">
  <h2><i class="bi bi-grid-1x2"></i> Dashboard</h2>
  <a href="admin/pets/add.php" class="btn btn-success">
    <i class="bi bi-plus-circle"></i> Add Pet
  </a>
</div>

<!-- Stats -->
<div class="row g-3 mb-4">
  <div class="col-6 col-md-4">
    <div class="stat-box">
      <div class="stat-num"><?= $totalPets ?></div>
      <div class="stat-label"><i class="bi bi-heart-fill text-danger"></i> Total Pets</div>
    </div>
  </div>
  <div class="col-6 col-md-4">
    <div class="stat-box">
      <div class="stat-num"><?= $totalRecords ?></div>
      <div class="stat-label"><i class="bi bi-journal-medical"></i> Health Records</div>
    </div>
  </div>
  <div class="col-6 col-md-4">
    <div class="stat-box">
      <div class="stat-num <?= $upcomingDue > 0 ? 'due-soon' : '' ?>"><?= $upcomingDue ?></div>
      <div class="stat-label"><i class="bi bi-calendar-event"></i> Due This Week</div>
    </div>
  </div>
</div>

<!-- Pet grid -->
<?php if (empty($pets)): ?>
<div class="empty-state">
  <i class="bi bi-emoji-smile"></i>
  <p class="fs-5 fw-semibold">No pets added yet.</p>
  <a href="admin/pets/add.php" class="btn btn-success mt-2">
    <i class="bi bi-plus-circle"></i> Add Your First Pet
  </a>
</div>
<?php else: ?>
<div class="row g-3">
  <?php foreach ($pets as $pet):
    $sp = strtolower($pet['species']);
    $spClass = in_array($sp, ['dog','cat','bird','rabbit']) ? "species-$sp" : 'species-other';
  ?>
  <div class="col-sm-6 col-xl-4">
    <div class="card pet-card h-100">
      <div class="card-header d-flex justify-content-between align-items-center">
        <span><i class="bi bi-heart-fill text-danger me-1"></i> <?= htmlspecialchars($pet['name']) ?></span>
        <span class="species-badge <?= $spClass ?>"><?= htmlspecialchars($pet['species']) ?></span>
      </div>
      <div class="card-body py-2">
        <p class="mb-1 small text-muted">
          <i class="bi bi-scissors"></i> <?= htmlspecialchars($pet['breed'] ?: '—') ?>
          &nbsp;|&nbsp;
          <i class="bi bi-gender-ambiguous"></i> <?= htmlspecialchars($pet['gender'] ?: '—') ?>
          &nbsp;|&nbsp; <?= $pet['age'] !== null ? $pet['age'] . ' yr(s)' : '—' ?>
        </p>
        <p class="mb-1 small">
          <i class="bi bi-person"></i> <strong><?= htmlspecialchars($pet['owner_name']) ?></strong>
        </p>
        <?php if (!empty($pet['owner_phone'])): ?>
          <p class="mb-1 small text-muted"><i class="bi bi-telephone"></i> <?= htmlspecialchars($pet['owner_phone']) ?></p>
        <?php endif; ?>
        <?php if ($isAdmin && !empty($pet['user_name'])): ?>
          <p class="mb-1 small text-muted"><i class="bi bi-shield-lock"></i> by <?= htmlspecialchars($pet['user_name']) ?></p>
        <?php endif; ?>
        <span class="badge bg-secondary mt-1">
          <i class="bi bi-journal"></i> <?= $pet['record_count'] ?> record(s)
        </span>
      </div>
      <div class="card-footer bg-transparent d-flex gap-2 pt-2">
        <a href="admin/pets/view.php?id=<?= $pet['id'] ?>" class="btn btn-sm btn-outline-success flex-fill">
          <i class="bi bi-eye"></i> View
        </a>
        <a href="admin/pets/edit.php?id=<?= $pet['id'] ?>" class="btn btn-sm btn-outline-warning flex-fill">
          <i class="bi bi-pencil"></i> Edit
        </a>
        <a href="admin/pets/delete.php?id=<?= $pet['id'] ?>"
           class="btn btn-sm btn-outline-danger flex-fill btn-delete"
           data-name="<?= htmlspecialchars($pet['name']) ?>">
          <i class="bi bi-trash"></i>
        </a>
      </div>
    </div>
  </div>
  <?php endforeach; ?>
</div>
<?php endif; ?>

<?php require_once 'includes/footer.php'; ?>
