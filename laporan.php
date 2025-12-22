<?php
// laporan.php (🟪 dika)
session_start();
if (!isset($_SESSION['id_petugas'])) header('Location: login.php');
require 'koneksi.php';

$buku = $mysqli->query("SELECT * FROM buku");
$angg = $mysqli->query("SELECT * FROM anggota");
$pin = $mysqli->query("SELECT p.*, a.nama as anggota FROM peminjaman p LEFT JOIN anggota a ON p.id_anggota=a.id_anggota");
$peng = $mysqli->query("SELECT * FROM pengembalian");
?>
<!doctype html>
<html>
<head><title>Laporan</title></head>
<body>
<h2>Laporan</h2>
<a href="index.php"><< Kembali</a>

<h3>Daftar Buku</h3>
<table border="1">
<tr><th>ID</th><th>Judul</th><th>Pengarang</th><th>Tahun</th><th>Stock</th></tr>
<?php while($r=$buku->fetch_assoc()): ?>
<tr>
  <td><?=$r['id_buku']?></td>
  <td><?=htmlspecialchars($r['judul'])?></td>
  <td><?=htmlspecialchars($r['pengarang'])?></td>
  <td><?=$r['thn_terbit']?></td>
  <td><?=$r['stock']?></td>
</tr>
<?php endwhile; ?>
</table>

<h3>Daftar Anggota</h3>
<table border="1">
<tr><th>ID</th><th>Nama</th><th>No HP</th></tr>
<?php while($r=$angg->fetch_assoc()): ?>
<tr>
  <td><?=$r['id_anggota']?></td>
  <td><?=htmlspecialchars($r['nama'])?></td>
  <td><?=$r['no_hp']?></td>
</tr>
<?php endwhile; ?>
</table>

<h3>Peminjaman</h3>
<table border="1">
<tr><th>ID</th><th>Anggota</th><th>Tgl Pinjam</th><th>Batas</th><th>Tgl Kembali</th></tr>
<?php while($r=$pin->fetch_assoc()): ?>
<tr>
  <td><?=$r['id_peminjaman']?></td>
  <td><?=htmlspecialchars($r['anggota'])?></td>
  <td><?=$r['tgl_pinjam']?></td>
  <td><?=$r['batas_waktu']?></td>
  <td><?=$r['tgl_kembali']?></td>
</tr>
<?php endwhile; ?>
</table>

<h3>Pengembalian</h3>
<table border="1">
<tr><th>ID</th><th>ID Peminjaman</th><th>Tgl Ambil</th><th>Denda</th></tr>
<?php while($r=$peng->fetch_assoc()): ?>
<tr>
  <td><?=$r['id_pengembalian']?></td>
  <td><?=$r['id_peminjaman']?></td>
  <td><?=$r['tgl_pengambilan']?></td>
  <td><?=number_format($r['denda'],0,',','.')?></td>
</tr>
<?php endwhile; ?>
</table>
</body>
</html>
