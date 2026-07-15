<?php
/**
 * إعدادات قاعدة البيانات — عدّل القيم دي بعد إنشاء قاعدة البيانات من hPanel في Hostinger.
 * (Hostinger → hPanel → Databases → MySQL Databases)
 */
define('DB_HOST', 'localhost');
define('DB_NAME', 'u123456789_drgoda');   // اسم قاعدة البيانات اللي هتنشئها
define('DB_USER', 'u123456789_admin');    // اسم مستخدم قاعدة البيانات
define('DB_PASS', 'CHANGE_ME');           // كلمة مرور قاعدة البيانات

// كلمة مرور الدخول للوحة التحكم (admin.php) — غيّرها لكلمة سر قوية خاصة بيك فقط
define('ADMIN_PASSWORD', 'ChangeThisPassword123!');

function getDB(){
  try{
    $pdo = new PDO(
      'mysql:host='.DB_HOST.';dbname='.DB_NAME.';charset=utf8mb4',
      DB_USER,
      DB_PASS,
      [PDO::ATTR_ERRMODE => PDO::ERRMODE_EXCEPTION]
    );
    return $pdo;
  } catch (PDOException $e){
    http_response_code(500);
    die(json_encode(['success'=>false,'message'=>'خطأ في الاتصال بقاعدة البيانات']));
  }
}
