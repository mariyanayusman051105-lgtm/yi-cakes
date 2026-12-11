<?php
session_start();
require __DIR__.'/config.php';
header('Content-Type: application/json; charset=utf-8');
$action=$_GET['action']??'';

if($action==='me'){
    echo json_encode(['authenticated'=>isset($_SESSION['customer']), 'user'=>$_SESSION['customer']??null]); exit;
}
if($action==='logout'){
    unset($_SESSION['customer']); echo json_encode(['success'=>true]); exit;
}
if($_SERVER['REQUEST_METHOD']!=='POST'){http_response_code(405);echo json_encode(['error'=>'Method tidak diizinkan']);exit;}
$input=json_decode(file_get_contents('php://input'),true)?:$_POST;

if($action==='register'){
    $name=trim($input['full_name']??'');$username=trim($input['username']??'');$email=trim($input['email']??'');$phone=trim($input['phone']??'');$password=$input['password']??'';
    if($name===''||$username===''||!filter_var($email,FILTER_VALIDATE_EMAIL)||strlen($password)<6){http_response_code(422);echo json_encode(['error'=>'Lengkapi data dan gunakan password minimal 6 karakter.']);exit;}
    try{$stmt=$pdo->prepare('INSERT INTO users (full_name,username,email,phone,password_hash,role) VALUES (?,?,?,?,?,\'customer\')');$stmt->execute([$name,$username,$email,$phone,password_hash($password,PASSWORD_DEFAULT)]);}catch(PDOException $error){http_response_code(409);echo json_encode(['error'=>'Username atau email sudah digunakan.']);exit;}
    $_SESSION['customer']=['id'=>$pdo->lastInsertId(),'full_name'=>$name,'username'=>$username,'email'=>$email];echo json_encode(['success'=>true,'user'=>$_SESSION['customer']]);exit;
}
if($action==='login'){
    $identity=trim($input['identity']??'');$password=$input['password']??'';$stmt=$pdo->prepare('SELECT id,full_name,username,email,password_hash FROM users WHERE (username=? OR email=?) AND role=\'customer\' AND is_active=1 LIMIT 1');$stmt->execute([$identity,$identity]);$user=$stmt->fetch();
    if(!$user||!password_verify($password,$user['password_hash'])){http_response_code(401);echo json_encode(['error'=>'Username/email atau password salah.']);exit;}
    unset($user['password_hash']);$_SESSION['customer']=$user;echo json_encode(['success'=>true,'user'=>$user]);exit;
}
http_response_code(400);echo json_encode(['error'=>'Aksi autentikasi tidak dikenal.']);
