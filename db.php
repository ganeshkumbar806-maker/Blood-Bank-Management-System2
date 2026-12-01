<?php
$host='localhost'; $db='lifeconnect'; $user='root'; $pass='';
try {
 $pdo=new PDO("mysql:host=$host;dbname=$db;charset=utf8mb4",$user,$pass,[
  PDO::ATTR_ERRMODE=>PDO::ERRMODE_EXCEPTION,
  PDO::ATTR_DEFAULT_FETCH_MODE=>PDO::FETCH_ASSOC
 ]);
} catch(PDOException $e) {
 http_response_code(500);
 exit('Database connection failed. Import database/lifeconnect.sql and check config/db.php. Details: '.htmlspecialchars($e->getMessage()));
}
