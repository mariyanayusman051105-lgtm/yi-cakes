<?php
require __DIR__.'/config.php';header('Content-Type: application/json; charset=utf-8');
$query=$pdo->query("SELECT p.id,p.product_name,p.description,p.price,p.stock,p.image,COALESCE(c.category_name,'Custom Cake') AS category_name FROM products p LEFT JOIN categories c ON c.id=p.category_id WHERE p.is_active=1 ORDER BY p.created_at DESC");
echo json_encode($query->fetchAll(),JSON_UNESCAPED_UNICODE);
