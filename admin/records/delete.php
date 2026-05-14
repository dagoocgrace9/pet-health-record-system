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

// Verify ownership
$stmt = $pdo->prepare("
    SELECT hr.id, p.user_id FROM health_records hr
    JOIN pets p ON p.id = hr.pet_id
    WHERE hr.id = :id AND hr.pet_id = :pet_id
");
$stmt->execute([':id' => $id, ':pet_id' => $pet_id]);
$record = $stmt->fetch();

if (!$record || (!$isAdmin && $record['user_id'] != $uid)) {
    setFlash('Record not found or access denied.', 'danger');
    header("Location: {$rootPath}index.php"); exit();
}

$del = $pdo->prepare("DELETE FROM health_records WHERE id = :id");
$del->execute([':id' => $id]);

setFlash('Health record deleted successfully.', 'success');
header("Location: ../pets/view.php?id=$pet_id");
exit();
?>
