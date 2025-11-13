<?php
require 'inc/config.php';
if($_SERVER['REQUEST_METHOD']!=='POST') header('Location: /SIRA_Cafe/');
$user = current_user();
if(!$user){ header('Location: /SIRA_Cafe/login.php'); exit; }
$product_id = intval($_POST['product_id']); $qty = intval($_POST['qty'])?:1;
$stmt=$pdo->prepare('SELECT * FROM cart WHERE user_id=? AND product_id=?'); $stmt->execute([$user['id'],$product_id]);
if($stmt->fetch()) $pdo->prepare('UPDATE cart SET qty=qty+? WHERE user_id=? AND product_id=?')->execute([$qty,$user['id'],$product_id]);
else $pdo->prepare('INSERT INTO cart (user_id,product_id,qty) VALUES (?,?,?)')->execute([$user['id'],$product_id,$qty]);
header('Location: /SIRA_Cafe/cart.php');
