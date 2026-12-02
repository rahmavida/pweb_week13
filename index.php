<?php
include("koneksi.php");

// kalau sudah login, langsung arahkan ke dashboard-nya
if (isset($_SESSION['level'])) {
    header("Location: halaman_" . $_SESSION['level'] . ".php");
    exit;
}

$pesan = "";
if (isset($_GET['pesan'])) {
    if ($_GET['pesan'] == "gagal") {
        $pesan = "Login gagal! Username atau password salah.";
    } else if ($_GET['pesan'] == "logout") {
        $pesan = "Kamu sudah logout.";
    } else if ($_GET['pesan'] == "belum_login") {
        $pesan = "Silakan login dulu.";
    } else if ($_GET['pesan'] == "dilarang") {
        $pesan = "Kamu tidak punya hak akses ke halaman itu.";
    }
}
?>
<!DOCTYPE html>
<html>
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Login Multi User</title>
    <link href="https://fonts.googleapis.com/css2?family=DM+Sans:wght@400;500;700&family=Fraunces:ital,wght@1,600;1,700&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="style.css">
</head>
<body>
    <div class="kotak">
        <h2>Login</h2>
        <p class="sub">Login Multi User Level</p>

        <?php if ($pesan != ""): ?>
            <p class="pesan"><?php echo e($pesan); ?></p>
        <?php endif; ?>

        <form action="cek_login.php" method="POST">
            <label>Username</label>
            <input type="text" name="username" placeholder="username" required>

            <label>Password</label>
            <input type="password" name="password" placeholder="password" required>

            <input type="submit" value="LOGIN" class="tombol">
        </form>
    </div>
</body>
</html>
