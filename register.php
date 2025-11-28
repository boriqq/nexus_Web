<?php
// public/auth/register.php
require_once __DIR__ . '/../../config/database.php';
require_once __DIR__ . '/../../views/header.php';

if (session_status() === PHP_SESSION_NONE) session_start();

$errors = [];
$old = ['username'=>'','email'=>''];

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $username = trim($_POST['username'] ?? '');
    $email = filter_var(trim($_POST['email'] ?? ''), FILTER_VALIDATE_EMAIL);
    $password = $_POST['password'] ?? '';
    $password_confirm = $_POST['password_confirm'] ?? '';

    $old['username'] = $username;
    $old['email'] = $_POST['email'] ?? '';

    if (!$username) $errors[] = 'Username is required.';
    if (!$email) $errors[] = 'A valid email is required.';
    if (strlen($password) < 6) $errors[] = 'Password must be at least 6 characters.';
    if ($password !== $password_confirm) $errors[] = 'Passwords do not match.';

    if (empty($errors)) {
        $pdo = getPDO();
        // check duplicate username or email
        $stmt = $pdo->prepare('SELECT id FROM users WHERE username = :u OR email = :e LIMIT 1');
        $stmt->execute([':u'=>$username, ':e'=>$email]);
        if ($stmt->fetch()) {
            $errors[] = 'Username or email already taken.';
        } else {
            $hash = password_hash($password, PASSWORD_DEFAULT);
            $ins = $pdo->prepare('INSERT INTO users (username, email, password) VALUES (:u,:e,:p)');
            $ins->execute([':u'=>$username, ':e'=>$email, ':p'=>$hash]);
            // auto-login after register
            $id = $pdo->lastInsertId();
            $userStmt = $pdo->prepare('SELECT id, username, email, created_at FROM users WHERE id = :id LIMIT 1');
            $userStmt->execute([':id'=>$id]);
            $_SESSION['user'] = $userStmt->fetch();
            header('Location: /public/dashboard.php');
            exit;
        }
    }
}
?>
<div class="card mt-4">
  <div class="card-body">
    <h3 class="card-title">Register</h3>
    <?php if (!empty($errors)): ?>
      <div class="alert alert-danger">
        <ul><?php foreach($errors as $e) echo '<li>'.htmlspecialchars($e).'</li>'; ?></ul>
      </div>
    <?php endif; ?>

    <form method="post" novalidate>
      <div class="mb-3">
        <label class="form-label">Username</label>
        <input name="username" class="form-control" required value="<?= htmlspecialchars($old['username']) ?>">
      </div>
      <div class="mb-3">
        <label class="form-label">Email</label>
        <input name="email" class="form-control" type="email" required value="<?= htmlspecialchars($old['email']) ?>">
      </div>
      <div class="mb-3">
        <label class="form-label">Password</label>
        <input name="password" class="form-control" type="password" required>
      </div>
      <div class="mb-3">
        <label class="form-label">Confirm Password</label>
        <input name="password_confirm" class="form-control" type="password" required>
      </div>
      <button class="btn btn-primary">Register</button>
      <a class="btn btn-link" href="/public/auth/login.php">Already have account?</a>
    </form>
  </div>
</div>

<?php require_once __DIR__ . '/../../views/footer.php'; ?>