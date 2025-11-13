<?php
require 'inc/config.php';
require 'inc/functions.php';
$id = intval($_GET['id'] ?? 0);
$stmt = $pdo->prepare('SELECT p.*, s.shop_name FROM products p JOIN sellers s ON p.seller_id=s.id WHERE p.id=?');
$stmt->execute([$id]); $p = $stmt->fetch(PDO::FETCH_ASSOC);
if(!$p){ echo '<div class="modal fixed inset-0 bg-black/50 flex items-center justify-center"><div class="bg-white p-4 rounded">Not found<button onclick="closeModal(this)">Close</button></div></div>'; exit; }
?>
<div class="modal fixed inset-0 bg-black/50 flex items-center justify-center">
  <div class="bg-white rounded p-4 max-w-xl w-full">
    <button class="float-right" onclick="closeModal(this)">✖</button>
    <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
      <div><img src="/SIRA_Cafe/assets/uploads/<?= e($p['image']?:'placeholder.png') ?>" class="w-full h-64 object-cover"></div>
      <div>
        <h2 class="text-xl font-bold"><?= e($p['title']) ?></h2>
        <p class="text-sm text-gray-600"><?= e($p['shop_name']) ?></p>
        <p class="mt-2"><?= nl2br(e($p['description'])) ?></p>
        <div class="mt-4 text-2xl font-bold"><?= number_format($p['price'],2) ?> ฿</div>
        <form method="post" action="/SIRA_Cafe/cart_add.php" class="mt-3">
          <input type="hidden" name="product_id" value="<?= $p['id'] ?>">
          <input type="number" name="qty" value="1" min="1" class="w-24 p-1 border rounded">
          <button class="px-3 py-1 bg-maroon text-white rounded">Add to cart</button>
        </form>
      </div>
    </div>
  </div>
</div>
