<?php
require_once __DIR__ . '/includes/auth.php';
require_once __DIR__ . '/classes/Auth.php';

$ok = false;
if (!empty($_GET['token'])) {
  $ok = Auth::verifyEmail((string)$_GET['token']);
}
$pageTitle = 'Verify email';
include __DIR__ . '/includes/header.php';
?>
<div class="auth">
  <div class="card card--lg">
    <?php if ($ok): ?>
      <h1 class="card__title">Email verified ✅</h1>
      <p class="card__lead">Your account is now active. You can sign in.</p>
      <a class="btn btn--primary" href="login.php">Go to sign-in</a>
    <?php else: ?>
      <h1 class="card__title">Verification failed</h1>
      <p class="card__lead">This link is invalid or has already been used.</p>
      <a class="btn btn--ghost" href="register.php">Back to sign-up</a>
    <?php endif; ?>
  </div>
</div>
<?php include __DIR__ . '/includes/footer.php'; ?>
