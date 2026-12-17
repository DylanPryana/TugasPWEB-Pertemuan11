<?php
include("../config.php");
cek_login('siswa');
$judul = "Biodata & Pilihan Jurusan";
$root = "../";

$user_id = $_SESSION['user_id'];

// cek siswa ini udah pernah isi biodata atau belum
$stmt = mysqli_prepare($db, "SELECT * FROM pendaftaran WHERE user_id = ?");
mysqli_stmt_bind_param($stmt, "i", $user_id);
mysqli_stmt_execute($stmt);
$data = mysqli_fetch_assoc(mysqli_stmt_get_result($stmt));

// kalau udah terverifikasi, biodata udah ga boleh diubah
$boleh_edit = !$data || $data['status_verifikasi'] != 'terverifikasi';

$daftar_jurusan = mysqli_query($db, "SELECT * FROM jurusan ORDER BY id");
$daftar_agama = ["Islam", "Kristen", "Katolik", "Hindu", "Buddha", "Konghucu"];
$error = "";

if (isset($_POST['simpan']) && $boleh_edit) {
    // ambil semua inputan
    $nisn = trim($_POST['nisn']);
    $nama_lengkap = trim($_POST['nama_lengkap']);
    $tempat_lahir = trim($_POST['tempat_lahir']);
    $tanggal_lahir = $_POST['tanggal_lahir'];
    $jk = $_POST['jenis_kelamin'] ?? '';
    $agama = $_POST['agama'];
    $alamat = trim($_POST['alamat']);
    $no_hp = trim($_POST['no_hp']);
    $asal_sekolah = trim($_POST['asal_sekolah']);
    $nama_ortu = trim($_POST['nama_ortu']);
    $no_hp_ortu = trim($_POST['no_hp_ortu']);
    $nilai = $_POST['nilai_rata'];
    $jurusan_id = (int) $_POST['jurusan_id'];

    // cek jurusan yang dipilih beneran ada
    $cek = mysqli_prepare($db, "SELECT id FROM jurusan WHERE id = ?");
    mysqli_stmt_bind_param($cek, "i", $jurusan_id);
    mysqli_stmt_execute($cek);
    mysqli_stmt_store_result($cek);

    // validasi
    if (!ctype_digit($nisn) || strlen($nisn) != 10) {
        $error = "NISN harus 10 digit angka!";
    } elseif ($nama_lengkap == "" || $tempat_lahir == "" || $tanggal_lahir == "" || $alamat == "" || $asal_sekolah == "" || $nama_ortu == "") {
        $error = "Semua kolom wajib diisi!";
    } elseif ($jk != "laki-laki" && $jk != "perempuan") {
        $error = "Pilih jenis kelamin!";
    } elseif (!in_array($agama, $daftar_agama)) {
        $error = "Pilih agama!";
    } elseif (!ctype_digit($no_hp) || !ctype_digit($no_hp_ortu)) {
        $error = "Nomor HP hanya boleh angka!";
    } elseif (!is_numeric($nilai) || $nilai < 0 || $nilai > 100) {
        $error = "Nilai rata-rata harus antara 0 sampai 100!";
    } elseif (mysqli_stmt_num_rows($cek) == 0) {
        $error = "Pilih jurusan yang tersedia!";
    } else {
        if (!$data) {
            // belum pernah isi -> INSERT
            $sql = "INSERT INTO pendaftaran (user_id, nisn, nama_lengkap, tempat_lahir, tanggal_lahir, jenis_kelamin, agama, alamat, no_hp, asal_sekolah, nama_ortu, no_hp_ortu, nilai_rata, jurusan_id)
                    VALUES (?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?)";
            $stmt = mysqli_prepare($db, $sql);
            mysqli_stmt_bind_param($stmt, "isssssssssssdi", $user_id, $nisn, $nama_lengkap, $tempat_lahir, $tanggal_lahir, $jk, $agama, $alamat, $no_hp, $asal_sekolah, $nama_ortu, $no_hp_ortu, $nilai, $jurusan_id);
            mysqli_stmt_execute($stmt);

            // bikin nomor pendaftaran dari id, contoh: PPDB20260005
            $id_baru = mysqli_insert_id($db);
            $no_pendaftaran = "PPDB" . date('Y') . sprintf("%04d", $id_baru);
            $stmt = mysqli_prepare($db, "UPDATE pendaftaran SET no_pendaftaran = ? WHERE id = ?");
            mysqli_stmt_bind_param($stmt, "si", $no_pendaftaran, $id_baru);
            mysqli_stmt_execute($stmt);

            // catat di riwayat
            catat_riwayat($db, $id_baru, null, 'menunggu', 'Pendaftaran dikirim oleh calon siswa', null);
        } else {
            // udah pernah isi -> UPDATE, status balik ke menunggu biar dicek ulang
            $sql = "UPDATE pendaftaran SET nisn = ?, nama_lengkap = ?, tempat_lahir = ?, tanggal_lahir = ?, jenis_kelamin = ?, agama = ?, alamat = ?, no_hp = ?, asal_sekolah = ?, nama_ortu = ?, no_hp_ortu = ?, nilai_rata = ?, jurusan_id = ?,
                    status_verifikasi = 'menunggu', catatan_admin = NULL, status_seleksi = 'belum'
                    WHERE user_id = ?";
            $stmt = mysqli_prepare($db, $sql);
            mysqli_stmt_bind_param($stmt, "sssssssssssdii", $nisn, $nama_lengkap, $tempat_lahir, $tanggal_lahir, $jk, $agama, $alamat, $no_hp, $asal_sekolah, $nama_ortu, $no_hp_ortu, $nilai, $jurusan_id, $user_id);
            mysqli_stmt_execute($stmt);

            // kalau sebelumnya ditolak, catat kalau siswa udah memperbaiki data
            if ($data['status_verifikasi'] == 'ditolak') {
                catat_riwayat($db, $data['id'], 'ditolak', 'menunggu', 'Biodata diperbaiki oleh calon siswa', null);
            }
        }

        header("Location: dashboard.php?status=biodata-sukses");
        exit;
    }
}

// isi form: pakai inputan terakhir kalau ada error, kalau ga ya pakai data dari database
if (isset($_POST['simpan'])) {
    $isi = $_POST;
} elseif ($data) {
    $isi = $data;
} else {
    $isi = ['nama_lengkap' => $_SESSION['nama']];
}

include("../includes/header.php");
?>

<h3 class="mb-3">Biodata & Pilihan Jurusan</h3>

<?php if (!$boleh_edit): ?>
    <div class="alert alert-info">Data kamu sudah <b>terverifikasi</b>, jadi biodata tidak bisa diubah lagi.</div>
<?php endif; ?>

<?php if ($error != ""): ?>
    <div class="alert alert-danger"><?php echo $error ?></div>
<?php endif; ?>

<form method="POST">
    <fieldset <?php echo $boleh_edit ? '' : 'disabled' ?>>

    <div class="card mb-3">
        <div class="card-header fw-bold">Data Diri</div>
        <div class="card-body row g-3">
            <div class="col-md-6">
                <label class="form-label">NISN</label>
                <input type="text" name="nisn" class="form-control" maxlength="10" placeholder="10 digit angka" value="<?php echo aman($isi['nisn'] ?? '') ?>" required>
            </div>
            <div class="col-md-6">
                <label class="form-label">Nama Lengkap</label>
                <input type="text" name="nama_lengkap" class="form-control" value="<?php echo aman($isi['nama_lengkap'] ?? '') ?>" required>
            </div>
            <div class="col-md-6">
                <label class="form-label">Tempat Lahir</label>
                <input type="text" name="tempat_lahir" class="form-control" value="<?php echo aman($isi['tempat_lahir'] ?? '') ?>" required>
            </div>
            <div class="col-md-6">
                <label class="form-label">Tanggal Lahir</label>
                <input type="date" name="tanggal_lahir" class="form-control" value="<?php echo aman($isi['tanggal_lahir'] ?? '') ?>" required>
            </div>
            <div class="col-md-6">
                <label class="form-label d-block">Jenis Kelamin</label>
                <?php $jk = $isi['jenis_kelamin'] ?? ''; ?>
                <div class="form-check form-check-inline">
                    <input class="form-check-input" type="radio" name="jenis_kelamin" value="laki-laki" id="jk1" <?php echo ($jk == 'laki-laki') ? 'checked' : '' ?> required>
                    <label class="form-check-label" for="jk1">Laki-laki</label>
                </div>
                <div class="form-check form-check-inline">
                    <input class="form-check-input" type="radio" name="jenis_kelamin" value="perempuan" id="jk2" <?php echo ($jk == 'perempuan') ? 'checked' : '' ?>>
                    <label class="form-check-label" for="jk2">Perempuan</label>
                </div>
            </div>
            <div class="col-md-6">
                <label class="form-label">Agama</label>
                <select name="agama" class="form-select" required>
                    <option value="">-- Pilih Agama --</option>
                    <?php foreach ($daftar_agama as $agama): ?>
                        <option <?php echo (($isi['agama'] ?? '') == $agama) ? 'selected' : '' ?>><?php echo $agama ?></option>
                    <?php endforeach; ?>
                </select>
            </div>
            <div class="col-12">
                <label class="form-label">Alamat</label>
                <textarea name="alamat" class="form-control" rows="2" required><?php echo aman($isi['alamat'] ?? '') ?></textarea>
            </div>
            <div class="col-md-6">
                <label class="form-label">No. HP</label>
                <input type="text" name="no_hp" class="form-control" maxlength="15" value="<?php echo aman($isi['no_hp'] ?? '') ?>" required>
            </div>
            <div class="col-md-6">
                <label class="form-label">Asal Sekolah (SMP/MTs)</label>
                <input type="text" name="asal_sekolah" class="form-control" value="<?php echo aman($isi['asal_sekolah'] ?? '') ?>" required>
            </div>
        </div>
    </div>

    <div class="card mb-3">
        <div class="card-header fw-bold">Data Orang Tua / Wali</div>
        <div class="card-body row g-3">
            <div class="col-md-6">
                <label class="form-label">Nama Orang Tua / Wali</label>
                <input type="text" name="nama_ortu" class="form-control" value="<?php echo aman($isi['nama_ortu'] ?? '') ?>" required>
            </div>
            <div class="col-md-6">
                <label class="form-label">No. HP Orang Tua / Wali</label>
                <input type="text" name="no_hp_ortu" class="form-control" maxlength="15" value="<?php echo aman($isi['no_hp_ortu'] ?? '') ?>" required>
            </div>
        </div>
    </div>

    <div class="card mb-3">
        <div class="card-header fw-bold">Nilai & Pilihan Jurusan</div>
        <div class="card-body row g-3">
            <div class="col-md-6">
                <label class="form-label">Nilai Rata-rata Rapor</label>
                <input type="number" name="nilai_rata" class="form-control" step="0.01" min="0" max="100" value="<?php echo aman($isi['nilai_rata'] ?? '') ?>" required>
                <div class="form-text">Nilai dipakai untuk perankingan saat seleksi.</div>
            </div>
            <div class="col-md-6">
                <label class="form-label">Jurusan Pilihan</label>
                <select name="jurusan_id" class="form-select" required>
                    <option value="">-- Pilih Jurusan --</option>
                    <?php while ($j = mysqli_fetch_assoc($daftar_jurusan)): ?>
                        <option value="<?php echo $j['id'] ?>" <?php echo (($isi['jurusan_id'] ?? '') == $j['id']) ? 'selected' : '' ?>>
                            <?php echo aman($j['kode'] . " - " . $j['nama']) ?> (kuota <?php echo $j['kuota'] ?>)
                        </option>
                    <?php endwhile; ?>
                </select>
            </div>
        </div>
    </div>

    <button type="submit" name="simpan" class="btn btn-primary">Simpan Biodata</button>
    </fieldset>
    <a href="dashboard.php" class="btn btn-secondary">Kembali</a>
</form>

<?php include("../includes/footer.php"); ?>
