<?php
// public/auth/login.php
require_once __DIR__ . '/../../config/database.php';
require_once __DIR__ . '/../../views/header.php';

if (session_status() === PHP_SESSION_NONE) session_start();

$errors = [];
$old = ['username'=>''];

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $identifier = trim($_POST['identifier'] ?? ''); // username or email
    $password = $_POST['password'] ?? '';
    $old['identifier'] = $identifier;

    if (!$identifier) $errors[] = 'Username or email required.';
    if (!$password) $errors[] = 'Password required.';

    if (empty($errors)) {
        $pdo = getPDO();
        $stmt = $pdo->prepare('SELECT id, username, email, password, created_at FROM users WHERE username = :i OR email = :i LIMIT 1');
        $stmt->execute([':i'=>$identifier]);
        $user = $stmt->fetch();
        if (!$user || !password_verify($password, $user['password'])) {
            $errors[] = 'Invalid credentials.';
        } else {
            // success
            unset($user['password']);
            $_SESSION['user'] = $user;
            header('Location: /public/dashboard.php');
            exit;
        }
    }
}
?>
<div class="card mt-4">
  <div class="card-body">
    <h3 class="card-title">Login</h3>
    <?php if (!empty($errors)): ?>
      <div class="alert alert-danger">
        <ul><?php foreach($errors as $e) echo '<li>'.htmlspecialchars($e).'</li>'; ?></ul>
      </div>
    <?php endif; ?>

    <form method="post" novalidate>
      <div class="mb-3">
        <label class="form-label">Username or Email</label>
        <input name="identifier" class="form-control" required value="<?= htmlspecialchars($old['identifier']) ?>">
      </div>
      <div class="mb-3">
        <label class="form-label">Password</label>
        <input name="password" class="form-control" type="password" required>
      </div>
      <button class="btn btn-primary">Login</button>
      <a class="btn btn-link" href="/public/auth/register.php">Create account</a>
    </form>
  </div>
</div>

<?php require_once __DIR__ . '/../../views/footer.php'; ?>