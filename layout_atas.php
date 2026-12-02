<?php
// dipakai semua halaman dashboard. Isi dulu $judul dan $menu sebelum include.
wajib_login();
$level = $_SESSION['level'];
if (!isset($judul)) { $judul = "Dasbor"; }
if (!isset($menu))  { $menu = ""; }

$menu_list = array();
$menu_list['dasbor'] = array("Dasbor", "halaman_" . $level . ".php");
if ($level == "admin") {
    $menu_list['pengguna'] = array("Pengguna", "pengguna.php");
}
$menu_list['profil'] = array("Profil Saya", "profil.php");
?>
<!DOCTYPE html>
<html>
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title><?php echo e($judul); ?> | Multi User</title>
    <link href="https://fonts.googleapis.com/css2?family=DM+Sans:wght@400;500;700&family=Fraunces:ital,wght@1,600;1,700&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="style.css">
</head>
<body>

<header class="navbar">
    <a class="brand" href="halaman_<?php echo $level; ?>.php">Multi User</a>

    <nav class="menu" id="menu">
        <?php foreach ($menu_list as $kode => $m): ?>
            <a href="<?php echo $m[1]; ?>" class="<?php echo ($menu == $kode) ? 'aktif' : ''; ?>"><?php echo $m[0]; ?></a>
        <?php endforeach; ?>
    </nav>

    <div class="kanan">
        <div class="user-chip">
            <div class="avatar"><?php echo e(inisial($_SESSION['nama'])); ?></div>
            <div>
                <b><?php echo e($_SESSION['nama']); ?></b>
                <small><?php echo e(ucfirst($level)); ?></small>
            </div>
        </div>
        <a href="logout.php" class="link-keluar" onclick="return confirm('Yakin mau keluar?')">Keluar</a>
    </div>

    <button class="hamburger" onclick="toggleMenu()">Menu</button>
</header>

<main class="konten">
    <?php
    if (isset($_SESSION['flash'])) {
        echo "<div class='flash " . e($_SESSION['flash'][0]) . "'>" . e($_SESSION['flash'][1]) . "</div>";
        unset($_SESSION['flash']);
    }
    ?>
