<?php
session_start();
require 'koneksi.php';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $user = $_POST['username'] ?? '';
    $pass = $_POST['password'] ?? '';

    $sql = "SELECT id_petugas, username, password, nama FROM petugas WHERE username = ?";
    $stmt = $mysqli->prepare($sql);
    $stmt->bind_param('s', $user);
    $stmt->execute();
    $res = $stmt->get_result();

    if ($row = $res->fetch_assoc()) {
        // contoh verif md5 atau plain; jika pakai password_hash, pakai password_verify
        if ($row['password'] === $pass) {

            $_SESSION['id_petugas'] = $row['id_petugas'];
            $_SESSION['nama_petugas'] = $row['nama'];
            header('Location: index.php');
            exit;
        }
    }
    $error = "Username atau password salah";
}
?>
<!doctype html>
<html>
<head><title>Login</title></head>
<body>
<h2>Login</h2>
<?php if(!empty($error)) echo "<p style='color:red'>$error</p>"; ?>
<form method="post">
    Username: <input name="username"><br>
    Password: <input type="password" name="password"><br>
    <button>Login</button>
</form>
</body>
</html>
