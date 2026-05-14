<?php
if (session_status() === PHP_SESSION_NONE) session_start();

function setFlash(string $message, string $type = 'success'): void {
    $_SESSION['flash'] = ['message' => $message, 'type' => $type];
}

function showFlash(): void {
    if (!isset($_SESSION['flash'])) return;
    $f = $_SESSION['flash'];
    unset($_SESSION['flash']);
    $icon = match($f['type']) {
        'success' => 'check-circle-fill',
        'danger'  => 'x-circle-fill',
        'warning' => 'exclamation-triangle-fill',
        default   => 'info-circle-fill',
    };
    echo "<div class='alert alert-{$f['type']} alert-dismissible fade show d-flex align-items-center gap-2' role='alert'>
            <i class='bi bi-{$icon}'></i>
            <span>" . htmlspecialchars($f['message']) . "</span>
            <button type='button' class='btn-close ms-auto' data-bs-dismiss='alert'></button>
          </div>";
}
?>
