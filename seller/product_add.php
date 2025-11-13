<?php
require_once __DIR__ . '/../inc/header.php';
$user = current_user(); if(!$user || $user['role']!=='seller'){ echo 'No access'; require '../inc/footer.php'; exit; }
$stmt=$pdo->prepare('SELECT * FROM sellers WHERE user_id=?'); $stmt->execute([$user['id']]); $seller = $stmt->fetch(PDO::FETCH_ASSOC);
if($_SERVER['REQUEST_METHOD']==='POST'){
  $title=$_POST['title']; $desc=$_POST['description']; $price=$_POST['price']; $stock=$_POST['stock'];
  $img = '';
  if(!empty($_FILES['image']['name'])){
    $t = time().'_'.basename($_FILES['image']['name']);
    move_uploaded_file($_FILES['image']['tmp_name'], __DIR__.'/../assets/uploads/'.$t);
    $img = $t;
  }
  $stmt=$pdo->prepare('INSERT INTO products (seller_id,title,description,price,stock,image,approved) VALUES (?,?,?,?,?,?,0)');
  $stmt->execute([$seller['id'],$title,$desc,$price,$stock,$img]);
  echo '<div class="p-2 bg-green-100">Product added (pending admin approval)</div>';
}
?>
<h2>Add Product</h2>
<form method="post" enctype="multipart/form-data" class="space-y-2">
  <input name="title" placeholder="Title" class="w-full p-2 border rounded" required>
  <textarea name="description" class="w-full p-2 border rounded" placeholder="Description"></textarea>
  <input name="price" type="number" step="0.01" placeholder="Price" class="w-full p-2 border rounded">
  <input name="stock" type="number" placeholder="Stock" class="w-full p-2 border rounded">
  <input type="file" name="image" class="w-full">
  <button class="px-3 py-1 bg-maroon text-white rounded">Add</button>
</form>
<?php require_once __DIR__ . '/../inc/footer.php'; ?>
