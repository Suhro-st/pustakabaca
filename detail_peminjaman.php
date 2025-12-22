<?php
session_start();
if (!isset($_SESSION['id_petugas'])) header('Location: login.php');

require 'koneksi.php';

$id = intval($_GET['id'] ?? 0);
if ($id <= 0) die("ID tidak valid!");

// ambil data peminjaman
$sql = "SELECT p.*, a.nama AS nama_anggota, a.alamat, a.no_hp, pt.nama AS nama_petugas 
        FROM peminjaman p
        LEFT JOIN anggota a ON p.id_anggota = a.id_anggota
        LEFT JOIN petugas pt ON p.id_petugas = pt.id_petugas
        WHERE p.id_peminjaman = ?";

$stmt = $mysqli->prepare($sql);
$stmt->bind_param('i', $id);
$stmt->execute();
$r = $stmt->get_result()->fetch_assoc();

if (!$r) die("Data tidak ditemukan!");

// ambil detail buku
$stmt2 = $mysqli->prepare("
    SELECT d.*, b.judul, b.pengarang
    FROM detail_peminjaman d
    LEFT JOIN buku b ON d.id_buku = b.id_buku
    WHERE d.id_peminjaman = ?
");
$stmt2->bind_param("i", $id);
$stmt2->execute();
$detail = $stmt2->get_result();
?>
<!doctype html>
<html>
<head>
    <title>Detail Peminjaman</title>
</head>
<body>

<h2>Detail Peminjaman #<?= $r['id_peminjaman'] ?></h2>
<a href="peminjaman.php"><< Kembali</a>
<br><br>

<table border="1" cellpadding="8">
    <tr><th>Field</th><th>Data</th></tr>
    <tr><td>Anggota</td><td><?= htmlspecialchars($r['nama_anggota'] ?? '') ?></td></tr>
    <tr><td>Alamat</td><td><?= htmlspecialchars($r['alamat'] ?? '') ?></td></tr>
    <tr><td>No HP</td><td><?= htmlspecialchars($r['no_hp'] ?? '') ?></td></tr>
    <tr><td>Petugas</td><td><?= htmlspecialchars($r['nama_petugas'] ?? '') ?></td></tr>
    <tr><td>Tanggal Pinjam</td><td><?= $r['tgl_pinjam'] ?></td></tr>
    <tr><td>Batas Waktu</td><td><?= $r['batas_waktu'] ?></td></tr>
    <tr><td>Tanggal Kembali</td><td><?= $r['tgl_kembali'] ?: "-" ?></td></tr>
</table>

<br>

<h3>Detail Buku Dipinjam</h3>
<table border="1" cellpadding="8">
<tr>
    <th>No</th>
    <th>Judul</th>
    <th>Pengarang</th>
    <th>Jumlah</th>
</tr>

<?php 
$no = 1;
$total = 0;
while ($d = $detail->fetch_assoc()):
    $total += $d['jumlah'];
?>
<tr>
    <td><?= $no++ ?></td>
    <td><?= htmlspecialchars($d['judul'] ?? '') ?></td>
    <td><?= htmlspecialchars($d['pengarang'] ?? '') ?></td>
    <td><?= $d['jumlah'] ?></td>
</tr>
<?php endwhile; ?>

<tr>
    <td colspan="3" align="right"><b>Total Buku</b></td>
    <td><b><?= $total ?></b></td>
</tr>

</table>

</body>
</html>
