<?php
include("koneksi.php");
wajib_level('pengurus');

$judul = "Dasbor Pengurus";
$menu  = "dasbor";

$q = mysqli_query($koneksi, "SELECT COUNT(*) AS total FROM user WHERE level = 'pegawai'");
$jml_pegawai = mysqli_fetch_assoc($q)['total'];

$stmt = mysqli_prepare($koneksi, "SELECT * FROM aktivitas WHERE username = ? ORDER BY id DESC LIMIT 5");
mysqli_stmt_bind_param($stmt, "s", $_SESSION['username']);
mysqli_stmt_execute($stmt);
$aktivitas = mysqli_stmt_get_result($stmt);

include("layout_atas.php");
?>

<div class="hero">
    <small>DASBOR PENGURUS</small>
    <h1>Halo, <?php echo e($_SESSION['nama']); ?>.</h1>
    <p>Pantau kegiatan dan kinerja pegawai.</p>
</div>

<div class="grid-ringkas">
    <div class="kartu-ringkas r-zaitun">
        <div><b><?php echo $jml_pegawai; ?></b><small>Pegawai terdaftar</small></div>
    </div>
    <div class="kartu-ringkas r-krem">
        <div><b>-</b><small>Laporan kegiatan</small></div>
    </div>
</div>

<div class="kartu">
    <h3>Aktivitas saya</h3>
    <ul class="daftar-aktivitas">
        <?php while ($a = mysqli_fetch_assoc($aktivitas)): ?>
            <li><?php echo e($a['keterangan']); ?>
                <small><?php echo date('d M Y, H:i', strtotime($a['waktu'])); ?></small>
            </li>
        <?php endwhile; ?>
    </ul>
</div>

<?php include("layout_bawah.php"); ?>
