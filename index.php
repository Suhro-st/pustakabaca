<?php
session_start();
if (!isset($_SESSION['id_petugas'])) {
    header('Location: login.php');
    exit;
}
?>
<!doctype html>
<html>
<head><title>Dashboard</title></head>
<body>
<h1>Selamat datang, <?=htmlspecialchars($_SESSION['nama_petugas'])?></h1>
<ul>
<li><a href="buku.php">Buku</a></li>
<li><a href="anggota.php">Anggota</a></li>
<li><a href="peminjaman.php">Peminjaman</a></li>
<li><a href="pengembalian.php">Pengembalian</a></li>
<li><a href="laporan.php">Laporan</a></li>
<li><a href="logout.php">Logout</a></li>
</ul>
</body>
</html>
