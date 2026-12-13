<?php
require 'config.php';
$done = false; $error = '';
try {
    $count = (int)db()->query("SELECT COUNT(*) FROM users WHERE role='admin'")->fetchColumn();
    if ($_SERVER['REQUEST_METHOD']==='POST' && $count===0) {
        $username=trim($_POST['username'] ?? '');
        $password=$_POST['password'] ?? '';
        if ($username==='' || strlen($password)<8) throw new Exception('Isi username dan password minimal 8 karakter.');
        $stmt=db()->prepare("INSERT INTO users(full_name,email,password_hash,role) VALUES(?,?,?,'admin')");
        $stmt->execute(['Administrator OSIS',$username,password_hash($password,PASSWORD_DEFAULT)]);
        $done=true;
    }
} catch(Throwable $ex) { $error=$ex->getMessage(); }
?>
<!doctype html><html lang="id"><head><meta charset="utf-8"><meta name="viewport" content="width=device-width, initial-scale=1"><title>Setup Admin</title><link rel="stylesheet" href="style.css"></head>
<body class="auth-bg"><main class="auth-card"><div class="brand-mark">OSIS</div><h1>Buat Admin</h1>
<?php if($done): ?><div class="alert success">Admin berhasil dibuat. Hapus file install.php setelah selesai.</div><a class="btn" href="admin_login.php">Masuk Admin</a>
<?php elseif($count>0): ?><div class="alert success">Admin sudah tersedia. Demi keamanan, hapus file install.php dari server.</div><a class="btn" href="admin_login.php">Masuk Admin</a>
<?php else: ?><p>Buat akun pengelola pemilihan pertama kali.</p><?php if($error): ?><div class="alert error"><?=e($error)?></div><?php endif; ?>
<form method="post"><label>Username admin</label><input name="username" required><label>Password admin</label><input type="password" name="password" minlength="8" required><button class="btn" type="submit">Buat akun admin</button></form><?php endif; ?></main></body></html>
