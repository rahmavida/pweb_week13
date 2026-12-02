<?php
include("koneksi.php");

if (!isset($_POST['username']) || !isset($_POST['password'])) {
    header("Location: index.php");
    exit;
}

$username = $_POST['username'];
$password = $_POST['password'];

// cari user berdasarkan username (pakai prepared statement)
$stmt = mysqli_prepare($koneksi, "SELECT id, nama, password, level FROM user WHERE username = ?");
mysqli_stmt_bind_param($stmt, "s", $username);
mysqli_stmt_execute($stmt);
$hasil = mysqli_stmt_get_result($stmt);
$data = mysqli_fetch_assoc($hasil);

// cek apakah user ada dan password-nya cocok dengan hash
if ($data && password_verify($password, $data['password'])) {

    // simpan data penting ke session
    $_SESSION['id']       = $data['id'];
    $_SESSION['nama']     = $data['nama'];
    $_SESSION['username'] = $username;
    $_SESSION['level']    = $data['level'];

    catat_aktivitas($koneksi, "Login ke sistem");

    // arahkan sesuai level
    if ($data['level'] == "admin") {
        header("Location: halaman_admin.php");
    } else if ($data['level'] == "pegawai") {
        header("Location: halaman_pegawai.php");
    } else if ($data['level'] == "pengurus") {
        header("Location: halaman_pengurus.php");
    } else {
        header("Location: index.php?pesan=gagal");
    }

} else {
    header("Location: index.php?pesan=gagal");
}
?>
