<?php
require 'config.php';
require_student();

// Pastikan enam pasangan calon tetap tersedia jika database sebelumnya
// terbuat tanpa menjalankan bagian INSERT dari schema.sql.
$count = (int) db()->query("SELECT COUNT(*) FROM candidates")->fetchColumn();
if ($count === 0) {
    $seed = [
        [1, 'Erika Pebrianti Simangusong', 'Nada Oktari Jayanti Br Sirait'],
        [2, 'Alfi', 'Una'],
        [3, 'Andika Roberto M', 'Bayu Permana'],
        [4, 'Syamil Yusuf Abdurrahim', 'Riska Amelia'],
        [5, 'Siti Fatika Aulia', 'Cinta Radisti'],
        [6, 'Fathia Ninda Citra', 'M. Fadli Alfikri'],
    ];
    $insert = db()->prepare("INSERT INTO candidates (number, president_name, vice_name) VALUES (?, ?, ?)");
    foreach ($seed as $candidate) $insert->execute($candidate);
}

$check = db()->prepare("SELECT c.number, c.president_name, c.vice_name, v.voted_at FROM votes v JOIN candidates c ON c.id=v.candidate_id WHERE v.user_id=?");
$check->execute([$_SESSION['user_id']]);
$existing = $check->fetch();
$candidates = db()->query("SELECT * FROM candidates WHERE active=1 ORDER BY number")->fetchAll();
$error = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST' && !$existing) {
    $candidateId = (int)($_POST['candidate_id'] ?? 0);
    try {
        $valid = db()->prepare("SELECT id FROM candidates WHERE id=? AND active=1");
        $valid->execute([$candidateId]);
        if (!$valid->fetch()) throw new Exception('Pasangan calon tidak valid. Silakan muat ulang halaman.');
        $save = db()->prepare("INSERT INTO votes (user_id, candidate_id) VALUES (?, ?)");
        $save->execute([$_SESSION['user_id'], $candidateId]);
        flash('Terima kasih! Suara Anda berhasil direkam. Pilihan tidak dapat diubah.');
        header('Location: vote.php');
        exit;
    } catch (Throwable $ex) {
        $error = $ex instanceof PDOException ? 'Akun ini sudah menggunakan hak suara. Muat ulang halaman untuk melihat status suara.' : $ex->getMessage();
        $check->execute([$_SESSION['user_id']]);
        $existing = $check->fetch();
    }
}
?>
<!doctype html>
<html lang="id">
<head>
<meta charset="utf-8"><meta name="viewport" content="width=device-width, initial-scale=1">
<title>Pilih Ketua & Wakil Ketua OSIS</title><link rel="stylesheet" href="style.css">
<style>
.vote-intro{display:flex;justify-content:space-between;align-items:center;gap:18px;flex-wrap:wrap;margin-bottom:22px}
.vote-grid{display:grid;grid-template-columns:repeat(2,minmax(0,1fr));gap:18px}
.vote-card{border:1px solid #e5e7eb;border-radius:18px;padding:22px;background:#fff;display:flex;flex-direction:column;min-height:270px;box-shadow:0 8px 24px rgba(15,23,42,.05)}
.vote-card .vote-number{font-size:13px;font-weight:800;letter-spacing:1.5px;color:#b4232d}
.vote-card h2{font-size:20px;line-height:1.35;margin:14px 0 4px}
.vote-card .and{color:#b4232d;font-weight:800;margin:7px 0}
.vote-card .role{color:#64748b;font-size:13px;margin:0}
.vote-card form{margin-top:auto;padding-top:22px}
.vote-card .btn{width:100%;cursor:pointer;border:0}
.vote-status{background:#f8fafc;border:1px solid #e2e8f0;border-radius:14px;padding:18px;margin-top:18px}
@media(max-width:700px){.vote-grid{grid-template-columns:1fr}.vote-card{min-height:0}}
</style>
</head>
<body>
<nav class="nav"><a class="brand" href="index.php"><span class="brand-mark small">OSIS</span> PEMILIHAN OSIS 2026/2027</a><div class="nav-links"><a href="index.php">Beranda</a><a href="logout.php">Keluar</a></div></nav>
<main class="page">
<section class="panel">
<div class="vote-intro"><div><span class="eyebrow dark">LEMBAR PEMILIHAN</span><h1>Gunakan Hak Suara</h1><p class="muted">Halo, <?=e($_SESSION['full_name'] ?? 'Siswa')?>. Pilih satu pasangan calon Ketua dan Wakil Ketua OSIS.</p></div></div>
<?php show_flash(); ?>
<?php if ($error): ?><div class="alert error"><?=e($error)?></div><?php endif; ?>
<?php if ($existing): ?>
<div class="alert success">Anda sudah menggunakan hak suara. Terima kasih telah berpartisipasi.</div>
<div class="vote-status"><span class="eyebrow dark">STATUS SUARA: TERCATAT</span><h2>Pasangan Calon <?=str_pad((string)$existing['number'],2,'0',STR_PAD_LEFT)?></h2><p><strong><?=e($existing['president_name'])?></strong> & <strong><?=e($existing['vice_name'])?></strong></p><p class="muted">Waktu pencatatan: <?=e($existing['voted_at'])?></p></div>
<?php elseif (!$candidates): ?>
<div class="alert error">Daftar pasangan calon belum tersedia. Hubungi panitia atau admin untuk memeriksa database.</div>
<?php else: ?>
<p class="muted">Periksa nomor dan nama pasangan calon dengan teliti. Setelah suara dikirim, pilihan tidak dapat diubah.</p>
<div class="vote-grid">
<?php foreach ($candidates as $c): ?>
<article class="vote-card">
<span class="vote-number">PASANGAN CALON <?=str_pad((string)$c['number'],2,'0',STR_PAD_LEFT)?></span>
<h2><?=e($c['president_name'])?></h2><p class="role">Calon Ketua OSIS</p>
<div class="and">DAN</div>
<h2><?=e($c['vice_name'])?></h2><p class="role">Calon Wakil Ketua OSIS</p>
<form method="post" onsubmit="return confirm('Anda memilih pasangan nomor <?=str_pad((string)$c['number'],2,'0',STR_PAD_LEFT)?>: <?=e($c['president_name'])?> dan <?=e($c['vice_name'])?>. Suara tidak dapat diubah. Yakin ingin mengirim pilihan?')">
<input type="hidden" name="candidate_id" value="<?= (int)$c['id'] ?>">
<button class="btn" type="submit">Pilih Pasangan Ini</button>
</form>
</article>
<?php endforeach; ?>
</div>
<?php endif; ?>
</section>
</main>
</body></html>
