<?php
if (session_status() === PHP_SESSION_NONE) session_start();
require_once $rootPath . 'includes/flash.php';
$appName = APP_NAME ?? 'Pet Health Records';
?>
<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title><?= isset($pageTitle) ? htmlspecialchars($pageTitle) . ' — ' : '' ?><?= $appName ?></title>
  <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css">
  <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.10.5/font/bootstrap-icons.css">
  <link rel="stylesheet" href="<?= $rootPath ?>assets/css/style.css">
</head>
<body>

<nav class="navbar navbar-expand-lg navbar-dark bg-success shadow-sm">
  <div class="container-fluid px-4">
    <a class="navbar-brand fw-bold" href="<?= $rootPath ?>index.php">
      🐾 <?= $appName ?>
    </a>
    <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#navMenu">
      <span class="navbar-toggler-icon"></span>
    </button>
    <div class="collapse navbar-collapse" id="navMenu">
      <?php if (isset($_SESSION['user_id'])): ?>
      <ul class="navbar-nav me-auto">
        <li class="nav-item">
          <a class="nav-link <?= basename($_SERVER['PHP_SELF']) === 'index.php' && strpos($_SERVER['PHP_SELF'], 'admin') === false ? 'active' : '' ?>"
             href="<?= $rootPath ?>index.php">
            <i class="bi bi-house"></i> Dashboard
          </a>
        </li>
        <li class="nav-item">
          <a class="nav-link" href="<?= $rootPath ?>admin/pets/add.php">
            <i class="bi bi-plus-circle"></i> Add Pet
          </a>
        </li>
      </ul>
      <ul class="navbar-nav ms-auto align-items-center gap-2">
        <li class="nav-item">
          <span class="navbar-text text-white-50 small">
            <i class="bi bi-person-circle"></i>
            <?= htmlspecialchars($_SESSION['full_name'] ?? 'User') ?>
            <?php if (($_SESSION['role'] ?? '') === 'admin'): ?>
              <span class="badge bg-warning text-dark ms-1">Admin</span>
            <?php endif; ?>
          </span>
        </li>
        <li class="nav-item">
          <a class="nav-link text-white-50" href="<?= $rootPath ?>auth/logout.php">
            <i class="bi bi-box-arrow-right"></i> Logout
          </a>
        </li>
      </ul>
      <?php else: ?>
      <ul class="navbar-nav ms-auto">
        <li class="nav-item">
          <a class="nav-link" href="<?= $rootPath ?>auth/login.php"><i class="bi bi-box-arrow-in-right"></i> Login</a>
        </li>
        <li class="nav-item">
          <a class="nav-link" href="<?= $rootPath ?>auth/register.php"><i class="bi bi-person-plus"></i> Register</a>
        </li>
      </ul>
      <?php endif; ?>
    </div>
  </div>
</nav>

<div class="container-fluid px-4 py-4">
  <?php showFlash(); ?>
