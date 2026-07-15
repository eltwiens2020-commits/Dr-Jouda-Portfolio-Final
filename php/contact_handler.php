<?php
header('Content-Type: application/json; charset=utf-8');
require __DIR__.'/config.php';

function respond($success, $message){
  echo json_encode(['success'=>$success, 'message'=>$message], JSON_UNESCAPED_UNICODE);
  exit;
}

if($_SERVER['REQUEST_METHOD'] !== 'POST'){
  respond(false, 'طريقة الطلب غير مسموحة');
}

// Honeypot anti-spam: real users never fill this hidden field
if(!empty($_POST['website'])){
  respond(true, 'تم الإرسال'); // silently pretend success to bots
}

$name    = trim($_POST['name'] ?? '');
$phone   = trim($_POST['phone'] ?? '');
$email   = trim($_POST['email'] ?? '');
$service = trim($_POST['service_type'] ?? '');
$message = trim($_POST['message'] ?? '');

if($name === '' || $phone === '' || $message === ''){
  respond(false, 'برجاء ملء الاسم ورقم الهاتف والرسالة.');
}
if(mb_strlen($name) > 150 || mb_strlen($phone) > 50){
  respond(false, 'البيانات المدخلة غير صحيحة.');
}
if($email !== '' && !filter_var($email, FILTER_VALIDATE_EMAIL)){
  respond(false, 'البريد الإلكتروني غير صحيح.');
}

// Basic rate limiting per session (avoid rapid repeat submits)
session_start();
$now = time();
if(isset($_SESSION['last_submit']) && ($now - $_SESSION['last_submit']) < 20){
  respond(false, 'برجاء الانتظار قليلاً قبل الإرسال مرة أخرى.');
}
$_SESSION['last_submit'] = $now;

try{
  $pdo = getDB();
  $stmt = $pdo->prepare(
    'INSERT INTO contacts (name, phone, email, service_type, message, created_at, is_read)
     VALUES (:name, :phone, :email, :service_type, :message, NOW(), 0)'
  );
  $stmt->execute([
    ':name' => $name,
    ':phone' => $phone,
    ':email' => $email,
    ':service_type' => $service,
    ':message' => $message,
  ]);
  respond(true, 'تم إرسال طلبك بنجاح');
} catch (Exception $e){
  respond(false, 'حدث خطأ أثناء حفظ البيانات، برجاء المحاولة لاحقًا.');
}
