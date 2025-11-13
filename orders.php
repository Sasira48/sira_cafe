<?php
require 'inc/header.php';
$user = current_user(); if(!$user){ header('Location: login.php'); exit; }
$stmt = $pdo->prepare('SELECT * FROM orders WHERE user_id=? ORDER BY created_at DESC');
$stmt->execute([$user['id']]); $orders = $stmt->fetchAll(PDO::FETCH_ASSOC);
?>
<h2 class="text-xl font-bold">Order history</h2>
<?php foreach($orders as $o): ?>
  <div class="bg-white p-3 rounded mb-2">
    <div>Order #<?= e($o['id']) ?> - <?= e($o['status']) ?> - <?= e($o['created_at']) ?></div>
    <div>Total: <?= number_format($o['total'],2) ?> ฿</div>
  </div>
<?php endforeach; ?>
<?php require 'inc/footer.php'; ?>
