<?php
// logout.php (🟦 ulok)
session_start();
session_destroy();
header('Location: login2.php');
exit;
?>
