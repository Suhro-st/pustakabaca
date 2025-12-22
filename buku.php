<?php
// buku.php (🟨 mina)
session_start();
if (!isset($_SESSION['id_petugas'])) header('Location: login2.php');

require 'koneksi.php';

// tambah / edit / hapus
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $act = $_POST['act'] ?? '';
    if ($act === 'add') {
        $judul = $_POST['judul']; $pengarang = $_POST['pengarang']; $thn = $_POST['thn']; $stock = intval($_POST['stock']);
        $sql = "INSERT INTO buku (judul,pengarang,thn_terbit,stock) VALUES (?,?,?,?)";
        $stmt = $mysqli->prepare($sql);
        $stmt->bind_param('ssis', $judul, $pengarang, $thn, $stock);
        $stmt->execute();
    } elseif ($act === 'del') {
        $id = intval($_POST['id']);
        $stmt = $mysqli->prepare("DELETE FROM buku WHERE id_buku = ?");
        $stmt->bind_param('i',$id); $stmt->execute();
    } elseif ($act === 'edit') {
        $id=intval($_POST['id']); $judul=$_POST['judul']; $pengarang=$_POST['pengarang']; $thn=$_POST['thn']; $stock=intval($_POST['stock']);
        $stmt = $mysqli->prepare("UPDATE buku SET judul=?, pengarang=?, thn_terbit=?, stock=? WHERE id_buku=?");
        $stmt->bind_param('ssiii',$judul,$pengarang,$thn,$stock,$id);
        $stmt->execute();
    }
    header('Location: buku.php');
    exit;
}

$res = $mysqli->query("SELECT * FROM buku ORDER BY id_buku DESC");
?>
<!doctype html>
<html>
<head><title>Manajemen Buku</title></head>
<body>
<h2>Manajemen Buku</h2>
<a href="index.php"><< Kembali</a>
<h3>Tambah Buku</h3>
<form method="post">
    <input type="hidden" name="act" value="add">
    Judul: <input name="judul" required><br>
    Pengarang: <input name="pengarang"><br>
    Tahun: <input name="thn"><br>
    Stock: <input name="stock" type="number" value="1"><br>
    <button>Tambah</button>
</form>

<h3>Daftar Buku</h3>
<table border="1" cellpadding="5">
<tr><th>ID</th><th>Judul</th><th>Pengarang</th><th>Tahun</th><th>Stock</th><th>Aksi</th></tr>
<?php while($b=$res->fetch_assoc()): ?>
<tr>
  <td><?=$b['id_buku']?></td>
  <td><?=htmlspecialchars($b['judul'])?></td>
  <td><?=htmlspecialchars($b['pengarang'])?></td>
  <td><?=$b['thn_terbit']?></td>
  <td><?=$b['stock']?></td>
  <td>
    <form style="display:inline" method="post">
      <input type="hidden" name="act" value="del">
      <input type="hidden" name="id" value="<?=$b['id_buku']?>">
      <button onclick="return confirm('Hapus?')">Hapus</button>
    </form>
    <!-- sederhana: edit dengan prompt -->
    <form style="display:inline" method="post" onsubmit="
      this.judul.value=prompt('Judul', this.judul.value); 
      this.pengarang.value=prompt('Pengarang', this.pengarang.value);
      this.thn.value=prompt('Tahun', this.thn.value);
      this.stock.value=prompt('Stock', this.stock.value);
    ">
      <input type="hidden" name="act" value="edit">
      <input type="hidden" name="id" value="<?=$b['id_buku']?>">
      <input type="hidden" name="judul" value="<?=htmlspecialchars($b['judul'])?>">
      <input type="hidden" name="pengarang" value="<?=htmlspecialchars($b['pengarang'])?>">
      <input type="hidden" name="thn" value="<?=$b['thn_terbit']?>">
      <input type="hidden" name="stock" value="<?=$b['stock']?>">
      <button>Edit</button>
    </form>
  </td>
</tr>
<?php endwhile; ?>
</table>
</body>
</html>
