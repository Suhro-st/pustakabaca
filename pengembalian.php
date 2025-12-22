<?php
// pengembalian.php (🟩 nurdinda)
session_start();
if (!isset($_SESSION['id_petugas'])) header('Location: login.php');
require 'koneksi.php';

if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['act']) && $_POST['act'] === 'kembali') {
    $id_peminjaman = intval($_POST['id_peminjaman']);
    $tgl_pengambilan = date('Y-m-d');
    $id_petugas = $_SESSION['id_petugas'];

    // ambil data peminjaman & batas
    $stmt = $mysqli->prepare("SELECT batas_waktu, id_anggota FROM peminjaman WHERE id_peminjaman = ?");
    $stmt->bind_param('i',$id_peminjaman);
    $stmt->execute();
    $res = $stmt->get_result();
    if ($row = $res->fetch_assoc()) {
        $batas = $row['batas_waktu'];
        $id_angg = $row['id_anggota'];
        $late = (strtotime($tgl_pengambilan) - strtotime($batas)) / (60*60*24);
        $denda = 0;
        if ($late > 0) {
            $denda = 2000 * ceil($late); // contoh Rp2000/hari
        }

        $mysqli->begin_transaction();
        try {
            $stmt2 = $mysqli->prepare("INSERT INTO pengembalian (id_peminjaman, id_petugas, id_anggota, tgl_pengambilan, denda) VALUES (?,?,?,?,?)");
            $stmt2->bind_param('iiisd', $id_peminjaman, $id_petugas, $id_angg, $tgl_pengambilan, $denda);
            $stmt2->execute();

            // update stok: ambil detail peminjaman
            $resDet = $mysqli->query("SELECT id_buku, jumlah FROM detail_peminjaman WHERE id_peminjaman = $id_peminjaman");
            while($d = $resDet->fetch_assoc()) {
                $stmt3 = $mysqli->prepare("UPDATE buku SET stock = stock + ? WHERE id_buku = ?");
                $stmt3->bind_param('ii',$d['jumlah'],$d['id_buku']);
                $stmt3->execute();
            }

            // update tgl_kembali di peminjaman
            $stmt4 = $mysqli->prepare("UPDATE peminjaman SET tgl_kembali = ? WHERE id_peminjaman = ?");
            $stmt4->bind_param('si', $tgl_pengambilan, $id_peminjaman);
            $stmt4->execute();

            $mysqli->commit();
        } catch(Exception $e) {
            $mysqli->rollback();
            die("Gagal proses pengembalian: ".$e->getMessage());
        }
    }
    header('Location: pengembalian.php');
    exit;
}

// tampilkan peminjaman yang belum dikembalikan
$q = "SELECT p.*, a.nama as nama_anggota FROM peminjaman p LEFT JOIN anggota a ON p.id_anggota=a.id_anggota WHERE tgl_kembali IS NULL";
$res = $mysqli->query($q);
$peng = $mysqli->query("SELECT * FROM pengembalian ORDER BY id_pengembalian DESC");
?>
<!doctype html>
<html>
<head><title>Pengembalian</title></head>
<body>
<h2>Pengembalian</h2>
<a href="index.php"><< Kembali</a>

<h3>Transaksi Pengembalian</h3>
<table border="1">
<tr><th>ID Pinjam</th><th>Anggota</th><th>Tgl Pinjam</th><th>Batas</th><th>Aksi</th></tr>
<?php while($r = $res->fetch_assoc()): ?>
<tr>
  <td><?=$r['id_peminjaman']?></td>
  <td><?=htmlspecialchars($r['nama_anggota'])?></td>
  <td><?=$r['tgl_pinjam']?></td>
  <td><?=$r['batas_waktu']?></td>
  <td>
    <form method="post" style="display:inline">
      <input type="hidden" name="act" value="kembali">
      <input type="hidden" name="id_peminjaman" value="<?=$r['id_peminjaman']?>">
      <button>Proses Kembali</button>
    </form>
  </td>
</tr>
<?php endwhile; ?>
</table>

<h3>Riwayat Pengembalian</h3>
<table border="1">
<tr><th>ID</th><th>ID Peminjaman</th><th>Tgl Ambil</th><th>Denda</th></tr>
<?php while($p = $peng->fetch_assoc()): ?>
<tr>
  <td><?=$p['id_pengembalian']?></td>
  <td><?=$p['id_peminjaman']?></td>
  <td><?=$p['tgl_pengambilan']?></td>
  <td><?=number_format($p['denda'],0,',','.')?></td>
</tr>
<?php endwhile; ?>
</table>
</body>
</html>
