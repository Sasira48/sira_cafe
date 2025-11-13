<?php
require_once __DIR__ . '/config.php';
function e($v){ return htmlspecialchars($v); }

function current_user(){
  return isset($_SESSION['user']) ? $_SESSION['user'] : null;
}

function is_admin(){ $u=current_user(); return $u && $u['role']==='admin'; }
function is_seller(){ $u=current_user(); return $u && $u['role']==='seller'; }

function get_products($onlyApproved=true){ global $pdo; $sql='SELECT p.*, s.shop_name FROM products p JOIN sellers s ON p.seller_id=s.id';
  if($onlyApproved) $sql .= ' WHERE p.approved=1';
  $stmt=$pdo->query($sql); return $stmt->fetchAll(PDO::FETCH_ASSOC);
}
?>
