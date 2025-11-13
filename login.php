<?php
require 'inc/header.php';
if($_SERVER['REQUEST_METHOD']==='POST'){
  $email = $_POST['email']; $pass = $_POST['password'];
  $stmt = $pdo->prepare('SELECT * FROM users WHERE email=?'); $stmt->execute([$email]); $u = $stmt->fetch(PDO::FETCH_ASSOC);
  if($u && password_verify($pass, $u['password'])){ unset($u['password']); $_SESSION['user']=$u; echo '<div class="p-3 bg-green-100">Logged in. <a href="/">Home</a></div>'; }
  else echo '<div class="p-3 bg-red-100">Login failed</div>';
}
?>
<h2 class="text-xl font-bold">Login</h2>
<form method="post" class="space-y-2 max-w-md">
  <input name="email" type="email" placeholder="Email" required class="w-full p-2 border rounded">
  <input name="password" type="password" placeholder="Password" required class="w-full p-2 border rounded">
  <button class="px-3 py-2 bg-maroon text-white rounded">Login</button>
</form>
<?php require 'inc/footer.php'; ?>
