<?php
// anggota.php (🟨 mina)
session_start();
if (!isset($_SESSION['id_petugas'])) header('Location: login2.php');
require 'koneksi2.php';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $act = $_POST['act'] ?? '';
    if ($act === 'add') {
        $nama = $_POST['nama']; $alamat = $_POST['alamat']; $nohp = $_POST['nohp'];
        $stmt = $mysqli->prepare("INSERT INTO anggota (nama, alamat, no_hp) VALUES (?,?,?)");
        $stmt->bind_param('sss',$nama,$alamat,$nohp); $stmt->execute();
    } elseif ($act === 'del') {
        $id=intval($_POST['id']);
        $stmt = $mysqli->prepare("DELETE FROM anggota WHERE id_anggota = ?");
        $stmt->bind_param('i',$id); $stmt->execute();
    }
    header('Location: anggota.php'); exit;
}

$res = $mysqli->query("SELECT * FROM anggota ORDER BY id_anggota DESC");
?>
<!doctype html>
<html>
<head><title>Anggota</title></head>
<body>
<h2>Manajemen Anggota</h2>
<a href="proses_login2.php"><< Kembali</a>
<form method="post">
    <input type="hidden" name="act" value="add">
    Nama: <input name="nama" required><br>
    Alamat: <input name="alamat"><br>
    No HP: <input name="nohp"><br>
    <button>Tambah Anggota</button>
</form>

<h3>Daftar Anggota</h3>
<table border="1" cellpadding="5">
<tr><th>ID</th><th>Nama</th><th>Alamat</th><th>No HP</th><th>Aksi</th></tr>
<?php while($r=$res->fetch_assoc()): ?>
<tr>
  <td><?=$r['id_anggota']?></td>
  <td><?=htmlspecialchars($r['nama'])?></td>
  <td><?=htmlspecialchars($r['alamat'])?></td>
  <td><?=$r['no_hp']?></td>
  <td>
    <form method="post" style="display:inline">
      <input type="hidden" name="act" value="del">
      <input type="hidden" name="id" value="<?=$r['id_anggota']?>">
      <button onclick="return confirm('Hapus?')">Hapus</button>
    </form>
  </td>
</tr>
<?php endwhile; ?>
</table>
</body>
</html>
