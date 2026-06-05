<?php
require_once __DIR__ . '/includes/auth.php';
require_once __DIR__ . '/classes/Auth.php';

$err = null;
$timeout = !empty($_GET['timeout']);

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
  csrf_check();
  $email = trim($_POST['email'] ?? '');
  $pw    = $_POST['password'] ?? '';
  if (!filter_var($email, FILTER_VALIDATE_EMAIL) || $pw === '') {
    $err = 'Please enter a valid email and password.';
  } else {
    $u = Auth::attempt($email, $pw);
    if ($u) {
      if ($u->role === 'chef')  { header('Location: /uni-cafe/chef/'); exit; }
      if ($u->role === 'admin') { header('Location: /uni-cafe/admin/'); exit; }
      header('Location: /uni-cafe/'); exit;
    }
    $err = 'Invalid credentials, or your email is not verified.';
  }
}

$pageTitle = 'Login';
include __DIR__ . '/includes/header.php';
?>
<div class="auth">
  <div class="card card--lg">
    <h1 class="card__title">Welcome back</h1>
    <p class="card__lead">Sign in to your account.</p>

    <?php if ($timeout): ?>
      <div class="alert alert--warning">You were signed out for inactivity. Please sign in again.</div>
    <?php endif; ?>
    <?php if ($err): ?><div class="alert alert--error"><?= e($err) ?></div><?php endif; ?>

    <form method="post" class="form">
      <input type="hidden" name="csrf" value="<?= csrf_token() ?>">
      <div class="form__field">
        <label class="form__label">Email</label>
        <input class="form__input" type="email" name="email" required autofocus
               value="<?= e($_POST['email'] ?? '') ?>">
      </div>
      <div class="form__field">
        <label class="form__label">Password</label>
        <input class="form__input" type="password" name="password" required>
      </div>
      <button class="btn btn--primary btn--block">Sign in</button>
    </form>
    <div class="card__foot">
      <p class="muted">Demo accounts (password <code>password</code>):</p>
      <ul class="muted muted--list">
        <li>student@tsu.edu.ge</li><li>chef@tsu.edu.ge</li><li>admin@tsu.edu.ge</li>
      </ul>
      <p>No account? <a href="register.php">Sign up as a student</a></p>
    </div>
  </div>
</div>
<?php include __DIR__ . '/includes/footer.php'; ?>
