<?php
require 'config.php';
$candidates=db()->query("SELECT * FROM candidates WHERE active=1 ORDER BY number")->fetchAll();
$hasVoted=false;
if(logged_in() && !is_admin()) {
  $s=db()->prepare("SELECT id FROM votes WHERE user_id=?"); $s->execute([$_SESSION['user_id']]); $hasVoted=(bool)$s->fetch();
}
?>
<!doctype html><html lang="id"><head><meta charset="utf-8"><meta name="viewport" content="width=device-width, initial-scale=1"><title>Pemilihan OSIS SMKN SPP Asahan</title><link rel="stylesheet" href="style.css"></head><body>
<nav class="nav"><a class="brand" href="index.php"><span class="brand-mark small">OSIS</span><span>SMK NEGERI SPP ASAHAN</span></a><div class="nav-links"><?php if(logged_in()): ?><span class="welcome">Hai, <?=e($_SESSION['full_name'])?></span><?php if(is_admin()): ?><a href="admin.php">Dashboard</a><?php else: ?><a href="vote.php">Gunakan Hak Suara</a><?php endif; ?><a href="logout.php">Keluar</a><?php else: ?><a href="login.php">Login Siswa</a><a class="nav-cta" href="register.php">Daftar</a><?php endif; ?></div></nav>
<header class="hero"><div class="hero-content"><span class="eyebrow">PEMILIHAN OSIS • 2026/2027</span><h1>Satu Suara,<br><em>Masa Depan Sekolah.</em></h1><p>Pemilihan Ketua dan Wakil Ketua OSIS SMK Negeri SPP Asahan Periode 2026–2027.</p><div class="hero-actions"><?php if(logged_in() && !is_admin()): ?><a class="btn" href="vote.php"><?= $hasVoted?'Lihat Status Suara':'Pilih Sekarang' ?></a><?php else: ?><a class="btn" href="login.php">Mulai Memilih</a><?php endif; ?><a class="btn btn-outline" href="#kandidat">Lihat Kandidat</a></div></div><div class="hero-orb"><div class="orb-inner">2026<br><b>2027</b></div></div></header>
<section class="section" id="kandidat"><div class="section-heading"><div><span class="eyebrow dark">KENALI PILIHANMU</span><h2>Pasangan Calon</h2></div><p>Kenali setiap pasangan calon sebelum menentukan pilihan.</p></div><div class="candidate-grid">
<?php foreach($candidates as $c): ?><article class="candidate-card"><div class="candidate-top"><span class="candidate-no"><?=str_pad($c['number'],2,'0',STR_PAD_LEFT)?></span><span class="candidate-label">PASANGAN CALON</span></div><div class="candidate-avatar"><span><?=e(mb_substr($c['president_name'],0,1))?></span><i>&</i><span><?=e(mb_substr($c['vice_name'],0,1))?></span></div><div class="candidate-info"><h3><?=e($c['president_name'])?></h3><p>Calon Ketua OSIS</p><div class="plus">+</div><h3><?=e($c['vice_name'])?></h3><p>Calon Wakil Ketua OSIS</p></div><?php if($c['vision']): ?><details><summary>Visi & Misi</summary><p><?=nl2br(e($c['vision']))?></p><p><?=nl2br(e($c['mission']))?></p></details><?php endif; ?></article><?php endforeach; ?>
</div></section><footer>© 2026 SMK Negeri SPP Asahan · Pemilihan OSIS 2026/2027</footer></body></html>
