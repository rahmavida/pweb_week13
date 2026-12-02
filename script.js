// buka/tutup menu di layar kecil
function toggleMenu() {
    document.getElementById('menu').classList.toggle('buka');
}

// pesan flash hilang sendiri setelah 4 detik
var flash = document.querySelector('.flash');
if (flash) {
    setTimeout(function () { flash.style.display = 'none'; }, 4000);
}

// pencarian langsung di tabel pengguna
var cari = document.getElementById('cari');
if (cari) {
    cari.addEventListener('keyup', function () {
        var kata = cari.value.toLowerCase();
        var baris = document.querySelectorAll('#tabelPengguna tbody tr');
        baris.forEach(function (tr) {
            tr.style.display = tr.innerText.toLowerCase().indexOf(kata) > -1 ? '' : 'none';
        });
    });
}

// modal tambah / edit pengguna
function bukaTambah() {
    document.getElementById('judulModal').innerText = 'Tambah Pengguna';
    document.getElementById('fAksi').value = 'tambah';
    document.getElementById('fId').value = 0;
    document.getElementById('fNama').value = '';
    document.getElementById('fUsername').value = '';
    document.getElementById('fPassword').value = '';
    document.getElementById('fPassword').required = true;
    document.getElementById('fPassword').placeholder = 'minimal 6 karakter';
    document.getElementById('fLevel').value = 'pegawai';
    document.getElementById('fLevel').disabled = false;
    document.getElementById('modal').classList.add('tampil');
}

function bukaEdit(tombol) {
    document.getElementById('judulModal').innerText = 'Edit Pengguna';
    document.getElementById('fAksi').value = 'edit';
    document.getElementById('fId').value = tombol.dataset.id;
    document.getElementById('fNama').value = tombol.dataset.nama;
    document.getElementById('fUsername').value = tombol.dataset.username;
    document.getElementById('fPassword').value = '';
    document.getElementById('fPassword').required = false;
    document.getElementById('fPassword').placeholder = 'kosongkan jika tidak diganti';
    document.getElementById('fLevel').value = tombol.dataset.level;
    // level akun sendiri tidak boleh diubah
    document.getElementById('fLevel').disabled = (tombol.dataset.diri == '1');
    document.getElementById('modal').classList.add('tampil');
}

function tutupModal() {
    document.getElementById('modal').classList.remove('tampil');
}

// klik area gelap di luar kotak = tutup modal
var modal = document.getElementById('modal');
if (modal) {
    modal.addEventListener('click', function (ev) {
        if (ev.target === modal) { tutupModal(); }
    });
}

// checklist tugas (halaman pegawai)
var cekList = document.getElementById('cekList');
if (cekList) {
    cekList.addEventListener('change', function () {
        var semua = cekList.querySelectorAll('input[type=checkbox]');
        var selesai = 0;
        semua.forEach(function (c) {
            c.parentElement.classList.toggle('selesai', c.checked);
            if (c.checked) { selesai++; }
        });
        document.getElementById('progres').innerText = selesai + ' dari ' + semua.length + ' tugas selesai';
    });
}
