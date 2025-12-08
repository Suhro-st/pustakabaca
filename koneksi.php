<?php
// koneksi.php  (🟦 ulok)
$host = "localhost";
$user = "root";
$pass = "";
$db   = "perpus";

$mysqli = new mysqli($host, $user, $pass, $db);
if ($mysqli->connect_errno) {
    die("Koneksi gagal: " . $mysqli->connect_error);
}
$mysqli->set_charset("utf8");
?>
