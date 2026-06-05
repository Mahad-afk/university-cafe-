<?php
require_once __DIR__ . '/includes/auth.php';
$u = require_role('student');
$slots = db()->query("SELECT s.*, (SELECT COUNT(*) FROM orders o WHERE o.slot_id=s.id AND DATE(o.created_at)=CURDATE() AND o.status!='cancelled') AS booked FROM pickup_slots s ORDER BY slot_time")->fetchAll();
$pageTitle = 'Cart & Checkout';
include __DIR__ . '/includes/header.php';
?>
<h1>Your cart</h1>
<div class="cart-list" id="cart-list"></div>

<div class="card card-lg mt" id="checkout-form">
  <div class="flex between center mb"><h2 style="margin:0">Checkout</h2><div>Total: <strong id="cart-total">0.00 ₾</strong></div></div>
  <p class="muted">Wallet balance: <strong><?= money($u['wallet_balance']) ?></strong> · Need more? <a href="wallet.php">Top up</a></p>

  <form method="post" action="api/place_order.php" onsubmit="document.getElementById('cart-json').value = localStorage.getItem('uniCafeCart') || '[]';">
    <input type="hidden" name="csrf" value="<?= csrf_token() ?>">
    <input type="hidden" name="cart" id="cart-json" value="[]">

    <label class="mt"><strong>Pick a pickup time</strong></label>
    <div class="slot-grid">
      <?php foreach ($slots as $s):
        $full = $s['booked'] >= $s['capacity']; ?>
        <label>
          <input type="radio" name="slot_id" value="<?= (int)$s['id'] ?>" <?= $full?'disabled':'' ?> required>
          <div class="slot" style="<?= $full?'opacity:.4':'' ?>">
            <?= date('g:i a', strtotime($s['slot_time'])) ?>
            <div class="muted" style="font-size:11px"><?= $full?'Full':($s['capacity']-$s['booked']).' left' ?></div>
          </div>
        </label>
      <?php endforeach; ?>
    </div>

    <div class="form mt">
      <div><label>Notes for the kitchen (optional)</label>
        <input name="notes" maxlength="200" placeholder="e.g. no onions">
      </div>
    </div>

    <button class="btn btn-primary btn-block mt">Place order & pay from wallet</button>
  </form>
</div>

<script>window.cartHelpers.render();</script>
<?php include __DIR__ . '/includes/footer.php'; ?>
