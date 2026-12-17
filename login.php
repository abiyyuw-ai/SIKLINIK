<?php
require_once __DIR__.'/includes/bootstrap.php';
if(loggedIn()){header('Location: '.(($_SESSION['role']==='admin')?'admin_dashboard.php':'patient_dashboard.php'));exit;}
$error='';
if($_SERVER['REQUEST_METHOD']==='POST'){
 $username=trim($_POST['username']??''); $password=$_POST['password']??'';
 $stmt=$db->prepare("SELECT id,name,username,password,role FROM users WHERE username=? LIMIT 1");$stmt->execute([$username]);$u=$stmt->fetch();
 if($u && password_verify($password,$u['password'])){
  session_regenerate_id(true);$_SESSION['user_id']=(int)$u['id'];$_SESSION['name']=$u['name'];$_SESSION['username']=$u['username'];$_SESSION['role']=$u['role'];
  header('Location: '.($u['role']==='admin'?'admin_dashboard.php':'patient_dashboard.php'));exit;
 } else {$error='Username atau password tidak sesuai.';}
}
$pageTitle='Masuk';require __DIR__.'/includes/header.php'; ?>
<div class="form-card"><h2>Masuk ke SIKLINIK</h2><p class="muted">Gunakan akun pasien atau akun petugas administrasi.</p>
<?php if($error): ?><div class="alert"><?= e($error) ?></div><?php endif; ?>
<form method="post"><div class="field"><label>Username</label><input name="username" required autocomplete="username"></div><div class="field"><label>Password</label><input type="password" name="password" required autocomplete="current-password"></div><button class="btn btn-block">Masuk</button></form>
<p class="muted">Belum memiliki akun pasien? <a href="register.php">Daftar di sini</a>.</p></div>
<?php require __DIR__.'/includes/footer.php'; ?>
