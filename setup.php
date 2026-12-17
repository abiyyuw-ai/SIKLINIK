<?php
require_once __DIR__.'/config/database.php';
$host='localhost';$user='root';$pass='';
try{
 $pdo=new PDO("mysql:host=$host;charset=utf8mb4",$user,$pass,[PDO::ATTR_ERRMODE=>PDO::ERRMODE_EXCEPTION]);
 $pdo->exec("CREATE DATABASE IF NOT EXISTS siklinik_db CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci");
 $pdo->exec("USE siklinik_db");
 $sql=file_get_contents(__DIR__.'/database/siklinik_db.sql');
 // Execute schema statements separately; SQL file intentionally contains CREATE TABLE statements only.
 foreach(array_filter(array_map('trim',explode(';',$sql))) as $statement){if($statement!=='')$pdo->exec($statement);}
 $check=$pdo->prepare("SELECT id FROM users WHERE username=?");
 $check->execute(['admin']);
 if(!$check->fetch()){$s=$pdo->prepare("INSERT INTO users(name,username,password,role,created_at) VALUES(?,?,?,'admin',NOW())");$s->execute(['Administrator','admin',password_hash('admin123',PASSWORD_DEFAULT)]);}
 $check->execute(['pasien']);if(!$check->fetch()){
  $s=$pdo->prepare("INSERT INTO users(name,username,password,role,created_at) VALUES(?,?,?,'patient',NOW())");$s->execute(['Pasien Demo','pasien',password_hash('pasien123',PASSWORD_DEFAULT)]);$id=(int)$pdo->lastInsertId();
  $p=$pdo->prepare("INSERT INTO patients(user_id,nik,address,age) VALUES(?,?,?,?)");$p->execute([$id,'3578000000000001','Jl. Contoh No. 10, Surabaya',28]);
 }
 echo '<h2>Instalasi SIKLINIK berhasil.</h2><p>Admin: admin / admin123</p><p>Pasien: pasien / pasien123</p><p><a href="login.php">Masuk ke aplikasi</a></p><p>Hapus atau ubah nama setup.php setelah instalasi untuk keamanan.</p>';
}catch(Throwable $e){http_response_code(500);echo 'Instalasi gagal: '.htmlspecialchars($e->getMessage());}
