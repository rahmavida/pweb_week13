<?php
include("koneksi.php");
wajib_level('admin');

$judul = "Dasbor Admin";
$menu  = "dasbor";

// hitung jumlah akun per level
$jumlah = array('admin' => 0, 'pegawai' => 0, 'pengurus' => 0);
$q = mysqli_query($koneksi, "SELECT level, COUNT(*) AS total FROM user GROUP BY level");
while ($r = mysqli_fetch_assoc($q)) {
    $jumlah[$r['level']] = $r['total'];
}
$total = array_sum($jumlah);

// 5 aktivitas terakhir
$aktivitas = mysqli_query($koneksi, "SELECT * FROM aktivitas ORDER BY id DESC LIMIT 5");

include("layout_atas.php");
?>

<div class="hero">
    <small>DASBOR ADMIN</small>
    <h1>Halo, <?php echo e($_SESSION['nama']); ?>.</h1>
    <p>Kelola hak akses dan pantau aktivitas akun.</p>
    <a href="pengguna.php" class="btn btn-terang">Kelola pengguna</a>
</div>

<div class="judul-bagian">
    <h3>Ringkasan pengguna</h3>
    <span><?php echo $total; ?> akun terdaftar</span>
</div>

<div class="grid-ringkas">
    <a href="pengguna.php?level=admin" class="kartu-ringkas r-marun">
        <div><b><?php echo $jumlah['admin']; ?></b><small>Admin</small></div>
    </a>
    <a href="pengguna.php?level=pegawai" class="kartu-ringkas r-zaitun">
        <div><b><?php echo $jumlah['pegawai']; ?></b><small>Pegawai</small></div>
    </a>
    <a href="pengguna.php?level=pengurus" class="kartu-ringkas r-krem">
        <div><b><?php echo $jumlah['pengurus']; ?></b><small>Pengurus</small></div>
    </a>
</div>

<div class="kartu">
    <h3>Aktivitas terbaru</h3>
    <?php if (mysqli_num_rows($aktivitas) == 0): ?>
        <p class="redup">Belum ada aktivitas.</p>
    <?php else: ?>
        <ul class="daftar-aktivitas">
            <?php while ($a = mysqli_fetch_assoc($aktivitas)): ?>
                <li>
                    <b><?php echo e($a['username']); ?></b> — <?php echo e($a['keterangan']); ?>
                    <small><?php echo date('d M Y, H:i', strtotime($a['waktu'])); ?></small>
                </li>
            <?php endwhile; ?>
        </ul>
    <?php endif; ?>
</div>

<?php include("layout_bawah.php"); ?>
