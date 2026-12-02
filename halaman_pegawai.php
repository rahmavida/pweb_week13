<?php
include("koneksi.php");
wajib_level('pegawai');

$judul = "Dasbor Pegawai";
$menu  = "dasbor";

// aktivitas milik user ini saja
$stmt = mysqli_prepare($koneksi, "SELECT * FROM aktivitas WHERE username = ? ORDER BY id DESC LIMIT 5");
mysqli_stmt_bind_param($stmt, "s", $_SESSION['username']);
mysqli_stmt_execute($stmt);
$aktivitas = mysqli_stmt_get_result($stmt);

include("layout_atas.php");
?>

<div class="hero">
    <small>DASBOR PEGAWAI</small>
    <h1>Halo, <?php echo e($_SESSION['nama']); ?>.</h1>
    <p>Selamat bekerja! Cek tugas harianmu di bawah ini.</p>
</div>

<div class="grid-dua">
    <div class="kartu">
        <h3>Tugas hari ini</h3>
        <p class="redup">Klik kotak untuk menandai tugas yang sudah selesai.</p>
        <ul class="cek-list" id="cekList">
            <li><label><input type="checkbox"> Mengelola data pekerjaan harian</label></li>
            <li><label><input type="checkbox"> Melihat jadwal kerja</label></li>
            <li><label><input type="checkbox"> Membuat laporan singkat</label></li>
        </ul>
        <p class="redup" id="progres">0 dari 3 tugas selesai</p>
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
</div>

<?php include("layout_bawah.php"); ?>
