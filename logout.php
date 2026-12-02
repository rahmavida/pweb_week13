<?php
include("koneksi.php");

if (isset($_SESSION['username'])) {
    catat_aktivitas($koneksi, "Logout dari sistem");
}

session_destroy();
header("Location: index.php?pesan=logout");
exit;
?>
