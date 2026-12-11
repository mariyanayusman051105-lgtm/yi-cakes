<?php
session_start();
require __DIR__.'/config.php';
header('Content-Type: application/json; charset=utf-8');
if(!isset($_SESSION['customer'])){http_response_code(401);echo json_encode(['error'=>'Silakan login terlebih dahulu.']);exit;}
if($_SERVER['REQUEST_METHOD']!=='POST'){http_response_code(405);echo json_encode(['error'=>'Method tidak diizinkan.']);exit;}
$input=json_decode(file_get_contents('php://input'),true)?:[];$items=$input['items']??[];$name=trim($input['customer_name']??'');$phone=trim($input['customer_phone']??'');$address=trim($input['delivery_address']??'');$notes=trim($input['order_notes']??'');
if(!$items||$name===''||$phone===''||$address===''){http_response_code(422);echo json_encode(['error'=>'Data pesanan dan alamat wajib diisi.']);exit;}
try{$pdo->beginTransaction();$validated=[];$total=0;
foreach($items as $item){$id=(int)($item['id']??0);$qty=max(1,(int)($item['quantity']??1));$stmt=$pdo->prepare('SELECT id,product_name,price,stock FROM products WHERE id=? AND is_active=1 FOR UPDATE');$stmt->execute([$id]);$product=$stmt->fetch();if(!$product||$product['stock']<$qty)throw new RuntimeException('Stok produk tidak mencukupi.');$subtotal=(float)$product['price']*$qty;$total+=$subtotal;$validated[]=['product'=>$product,'quantity'=>$qty,'subtotal'=>$subtotal];}
$code='YC-'.date('ymdHis').'-'.random_int(10,99);$stmt=$pdo->prepare("INSERT INTO orders (order_code,user_id,total_amount,order_status,payment_status,customer_name,customer_phone,delivery_address,order_notes) VALUES (?,?,?,'pending','belum_bayar',?,?,?,?)");$stmt->execute([$code,$_SESSION['customer']['id'],$total,$name,$phone,$address,$notes]);$orderId=$pdo->lastInsertId();
foreach($validated as $row){$p=$row['product'];$stmt=$pdo->prepare('INSERT INTO order_details (order_id,product_id,product_name,price,quantity,subtotal) VALUES (?,?,?,?,?,?)');$stmt->execute([$orderId,$p['id'],$p['product_name'],$p['price'],$row['quantity'],$row['subtotal']]);$stmt=$pdo->prepare('UPDATE products SET stock=stock-? WHERE id=?');$stmt->execute([$row['quantity'],$p['id']]);}$pdo->commit();echo json_encode(['success'=>true,'order_code'=>$code,'total'=>$total,'items'=>array_map(fn($row)=>['name'=>$row['product']['product_name'],'quantity'=>$row['quantity'],'subtotal'=>$row['subtotal']],$validated)]);
}catch(Throwable $error){if($pdo->inTransaction())$pdo->rollBack();http_response_code(422);echo json_encode(['error'=>$error->getMessage()]);}
