<?php
require_once __DIR__ . '/includes/auth.php';
$u = require_role('student');

// Student can mark "picked up" themselves once it's ready
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
  csrf_check();
  $oid = (int)($_POST['order_id'] ?? 0);
  $stmt = db()->prepare("UPDATE orders SET status='picked_up' WHERE id=? AND user_id=? AND status='ready'");
  $stmt->execute([$oid, $u['id']]);
}

$stmt = db()->prepare("
  SELECT o.*, s.slot_time
  FROM orders o LEFT JOIN pickup_slots s ON s.id=o.slot_id
  WHERE o.user_id=? ORDER BY o.created_at DESC");
$stmt->execute([$u['id']]);
$orders = $stmt->fetchAll();

$itemsStmt = db()->prepare("SELECT oi.*, m.name, m.emoji FROM order_items oi JOIN menu_items m ON m.id=oi.menu_item_id WHERE oi.order_id=?");
$pageTitle = 'My Orders';
include __DIR__ . '/includes/header.php';
?>
<h1>My Orders</h1>
<?php if (isset($_GET['placed'])): ?>
  <div class="alert alert-success">🎉 Order #<?= (int)$_GET['placed'] ?> placed! We'll start preparing it shortly.</div>
<?php endif; ?>

<?php if (!$orders): ?>
  <div class="empty">No orders yet. <a href="/uni-cafe/">Browse the menu</a>.</div>
<?php else: ?>
  <div style="display:grid;gap:14px">
    <?php foreach ($orders as $o):
      $itemsStmt->execute([$o['id']]); $items = $itemsStmt->fetchAll(); ?>
      <div class="card">
        <div class="flex between center mb" style="flex-wrap:wrap;gap:10px">
          <div>
            <strong>Order #<?= $o['id'] ?></strong>
            <span class="pill pill-<?= $o['status'] ?>" style="margin-left:8px"><?= str_replace('_',' ',$o['status']) ?></span>
            <div class="muted" style="font-size:13px">
              Placed <?= date('M j, g:i a', strtotime($o['created_at'])) ?>
              <?php if ($o['slot_time']): ?> · Pickup <?= date('g:i a', strtotime($o['slot_time'])) ?><?php endif; ?>
            </div>
          </div>
          <div style="text-align:right">
            <div style="font-size:18px;font-weight:700"><?= money($o['total']) ?></div>
            <?php if ($o['status']==='ready'): ?>
              <form method="post" style="margin-top:6px">
                <input type="hidden" name="csrf" value="<?= csrf_token() ?>">
                <input type="hidden" name="order_id" value="<?= $o['id'] ?>">
                <button class="btn btn-accent btn-sm">✓ Picked up</button>
              </form>
            <?php endif; ?>
          </div>
        </div>
        <div class="muted" style="font-size:14px">
          <?php foreach ($items as $it): ?>
            <span style="margin-right:14px"><?= e($it['emoji']) ?> <?= e($it['name']) ?> × <?= (int)$it['qty'] ?></span>
          <?php endforeach; ?>
        </div>
        <?php if ($o['notes']): ?><div class="muted mt" style="font-size:13px">Note: <em><?= e($o['notes']) ?></em></div><?php endif; ?>
      </div>
    <?php endforeach; ?>
  </div>
<?php endif; ?>
<?php include __DIR__ . '/includes/footer.php'; ?>
