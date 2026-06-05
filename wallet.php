<?php
require_once __DIR__ . '/includes/auth.php';
$u = require_role('student');
$msg = null;
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
  csrf_check();
  $amount = (float) ($_POST['amount'] ?? 0);
  if ($amount < 1 || $amount > 500) {
    $msg = ['error', 'Top-up must be between 1 ₾ and 500 ₾.'];
  } else {
    $pdo = db();
    $pdo->beginTransaction();
    $pdo->prepare("UPDATE users SET wallet_balance = wallet_balance + ? WHERE id = ?")->execute([$amount, $u['id']]);
    $pdo->prepare("INSERT INTO wallet_transactions (user_id, amount, kind, note) VALUES (?,?,?,?)")
        ->execute([$u['id'], $amount, 'topup', 'Card top-up (simulated)']);
    $pdo->commit();
    $msg = ['success', 'Added ' . money($amount) . ' to your wallet.'];
    $u = current_user(); // refresh
  }
}
$txns = db()->prepare("SELECT * FROM wallet_transactions WHERE user_id=? ORDER BY created_at DESC LIMIT 20");
$txns->execute([$u['id']]);
$txns = $txns->fetchAll();
$pageTitle = 'Wallet';
include __DIR__ . '/includes/header.php';
?>
<h1>Wallet</h1>
<?php if ($msg): ?><div class="alert alert-<?= $msg[0] ?>"><?= e($msg[1]) ?></div><?php endif; ?>

<div class="stats">
  <div class="stat"><div class="label">Current balance</div><div class="value"><?= money($u['wallet_balance']) ?></div></div>
  <div class="stat"><div class="label">Last 20 transactions</div><div class="value"><?= count($txns) ?></div></div>
</div>

<div class="card card-lg mb">
  <h2 style="margin-top:0">Top up your wallet</h2>
  <form method="post" id="topup-form">
    <input type="hidden" name="csrf" value="<?= csrf_token() ?>">
    <div class="amount-grid">
      <?php foreach ([5,10,20,50] as $a): ?>
        <button type="button" onclick="document.getElementById('amount').value=<?= $a ?>;this.parentNode.querySelectorAll('button').forEach(b=>b.classList.remove('active'));this.classList.add('active')"><?= money($a) ?></button>
      <?php endforeach; ?>
    </div>
    <div class="form">
      <div><label>Custom amount</label><input type="number" min="1" max="500" step="0.01" name="amount" id="amount" required></div>
      <button class="btn btn-accent">Add to wallet</button>
    </div>
    <p class="muted mt" style="font-size:13px">💳 This is a demo top-up. Hook up a real payment processor (Stripe, etc.) in <code>wallet.php</code>.</p>
  </form>
</div>

<h2>Transaction history</h2>
<?php if (!$txns): ?>
  <div class="empty">No transactions yet.</div>
<?php else: ?>
  <table class="table">
    <thead><tr><th>Date</th><th>Type</th><th>Note</th><th style="text-align:right">Amount</th></tr></thead>
    <tbody>
      <?php foreach ($txns as $t): ?>
        <tr>
          <td><?= e(date('M j, Y g:i a', strtotime($t['created_at']))) ?></td>
          <td><span class="pill pill-<?= $t['kind']==='topup'?'ready':($t['kind']==='spend'?'cancelled':'preparing') ?>"><?= e($t['kind']) ?></span></td>
          <td><?= e($t['note']) ?></td>
          <td style="text-align:right;font-weight:600;color:<?= $t['kind']==='topup'?'#1c6b3b':'#8a1c1c' ?>">
            <?= $t['kind']==='topup'?'+':'−' ?><?= money(abs($t['amount'])) ?>
          </td>
        </tr>
      <?php endforeach; ?>
    </tbody>
  </table>
<?php endif; ?>
<?php include __DIR__ . '/includes/footer.php'; ?>
