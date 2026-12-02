<?php
session_start();

$server   = "localhost";
$user     = "root";
$password = "";
$database = "multi_user";

$koneksi = mysqli_connect($server, $user, $password, $database);

if (!$koneksi) {
    die("Gagal terhubung dengan database: " . mysqli_connect_error());
}

// escape output supaya aman dari XSS
function e($teks) {
    return htmlspecialchars($teks, ENT_QUOTES, 'UTF-8');
}

// harus sudah login (level apa saja)
function wajib_login() {
    if (!isset($_SESSION['level'])) {
        header("Location: index.php?pesan=belum_login");
        exit;
    }
}

// harus login DAN levelnya cocok, contoh: wajib_level('admin');
function wajib_level($level_boleh) {
    wajib_login();
    if ($_SESSION['level'] != $level_boleh) {
        header("Location: index.php?pesan=dilarang");
        exit;
    }
}

// simpan riwayat aktivitas ke tabel aktivitas
function catat_aktivitas($koneksi, $teks) {
    $user = isset($_SESSION['username']) ? $_SESSION['username'] : '-';
    $stmt = mysqli_prepare($koneksi, "INSERT INTO aktivitas (username, keterangan) VALUES (?, ?)");
    mysqli_stmt_bind_param($stmt, "ss", $user, $teks);
    mysqli_stmt_execute($stmt);
}

// ambil inisial nama, contoh "Budi Pegawai" -> "BP"
function inisial($nama) {
    $kata = explode(" ", trim($nama));
    $hasil = strtoupper(substr($kata[0], 0, 1));
    if (count($kata) > 1) {
        $hasil .= strtoupper(substr($kata[1], 0, 1));
    }
    return $hasil;
}

// pesan singkat yang muncul sekali setelah redirect
function flash($pesan, $jenis = 'sukses') {
    $_SESSION['flash'] = array($jenis, $pesan);
}
?>
