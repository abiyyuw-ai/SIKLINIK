<?php
require_once __DIR__.'/includes/bootstrap.php';$error='';
if($_SERVER['REQUEST_METHOD']==='POST'){
 $name=trim($_POST['name']??'');$nik=trim($_POST['nik']??'');$address=trim($_POST['address']??'');$age=(int)($_POST['age']??0);$username=trim($_POST['username']??'');$password=$_POST['password']??'';
 if($name===''||$nik===''||$address===''||$age<1||$username===''||strlen($password)<6){$error='Lengkapi semua data. Password minimal 6 karakter.';}
 else{
  try{$db->beginTransaction();$stmt=$db->prepare("INSERT INTO users(name,username,password,role,created_at) VALUES(?,?,?,'patient',NOW())");$stmt->execute([$name,$username,password_hash($password,PASSWORD_DEFAULT)]);$id=(int)$db->lastInsertId();$p=$db->prepare("INSERT INTO patients(user_id,nik,address,age) VALUES(?,?,?,?)");$p->execute([$id,$nik,$address,$age]);$db->commit();header('Location: login.php?registered=1');exit;}
  catch(PDOException $e){if($db->inTransaction())$db->rollBack();$error='Pendaftaran gagal. Username atau NIK mungkin sudah digunakan.';}
 }
}
$pageTitle='Registrasi Pasien';require __DIR__.'/includes/header.php';?>
<div class="form-card"><h2>Registrasi Pasien</h2><p class="muted">Isi identitas untuk membuat akun dan mengambil antrean secara online.</p><?php if($error):?><div class="alert"><?=e($error)?></div><?php endif;?>
<form method="post"><div class="form-grid">
<div class="field"><label>Nama lengkap</label><input name="name" required></div><div class="field"><label>NIK (nomor bebas untuk demo)</label><input name="nik" maxlength="20" required></div>
<div class="field full"><label>Alamat</label><textarea name="address" rows="2" required></textarea></div>
<div class="field"><label>Usia</label><input type="number" name="age" min="1" max="120" required></div><div class="field"><label>Username</label><input name="username" required></div>
<div class="field full"><label>Password (minimal 6 karakter)</label><input type="password" name="password" minlength="6" required></div></div><button class="btn btn-block">Buat Akun Pasien</button></form></div>
<?php require __DIR__.'/includes/footer.php';?>
