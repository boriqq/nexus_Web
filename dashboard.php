<?php
require_once __DIR__ . '/../config/database.php';
require_once __DIR__ . '/../views/header.php';

if (session_status() === PHP_SESSION_NONE) session_start();

if (empty($_SESSION['user'])) {
    header('Location: /public/auth/login.php');
    exit;
}
$user = $_SESSION['user'];
?>
<h1 class="mt-4">Welcome, <?= htmlspecialchars($user['username']) ?></h1>
<p>Registered: <?= htmlspecialchars($user['created_at']) ?></p>

<?php require_once __DIR__ . '/../views/footer.php'; ?>