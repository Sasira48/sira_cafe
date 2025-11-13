<?php
require 'inc/header.php';
$products = get_products(true);
?>
<h1 class="text-2xl font-bold maroon-text mb-4">สินค้าทั้งหมด</h1>
<div class="grid grid-cols-1 sm:grid-cols-2 md:grid-cols-3 lg:grid-cols-4 gap-4">
<?php foreach($products as $p): ?>
  <div class="bg-white p-3 rounded shadow">
    <img src="/SIRA_Cafe/assets/uploads/<?= e($p['image']?:'placeholder.png') ?>" alt="" class="h-40 w-full object-cover mb-2">
    <h3 class="font-semibold"><?= e($p['title']) ?></h3>
    <p class="text-sm text-gray-600"><?= e($p['shop_name']) ?></p>
    <div class="flex justify-between items-center mt-2">
      <div class="text-lg font-bold"><?= number_format($p['price'],2) ?> ฿</div>
      <div class="space-x-2">
        <button onclick="openQuickView(<?= $p['id'] ?>)" class="px-2 py-1 border rounded text-sm">Quick</button>
        <a href="product.php?id=<?= $p['id'] ?>" class="px-2 py-1 bg-maroon text-white rounded text-sm">View</a>
      </div>
    </div>
  </div>
<?php endforeach; ?>
</div>
<?php require 'inc/footer.php'; ?>
