<?php
require 'config.php';
$error='';
if($_SERVER['REQUEST_METHOD']==='POST'){
 $email=trim($_POST['username']??'');$pass=$_POST['password']??'';
 $s=db()->prepare("SELECT * FROM users WHERE email=? AND role='admin'");$s->execute([$email]);$u=$s->fetch();
 if($u && password_verify($pass,$u['password_hash'])){session_regenerate_id(true);$_SESSION['user_id']=$u['id'];$_SESSION['full_name']=$u['full_name'];$_SESSION['role']='admin';header('Location: admin.php');exit;}
 $error='Username atau password admin salah.';
}
?><!doctype html><html lang="id"><head><meta charset="utf-8"><meta name="viewport" content="width=device-width, initial-scale=1"><title>Login Admin</title><link rel="stylesheet" href="style.css"></head><body class="auth-bg"><main class="auth-card"><div class="brand-mark">ADMIN</div><h1>Admin Pemilihan</h1><p>Halaman khusus panitia/pengelola pemilihan.</p><?php if($error):?><div class="alert error"><?=e($error)?></div><?php endif;?><form method="post"><label>Username admin</label><input name="username" required><label>Password</label><input type="password" name="password" required><button class="btn">Login Admin</button></form><div class="auth-foot"><a href="index.php">Kembali ke halaman utama</a></div></main></body></html>
