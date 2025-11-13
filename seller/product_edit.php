<?php
require_once __DIR__ . '/../inc/header.php';
$user = current_user(); if(!$user || $user['role']!=='seller'){ echo 'No access'; require '../inc/footer.php'; exit; }
$stmt=$pdo->prepare('SELECT * FROM sellers WHERE user_id=?'); $stmt->execute([$user['id']]); $seller = $stmt->fetch(PDO::FETCH_ASSOC);
$id = intval($_GET['id'] ?? 0);
$stmt=$pdo->prepare('SELECT * FROM products WHERE id=? AND seller_id=?'); $stmt->execute([$id,$seller['id']]); $p=$stmt->fetch(PDO::FETCH_ASSOC);
if(!$p){ echo 'Not found'; require '../inc/footer.php'; exit; }
if($_SERVER['REQUEST_METHOD']==='POST'){
  $title=$_POST['title']; $desc=$_POST['description']; $price=$_POST['price']; $stock=$_POST['stock'];
  $img = $p['image'];
  if(!empty($_FILES['image']['name'])){
    $t = time().'_'.basename($_FILES['image']['name']);
    move_uploaded_file($_FILES['image']['tmp_name'], __DIR__.'/../assets/uploads/'.$t);
    $img = $t;
  }
  $stmt=$pdo->prepare('UPDATE products SET title=?,description=?,price=?,stock=?,image=?,approved=0 WHERE id=?');
  $stmt->execute([$title,$desc,$price,$stock,$img,$id]);
  echo '<div class="p-2 bg-green-100">Updated (pending admin approval)</div>';
}
?>
<h2>Edit Product</h2>
<form method="post" enctype="multipart/form-data" class="space-y-2">
  <input name="title" value="<?= e($p['title']) ?>" class="w-full p-2 border rounded" required>
  <textarea name="description" class="w-full p-2 border rounded"><?= e($p['description']) ?></textarea>
  <input name="price" type="number" step="0.01" value="<?= e($p['price']) ?>" class="w-full p-2 border rounded">
  <input name="stock" type="number" value="<?= e($p['stock']) ?>" class="w-full p-2 border rounded">
  <input type="file" name="image" class="w-full">
  <button class="px-3 py-1 bg-maroon text-white rounded">Save</button>
</form>
<?php require_once __DIR__ . '/../inc/footer.php'; ?>
