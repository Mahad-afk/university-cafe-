<?php
require_once __DIR__ . '/includes/auth.php';
require_once __DIR__ . '/classes/Auth.php';

$errors = []; $verifyLink = null;

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
  csrf_check();
  $name  = $_POST['name'] ?? '';
  $email = $_POST['email'] ?? '';
  $pw    = $_POST['password'] ?? '';
  $res = Auth::register($name, $email, $pw);
  if (!empty($res['errors'])) {
    $errors = $res['errors'];
  } else {
    // We don't send real emails in the demo — surface the verification link.
    $verifyLink = '/uni-cafe/verify.php?token=' . urlencode($res['token']);
  }
}
$pageTitle = 'Sign up';
include __DIR__ . '/includes/header.php';
?>
<div class="auth">
  <div class="card card--lg">
    <h1 class="card__title">Create your student account</h1>
    <p class="card__lead">Email verification is required before you can sign in.</p>

    <?php if ($verifyLink): ?>
      <div class="alert alert--success">
        <strong>Account created.</strong> To finish registration, open the link below to verify your email:
        <div class="alert__action"><a class="btn btn--primary btn--sm" href="<?= e($verifyLink) ?>">Verify email</a></div>
        <p class="alert__hint">(In a real deployment this link would be emailed to you.)</p>
      </div>
    <?php else: ?>
      <?php foreach ($errors as $err): ?>
        <div class="alert alert--error"><?= e($err) ?></div>
      <?php endforeach; ?>
      <form method="post" class="form">
        <input type="hidden" name="csrf" value="<?= csrf_token() ?>">
        <div class="form__field">
          <label class="form__label">Full name</label>
          <input class="form__input" name="name" required maxlength="120"
                 value="<?= e($_POST['name'] ?? '') ?>">
        </div>
        <div class="form__field">
          <label class="form__label">Email</label>
          <input class="form__input" type="email" name="email" required maxlength="190"
                 value="<?= e($_POST['email'] ?? '') ?>">
        </div>
        <div class="form__field">
          <label class="form__label">Password</label>
          <input class="form__input" type="password" name="password" required minlength="8" maxlength="200">
          <p class="form__hint">At least 8 characters.</p>
        </div>
        <button class="btn btn--primary btn--block">Create account</button>
      </form>
      <p class="card__foot">Already have an account? <a href="login.php">Sign in</a></p>
    <?php endif; ?>
  </div>
</div>
<?php include __DIR__ . '/includes/footer.php'; ?>
