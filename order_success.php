<?php
require 'inc/header.php';
$id = intval($_GET['id'] ?? 0);
echo '<h2>Order placed</h2><p>Order ID: '.e($id).'</p>';
require 'inc/footer.php';
