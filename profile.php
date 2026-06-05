<?php
require_once __DIR__ . '/includes/auth.php';
require_once __DIR__ . '/classes/Auth.php';
require_once __DIR__ . '/classes/FileUploader.php';

$user = Auth::requireRole('student');
$flash = null; $err = null;

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
  csrf_check();
  $res = FileUploader::handle($_FILES['file'] ?? [], $user->id);
  if ($res['ok']) $flash = 'File uploaded successfully.';
  else            $err   = $res['error'];
}

$files = FileUploader::filesForUser($user->id);
$pageTitle = 'Profile';
include __DIR__ . '/includes/header.php';
?>
<section class="card card--lg">
  <h1 class="card__title">Your profile</h1>
  <dl class="profile">
    <div class="profile__row"><dt>Name</dt><dd><?= e($user->name) ?></dd></div>
    <div class="profile__row"><dt>Email</dt><dd><?= e($user->email) ?></dd></div>
    <div class="profile__row"><dt>Role</dt><dd><?= e($user->role) ?></dd></div>
    <div class="profile__row"><dt>Wallet</dt><dd><?= money($user->wallet_balance) ?></dd></div>
  </dl>
</section>

<section class="card card--lg mt">
  <h2 class="card__title">Upload a document</h2>
  <p class="card__lead">Upload a student ID, dietary note, or receipt photo. Allowed: JPG, PNG, WEBP, GIF, PDF, up to 2 MB.</p>

  <?php if ($flash): ?><div class="alert alert--success"><?= e($flash) ?></div><?php endif; ?>
  <?php if ($err):   ?><div class="alert alert--error"><?= e($err) ?></div><?php endif; ?>

  <form method="post" enctype="multipart/form-data" class="form">
    <input type="hidden" name="csrf" value="<?= csrf_token() ?>">
    <input type="hidden" name="MAX_FILE_SIZE" value="<?= UPLOAD_MAX_BYTES ?>">
    <div class="form__field">
      <label class="form__label">File</label>
      <input class="form__input" type="file" name="file" required
             accept=".jpg,.jpeg,.png,.webp,.gif,.pdf">
    </div>
    <button class="btn btn--primary">Upload</button>
  </form>
</section>

<section class="card card--lg mt">
  <h2 class="card__title">Your files</h2>
  <?php if (!$files): ?>
    <p class="muted">No files uploaded yet.</p>
  <?php else: ?>
    <ul class="file-list">
      <?php foreach ($files as $f): ?>
        <li class="file-list__item">
          <a class="file-list__link" href="/uni-cafe/uploads/<?= e($f['stored_name']) ?>" target="_blank">
            <?= e($f['original_name']) ?>
          </a>
          <span class="file-list__meta">
            <?= e($f['mime_type']) ?> · <?= number_format($f['size_bytes']/1024, 1) ?> KB ·
            <?= e($f['uploaded_at']) ?>
          </span>
        </li>
      <?php endforeach; ?>
    </ul>
  <?php endif; ?>
</section>
<?php include __DIR__ . '/includes/footer.php'; ?>
