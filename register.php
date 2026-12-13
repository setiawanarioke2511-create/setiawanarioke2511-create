<?php
require 'config.php';
if(logged_in()){header('Location: index.php');exit;}
$error='';
if($_SERVER['REQUEST_METHOD']==='POST'){
  $name=trim($_POST['full_name']??''); $email=strtolower(trim($_POST['email']??'')); $pass=$_POST['password']??'';
  if($name==='' || !filter_var($email,FILTER_VALIDATE_EMAIL) || strlen($pass)<8) $error='Lengkapi nama, email yang valid, dan password minimal 8 karakter.';
  else {
    try{$s=db()->prepare("INSERT INTO users(full_name,email,password_hash) VALUES(?,?,?)");$s->execute([$name,$email,password_hash($pass,PASSWORD_DEFAULT)]);flash('Pendaftaran berhasil. Silakan login.');header('Location: login.php');exit;}
    catch(PDOException $ex){$error='Email tersebut sudah terdaftar atau data tidak dapat disimpan.';}
  }
}
?><!doctype html><html lang="id"><head><meta charset="utf-8"><meta name="viewport" content="width=device-width, initial-scale=1"><title>Daftar Siswa</title><link rel="stylesheet" href="style.css"></head><body class="auth-bg"><main class="auth-card"><div class="brand-mark">OSIS</div><h1>Daftar Pemilih</h1><p>Buat akun menggunakan email siswa yang terdaftar di sekolah.</p><?php if($error):?><div class="alert error"><?=e($error)?></div><?php endif;?><form method="post"><label>Nama lengkap</label><input name="full_name" required maxlength="120"><label>Email siswa</label><input type="email" name="email" required><label>Password (minimal 8 karakter)</label><input type="password" name="password" minlength="8" required><button class="btn">Buat Akun</button></form><div class="auth-foot">Sudah punya akun? <a href="login.php">Login</a></div></main></body></html>
