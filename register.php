<?php
require 'inc/header.php';
if($_SERVER['REQUEST_METHOD']==='POST'){
  $name = $_POST['name']; $email = $_POST['email']; $pass = $_POST['password']; $role = $_POST['role']??'user';
  $hash = password_hash($pass, PASSWORD_DEFAULT);
  $stmt = $pdo->prepare('INSERT INTO users (name,email,password,role) VALUES (?,?,?,?)');
  $stmt->execute([$name,$email,$hash,$role]);
  echo '<div class="p-3 bg-green-100">Registered. <a href="login.php">Login</a></div>';
}
?>
<h2 class="text-xl font-bold">Register</h2>
<form method="post" class="space-y-2 max-w-md">
  <input name="name" placeholder="Name" required class="w-full p-2 border rounded">
  <input name="email" type="email" placeholder="Email" required class="w-full p-2 border rounded">
  <input name="password" type="password" placeholder="Password" required class="w-full p-2 border rounded">
  <select name="role" class="w-full p-2 border rounded">
    <option value="user">User</option>
    <option value="seller">Seller</option>
  </select>
  <button class="px-3 py-2 bg-maroon text-white rounded">Register</button>
</form>
<?php require 'inc/footer.php'; ?>
