<?php
session_start();
if (!isset($_SESSION['id_petugas'])) header('Location: login.php');
require 'koneksi.php';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {

    $id_anggota = intval($_POST['id_anggota']);
    $id_petugas = $_SESSION['id_petugas'];
    $tgl_pinjam = date("Y-m-d");
    $batas = date("Y-m-d", strtotime("+7 days"));
    $id_buku = $_POST['id_buku'] ?? [];

    if (!empty($id_buku)) {

        // insert peminjaman
        $stmt = $mysqli->prepare("
            INSERT INTO peminjaman (id_anggota, id_petugas, tgl_pinjam, batas_waktu)
            VALUES (?,?,?,?)
        ");
        $stmt->bind_param("iiss", $id_anggota, $id_petugas, $tgl_pinjam, $batas);
        $stmt->execute();

        $id_peminjaman = $stmt->insert_id;

        // insert detail peminjaman + kurangi stok
        foreach ($id_buku as $idb) {
            $jml = intval($_POST["jumlah_$idb"]);

            if ($jml > 0) {
                // insert detail
                $stmt2 = $mysqli->prepare("
                    INSERT INTO detail_peminjaman (id_peminjaman, id_buku, jumlah)
                    VALUES (?,?,?)
                ");
                $stmt2->bind_param("iii", $id_peminjaman, $idb, $jml);
                $stmt2->execute();

                // update stok
                $stmt3 = $mysqli->prepare("
                    UPDATE buku SET stock = stock - ? WHERE id_buku = ?
                ");
                $stmt3->bind_param("ii", $jml, $idb);
                $stmt3->execute();
            }
        }
    }

    header("Location: peminjaman.php");
    exit;
}

// ambil daftar anggota
$anggota = $mysqli->query("SELECT * FROM anggota ORDER BY nama");

// ambil daftar buku
$buku = $mysqli->query("SELECT * FROM buku ORDER BY judul");

// ambil data peminjaman
$q = "SELECT p.*, a.nama AS nama_anggota 
      FROM peminjaman p 
      LEFT JOIN anggota a ON p.id_anggota=a.id_anggota
      ORDER BY p.id_peminjaman DESC";

$res = $mysqli->query($q);
?>
<!doctype html>
<html>
<head>
    <title>Peminjaman</title>
</head>
<body>

<h2>Tambah Peminjaman</h2>

<form method="post">

    <label>Anggota:</label><br>
    <select name="id_anggota" required>
        <option value="">-- Pilih Anggota --</option>
        <?php while($a = $anggota->fetch_assoc()): ?>
            <option value="<?= $a['id_anggota'] ?>"><?= $a['nama'] ?></option>
        <?php endwhile; ?>
    </select>
    <br><br>

    <label>Pilih Buku:</label><br>
    <?php while($b = $buku->fetch_assoc()): ?>
        <input type="checkbox" name="id_buku[]" value="<?= $b['id_buku'] ?>">
        <?= $b['judul'] ?> (Stok: <?= $b['stock'] ?>)
        Jumlah: <input type="number" name="jumlah_<?= $b['id_buku'] ?>" min="1" value="1">
        <br>
    <?php endwhile; ?>

    <br>
    <button type="submit">Simpan</button>
</form>

<hr>

<h2>Data Peminjaman</h2>
<a href="index.php"><< Kembali</a>
<br><br>

<table border="1" cellpadding="8">
    <tr>
        <th>ID</th>
        <th>Anggota</th>
        <th>Tgl Pinjam</th>
        <th>Batas Waktu</th>
        <th>Aksi</th>
    </tr>

    <?php while($r = $res->fetch_assoc()): ?>
    <tr>
        <td><?= $r['id_peminjaman'] ?></td>
        <td><?= htmlspecialchars($r['nama_anggota']) ?></td>
        <td><?= $r['tgl_pinjam'] ?></td>
        <td><?= $r['batas_waktu'] ?></td>
        <td>
            <a href="detail_peminjaman.php?id=<?= $r['id_peminjaman'] ?>">Detail</a>
        </td>
    </tr>
    <?php endwhile; ?>
</table>

</body>
</html>

