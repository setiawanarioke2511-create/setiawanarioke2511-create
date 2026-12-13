<?php
require 'config.php';
if(logged_in()){header('Location: index.php');exit;}
$error='';
if($_SERVER['REQUEST_METHOD']==='POST'){
 $email=strtolower(trim($_POST['email']??''));$pass=$_POST['password']??'';
 $s=db()->prepare("SELECT * FROM users WHERE email=? AND role='student'");$s->execute([$email]);$u=$s->fetch();
 if($u && password_verify($pass,$u['password_hash'])){session_regenerate_id(true);$_SESSION['user_id']=$u['id'];$_SESSION['full_name']=$u['full_name'];$_SESSION['role']='student';header('Location: vote.php');exit;}
 $error='Email atau password tidak sesuai.';
}
?><!doctype html><html lang="id"><head><meta charset="utf-8"><meta name="viewport" content="width=device-width, initial-scale=1"><title>Login Siswa</title><link rel="stylesheet" href="style.css"></head><body class="auth-bg"><main class="auth-card"><div class="brand-mark">OSIS</div><h1>Login Siswa</h1><p>Masuk untuk menggunakan hak suara pada pemilihan OSIS.</p><?php show_flash();if($error):?><div class="alert error"><?=e($error)?></div><?php endif;?><form method="post"><label>Email siswa</label><input type="email" name="email" required><label>Password</label><input type="password" name="password" required><button class="btn">Masuk</button></form><div class="auth-foot">Belum punya akun? <a href="register.php">Daftar di sini</a></div><div class="auth-foot"><a href="admin_login.php">Login Admin</a></div></main></body></html>
