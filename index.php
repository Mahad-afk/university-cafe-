<?php
require_once __DIR__ . '/includes/auth.php';
$pageTitle = 'Menu';
$cats  = db()->query("SELECT * FROM categories ORDER BY sort_order, name")->fetchAll();
$items = db()->query("SELECT * FROM menu_items WHERE is_available=1 ORDER BY category_id, name")->fetchAll();
$byCat = [];
foreach ($items as $i) $byCat[$i['category_id']][] = $i;
include __DIR__ . '/includes/header.php';
?>
<section class="hero">
  <h1 class="hero__title">გემრიელი ქართული კერძები TSU-ში.</h1>
  <p class="hero__lead">Skip the queue at the Tbilisi State University cafeteria. Top up your wallet, pre-order authentic Georgian dishes from your phone, and pick them up hot from the kitchen.</p>
  <div class="hero__actions">
    <?php if (!$u): ?>
      <a href="register.php" class="btn btn--primary">Create student account</a>
      <a href="login.php" class="btn btn--ghost">Login</a>
    <?php elseif ($u['role'] === 'student'): ?>
      <a href="wallet.php" class="btn btn--accent">Top up wallet</a>
      <a href="cart.php" class="btn btn--primary">View cart</a>
    <?php endif; ?>
  </div>
</section>

<?php foreach ($cats as $c):
  $list = $byCat[$c['id']] ?? [];
  if (!$list) continue; ?>
  <h2 class="section-title"><?= e($c['name']) ?></h2>
  <div class="menu__grid">
    <?php foreach ($list as $i): ?>
      <article class="menu__item">
        <span class="menu__emoji"><?= e($i['emoji']) ?></span>
        <h3 class="menu__name"><?= e($i['name']) ?></h3>
        <p class="menu__desc"><?= e($i['description']) ?></p>
        <div class="menu__row">
          <span class="menu__price"><?= money($i['price']) ?></span>
          <?php if ($u && $u['role'] === 'student'): ?>
            <button class="btn btn--primary btn--sm"
              data-add-to-cart
              data-id="<?= (int)$i['id'] ?>"
              data-name="<?= e($i['name']) ?>"
              data-price="<?= e($i['price']) ?>"
              data-emoji="<?= e($i['emoji']) ?>">Add</button>
          <?php else: ?>
            <a href="login.php" class="btn btn--ghost btn--sm">Login to order</a>
          <?php endif; ?>
        </div>
      </article>
    <?php endforeach; ?>
  </div>
<?php endforeach; ?>

<?php include __DIR__ . '/includes/footer.php'; ?>
