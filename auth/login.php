<?php
session_start();
require_once '../config.php';
require_once '../includes/flash.php';

if (isset($_SESSION['user_id'])) {
    header('Location: ../index.php'); exit();
}

$error = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $email    = trim($_POST['email']    ?? '');
    $password = $_POST['password'] ?? '';

    if (empty($email) || empty($password)) {
        $error = 'Please enter both email and password.';
    } else {
        $stmt = $pdo->prepare("SELECT * FROM users WHERE email = :email LIMIT 1");
        $stmt->execute([':email' => $email]);
        $user = $stmt->fetch();

        if ($user && password_verify($password, $user['password'])) {
            $_SESSION['user_id']   = $user['id'];
            $_SESSION['full_name'] = $user['full_name'];
            $_SESSION['email']     = $user['email'];
            $_SESSION['role']      = $user['role'];
            setFlash('Welcome back, ' . $user['full_name'] . '!', 'success');
            header('Location: ../index.php'); exit();
        } else {
            $error = 'Invalid email or password.';
        }
    }
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>Login — <?= APP_NAME ?></title>
  <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css">
  <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.10.5/font/bootstrap-icons.css">
  <link rel="stylesheet" href="../assets/css/style.css">
</head>
<body>
<div class="auth-wrapper">
  <div class="auth-card">

    <div class="auth-logo">🐾</div>
    <h2><?= APP_NAME ?></h2>
    <p class="auth-sub">Sign in to manage your pet's health records</p>

    <?php if (!empty($error)): ?>
      <div class="alert alert-danger small">
        <i class="bi bi-x-circle-fill me-1"></i> <?= htmlspecialchars($error) ?>
      </div>
    <?php endif; ?>

    <?php showFlash(); ?>

    <form method="post" novalidate>

      <div class="mb-3">
        <label class="form-label">Email Address</label>
        <div class="input-group">
          <span class="input-group-text"><i class="bi bi-envelope"></i></span>
          <input type="email" name="email" class="form-control"
                 value="<?= htmlspecialchars($_POST['email'] ?? '') ?>"
                 placeholder="you@email.com" required autofocus>
        </div>
      </div>

      <div class="mb-4">
        <label class="form-label">Password</label>
        <div class="input-group">
          <span class="input-group-text"><i class="bi bi-lock"></i></span>
          <input type="password" name="password" id="password" class="form-control"
                 placeholder="Your password" required>
          <button type="button" class="btn btn-outline-secondary toggle-password" data-target="#password">
            <i class="bi bi-eye"></i>
          </button>
        </div>
      </div>

      <button type="submit" class="btn btn-success w-100 py-2 fw-semibold">
        <i class="bi bi-box-arrow-in-right"></i> Log In
      </button>
    </form>

    <div class="auth-divider">or</div>

    <p class="text-center small mb-0">
      Don't have an account?
      <a href="register.php" class="text-success fw-semibold">Register here</a>
    </p>

    <div class="mt-3 p-2 rounded small bg-light text-muted text-center">
      <strong>Demo:</strong> admin@pethealth.com / password
    </div>

  </div>
</div>
<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
<script src="../assets/js/main.js"></script>
</body>
</html>
