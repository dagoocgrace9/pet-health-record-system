<?php
// =============================================
// Auth Guard — include at top of protected pages
// =============================================
if (session_status() === PHP_SESSION_NONE) session_start();

if (!isset($_SESSION['user_id'])) {
    $_SESSION['flash'] = ['type' => 'warning', 'message' => 'Please log in to access that page.'];
    header('Location: ' . str_repeat('../', $depth ?? 1) . 'auth/login.php');
    exit();
}
?>
