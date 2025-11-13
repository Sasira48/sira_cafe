<?php
require_once __DIR__ . '/../inc/config.php';
$user = current_user(); if(!$user || $user['role']!=='admin'){ echo 'No access'; exit; }
$id = intval($_GET['id'] ?? 0); $act = $_GET['act'] ?? '';
if($act==='approve') $pdo->prepare('UPDATE products SET approved=1 WHERE id=?')->execute([$id]);
if($act==='reject') $pdo->prepare('DELETE FROM products WHERE id=?')->execute([$id]);
header('Location: dashboard.php');
