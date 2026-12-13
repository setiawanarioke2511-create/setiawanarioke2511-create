WEBSITE PEMILIHAN OSIS SMK NEGERI SPP ASAHAN 2026/2027
======================================================

FITUR
- Halaman utama modern dan responsif untuk HP/laptop.
- Enam pasangan calon sesuai daftar yang diberikan.
- Setelah login siswa, langsung diarahkan ke halaman pemilihan.
- Setiap pasangan calon memiliki tombol Pilih Pasangan Ini dan konfirmasi sebelum suara dikirim.
- Jika tabel kandidat masih kosong, halaman pemilihan akan mengisi enam nama pasangan calon secara otomatis.
- Pendaftaran/login pemilih menggunakan email.
- Satu suara per akun siswa (dibatasi UNIQUE pada tabel votes.user_id).
- Konfirmasi sebelum mengirim suara.
- Login admin dan dashboard rekapitulasi.
- Password disimpan dengan password_hash().

CARA MENJALANKAN DI XAMPP
1. Ekstrak folder osis_spp_asahan ke C:\xampp\htdocs\
2. Jalankan Apache dan MySQL dari XAMPP.
3. Buka phpMyAdmin: http://localhost/phpmyadmin
4. Import file schema.sql.
5. Buka http://localhost/osis_spp_asahan/install.php
6. Buat username dan password admin (minimal 8 karakter).
7. Hapus install.php dari folder setelah akun admin dibuat.
8. Buka http://localhost/osis_spp_asahan/
9. Siswa daftar/login. Setelah login, siswa langsung masuk ke halaman pemilihan (vote.php).

LOGIN ADMIN
- Username: yang dibuat melalui install.php
- Password: yang dibuat melalui install.php

CATATAN PENTING SEBELUM PEMILIHAN RESMI
- Pendaftaran email pada versi ini memeriksa format dan keunikan email, tetapi BELUM memverifikasi bahwa email benar-benar milik siswa SMKN SPP Asahan.
- Agar pemilihan resmi lebih aman, panitia perlu membatasi akun hanya untuk daftar email siswa yang telah disetujui, atau menambahkan verifikasi email/domain sekolah.
- Satu akun hanya dapat memilih satu kali. Ini tidak sama dengan jaminan satu orang satu suara jika satu siswa dapat membuat beberapa akun.
- Aktifkan HTTPS saat dipasang online. Ganti konfigurasi database sesuai hosting.
- Foto, logo sekolah/OSIS, visi-misi, jadwal, dan aturan pemilihan belum disediakan; kartu kandidat menggunakan inisial sementara.
- Jangan bagikan akun admin kepada pemilih.
