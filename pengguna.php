<?php
include("koneksi.php");
wajib_level('admin');

$judul = "Kelola Pengguna";
$menu  = "pengguna";
$level_valid = array('admin', 'pegawai', 'pengurus');

// cek apakah username sudah dipakai (selain id tertentu)
function username_ada($koneksi, $username, $id = 0) {
    $stmt = mysqli_prepare($koneksi, "SELECT id FROM user WHERE username = ? AND id != ?");
    mysqli_stmt_bind_param($stmt, "si", $username, $id);
    mysqli_stmt_execute($stmt);
    $hasil = mysqli_stmt_get_result($stmt);
    return mysqli_num_rows($hasil) > 0;
}

// ===== proses form (tambah / edit / hapus) =====
if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    $aksi = $_POST['aksi'];

    if ($aksi == 'tambah' || $aksi == 'edit') {
        $id       = (int) $_POST['id'];
        $nama     = trim($_POST['nama']);
        $username = trim($_POST['username']);
        $pass     = $_POST['password'];
        $lv       = $_POST['level'];

        if ($nama == "" || $username == "" || !in_array($lv, $level_valid)) {
            flash("Data belum lengkap atau tidak valid.", "gagal");
        } else if (username_ada($koneksi, $username, $id)) {
            flash("Username '" . $username . "' sudah dipakai.", "gagal");
        } else if ($aksi == 'tambah') {
            if (strlen($pass) < 6) {
                flash("Password minimal 6 karakter.", "gagal");
            } else {
                $hash = password_hash($pass, PASSWORD_DEFAULT);
                $stmt = mysqli_prepare($koneksi, "INSERT INTO user (nama, username, password, level) VALUES (?, ?, ?, ?)");
                mysqli_stmt_bind_param($stmt, "ssss", $nama, $username, $hash, $lv);
                mysqli_stmt_execute($stmt);
                catat_aktivitas($koneksi, "Menambah pengguna " . $username);
                flash("Pengguna berhasil ditambahkan.");
            }
        } else {
            // edit: admin tidak boleh mengubah level akunnya sendiri
            if ($id == $_SESSION['id']) {
                $lv = $_SESSION['level'];
            }
            if ($pass != "") {
                if (strlen($pass) < 6) {
                    flash("Password minimal 6 karakter.", "gagal");
                    header("Location: pengguna.php");
                    exit;
                }
                $hash = password_hash($pass, PASSWORD_DEFAULT);
                $stmt = mysqli_prepare($koneksi, "UPDATE user SET nama=?, username=?, level=?, password=? WHERE id=?");
                mysqli_stmt_bind_param($stmt, "ssssi", $nama, $username, $lv, $hash, $id);
            } else {
                $stmt = mysqli_prepare($koneksi, "UPDATE user SET nama=?, username=?, level=? WHERE id=?");
                mysqli_stmt_bind_param($stmt, "sssi", $nama, $username, $lv, $id);
            }
            mysqli_stmt_execute($stmt);
            if ($id == $_SESSION['id']) {
                $_SESSION['nama'] = $nama;
                $_SESSION['username'] = $username;
            }
            catat_aktivitas($koneksi, "Mengubah pengguna " . $username);
            flash("Data pengguna berhasil diubah.");
        }

    } else if ($aksi == 'hapus') {
        $id = (int) $_POST['id'];
        if ($id == $_SESSION['id']) {
            flash("Kamu tidak bisa menghapus akunmu sendiri.", "gagal");
        } else {
            $stmt = mysqli_prepare($koneksi, "DELETE FROM user WHERE id = ?");
            mysqli_stmt_bind_param($stmt, "i", $id);
            mysqli_stmt_execute($stmt);
            catat_aktivitas($koneksi, "Menghapus pengguna dengan id " . $id);
            flash("Pengguna berhasil dihapus.");
        }
    }

    header("Location: pengguna.php");
    exit;
}

// ===== tampilkan data =====
$filter = isset($_GET['level']) ? $_GET['level'] : "";
if (in_array($filter, $level_valid)) {
    $stmt = mysqli_prepare($koneksi, "SELECT * FROM user WHERE level = ? ORDER BY id");
    mysqli_stmt_bind_param($stmt, "s", $filter);
    mysqli_stmt_execute($stmt);
    $query = mysqli_stmt_get_result($stmt);
} else {
    $filter = "";
    $query = mysqli_query($koneksi, "SELECT * FROM user ORDER BY id");
}

include("layout_atas.php");
?>

<div class="kartu">
    <div class="baris-atas">
        <h3>Daftar pengguna</h3>
        <button class="btn" onclick="bukaTambah()">+ Tambah Pengguna</button>
    </div>

    <div class="alat">
        <input type="text" id="cari" placeholder="Cari nama atau username...">
        <div class="chip-filter">
            <a href="pengguna.php" class="<?php echo ($filter == '') ? 'aktif' : ''; ?>">Semua</a>
            <?php foreach ($level_valid as $lv): ?>
                <a href="pengguna.php?level=<?php echo $lv; ?>" class="<?php echo ($filter == $lv) ? 'aktif' : ''; ?>"><?php echo ucfirst($lv); ?></a>
            <?php endforeach; ?>
        </div>
    </div>

    <div class="tabel-scroll">
        <table id="tabelPengguna">
            <thead>
                <tr><th>No</th><th>Pengguna</th><th>Username</th><th>Level</th><th>Tindakan</th></tr>
            </thead>
            <tbody>
                <?php $no = 1; while ($u = mysqli_fetch_assoc($query)): ?>
                <tr>
                    <td><?php echo $no++; ?></td>
                    <td>
                        <div class="sel-nama">
                            <div class="avatar kecil"><?php echo e(inisial($u['nama'])); ?></div>
                            <?php echo e($u['nama']); ?>
                        </div>
                    </td>
                    <td><?php echo e($u['username']); ?></td>
                    <td><span class="badge b-<?php echo e($u['level']); ?>"><?php echo e($u['level']); ?></span></td>
                    <td>
                        <button class="btn-edit"
                            data-id="<?php echo (int)$u['id']; ?>"
                            data-nama="<?php echo e($u['nama']); ?>"
                            data-username="<?php echo e($u['username']); ?>"
                            data-level="<?php echo e($u['level']); ?>"
                            data-diri="<?php echo ($u['id'] == $_SESSION['id']) ? '1' : '0'; ?>"
                            onclick="bukaEdit(this)">Edit</button>

                        <?php if ($u['id'] != $_SESSION['id']): ?>
                        <form method="POST" style="display:inline" onsubmit="return confirm('Hapus pengguna <?php echo e($u['username']); ?>?')">
                            <input type="hidden" name="aksi" value="hapus">
                            <input type="hidden" name="id" value="<?php echo (int)$u['id']; ?>">
                            <button class="btn-hapus" type="submit">Hapus</button>
                        </form>
                        <?php endif; ?>
                    </td>
                </tr>
                <?php endwhile; ?>
            </tbody>
        </table>
    </div>
</div>

<!-- modal tambah / edit -->
<div class="modal" id="modal">
    <div class="modal-isi">
        <h3 id="judulModal">Tambah Pengguna</h3>
        <form method="POST" action="pengguna.php">
            <input type="hidden" name="aksi" id="fAksi" value="tambah">
            <input type="hidden" name="id" id="fId" value="0">

            <label>Nama</label>
            <input type="text" name="nama" id="fNama" required>

            <label>Username</label>
            <input type="text" name="username" id="fUsername" required>

            <label>Password</label>
            <input type="password" name="password" id="fPassword" placeholder="minimal 6 karakter">

            <label>Level</label>
            <select name="level" id="fLevel">
                <?php foreach ($level_valid as $lv): ?>
                    <option value="<?php echo $lv; ?>"><?php echo ucfirst($lv); ?></option>
                <?php endforeach; ?>
            </select>

            <div class="modal-tombol">
                <button type="button" class="btn btn-abu" onclick="tutupModal()">Batal</button>
                <button type="submit" class="btn">Simpan</button>
            </div>
        </form>
    </div>
</div>

<?php include("layout_bawah.php"); ?>
