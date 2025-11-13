<?php
require_once __DIR__ . '/../inc/header.php';
$user = current_user(); if(!$user || $user['role']!=='admin'){ echo 'No access'; require '../inc/footer.php'; exit; }
// users
$users = $pdo->query('SELECT * FROM users')->fetchAll(PDO::FETCH_ASSOC);
// products pending
$products = $pdo->query('SELECT p.*, s.shop_name FROM products p JOIN sellers s ON p.seller_id=s.id WHERE p.approved=0')->fetchAll(PDO::FETCH_ASSOC);
?>
<h2 class="text-xl font-bold">Admin Dashboard</h2>
<h3 class="mt-4">Users</h3>
<table class="w-full bg-white"><tbody>
<?php foreach($users as $u): ?><tr class="border-b"><td><?= e($u['id']) ?></td><td><?= e($u['name']) ?></td><td><?= e($u['email']) ?></td><td><?= e($u['role']) ?></td></tr><?php endforeach; ?>
</tbody></table>

<h3 class="mt-4">Products to approve</h3>
<?php foreach($products as $p): ?>
  <div class="bg-white p-2 rounded mb-2">
    <img src="/SIRA_Cafe/assets/uploads/<?= e($p['image']?:'placeholder.png') ?>" class="h-32 object-cover float-left mr-3">
    <div><strong><?= e($p['title']) ?></strong> by <?= e($p['shop_name']) ?></div>
    <div class="mt-2">
      <a href="product_approve.php?id=<?= $p['id'] ?>&act=approve" class="px-2 py-1 bg-green-200 rounded">Approve</a>
      <a href="product_approve.php?id=<?= $p['id'] ?>&act=reject" class="px-2 py-1 bg-red-200 rounded">Reject</a>
    </div>
  </div>
<?php endforeach; ?>

<?php require_once __DIR__ . '/../inc/footer.php'; ?>
