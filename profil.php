<?php
include("koneksi.php");
wajib_login();

$judul = "Profil Saya";
$menu  = "profil";
$id    = $_SESSION['id'];

if ($_SERVER['REQUEST_METHOD'] == 'POST') {

    if ($_POST['aksi'] == 'nama') {
        $nama = trim($_POST['nama']);
        if ($nama == "") {
            flash("Nama tidak boleh kosong.", "gagal");
        } else {
            $stmt = mysqli_prepare($koneksi, "UPDATE user SET nama = ? WHERE id = ?");
            mysqli_stmt_bind_param($stmt, "si", $nama, $id);
            mysqli_stmt_execute($stmt);
            $_SESSION['nama'] = $nama;
            catat_aktivitas($koneksi, "Mengubah nama profil");
            flash("Nama berhasil diubah.");
        }

    } else if ($_POST['aksi'] == 'password') {
        $lama = $_POST['password_lama'];
        $baru = $_POST['password_baru'];
        $ulang = $_POST['password_ulang'];

        $stmt = mysqli_prepare($koneksi, "SELECT password FROM user WHERE id = ?");
        mysqli_stmt_bind_param($stmt, "i", $id);
        mysqli_stmt_execute($stmt);
        $data = mysqli_fetch_assoc(mysqli_stmt_get_result($stmt));

        if (!password_verify($lama, $data['password'])) {
            flash("Password lama salah.", "gagal");
        } else if (strlen($baru) < 6) {
            flash("Password baru minimal 6 karakter.", "gagal");
        } else if ($baru != $ulang) {
            flash("Konfirmasi password tidak sama.", "gagal");
        } else {
            $hash = password_hash($baru, PASSWORD_DEFAULT);
            $stmt = mysqli_prepare($koneksi, "UPDATE user SET password = ? WHERE id = ?");
            mysqli_stmt_bind_param($stmt, "si", $hash, $id);
            mysqli_stmt_execute($stmt);
            catat_aktivitas($koneksi, "Mengganti password");
            flash("Password berhasil diganti.");
        }
    }

    header("Location: profil.php");
    exit;
}

include("layout_atas.php");
?>

<div class="grid-dua">
    <div class="kartu">
        <h3>Data akun</h3>
        <p class="redup">Username dan level hanya bisa diubah oleh admin.</p>
        <form method="POST">
            <input type="hidden" name="aksi" value="nama">
            <label>Username</label>
            <input type="text" value="<?php echo e($_SESSION['username']); ?>" disabled>
            <label>Level</label>
            <input type="text" value="<?php echo e($_SESSION['level']); ?>" disabled>
            <label>Nama</label>
            <input type="text" name="nama" value="<?php echo e($_SESSION['nama']); ?>" required>
            <p><button class="btn" type="submit">Simpan nama</button></p>
        </form>
    </div>

    <div class="kartu">
        <h3>Ganti password</h3>
        <form method="POST">
            <input type="hidden" name="aksi" value="password">
            <label>Password lama</label>
            <input type="password" name="password_lama" required>
            <label>Password baru</label>
            <input type="password" name="password_baru" required>
            <label>Ulangi password baru</label>
            <input type="password" name="password_ulang" required>
            <p><button class="btn" type="submit">Ganti password</button></p>
        </form>
    </div>
</div>

<?php include("layout_bawah.php"); ?>
