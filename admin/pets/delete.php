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

// Delete (health_records removed automatically via CASCADE)
$del = $pdo->prepare("DELETE FROM pets WHERE id = :id");
$del->execute([':id' => $id]);

setFlash("{$pet['name']} and all health records have been deleted.", 'success');
header("Location: {$rootPath}index.php");
exit();
?>
