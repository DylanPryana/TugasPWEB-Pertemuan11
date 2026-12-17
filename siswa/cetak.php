<?php
include("../config.php");
cek_login('siswa');
$judul = "Bukti Pendaftaran";
$root = "../";

$user_id = $_SESSION['user_id'];
$stmt = mysqli_prepare($db, "SELECT pendaftaran.*, jurusan.nama AS nama_jurusan, users.email
                             FROM pendaftaran
                             JOIN jurusan ON pendaftaran.jurusan_id = jurusan.id
                             JOIN users ON pendaftaran.user_id = users.id
                             WHERE user_id = ?");
mysqli_stmt_bind_param($stmt, "i", $user_id);
mysqli_stmt_execute($stmt);
$data = mysqli_fetch_assoc(mysqli_stmt_get_result($stmt));

// belum isi biodata -> belum ada yang bisa dicetak
if (!$data) {
    header("Location: dashboard.php");
    exit;
}

include("../includes/header.php");
?>

<div class="card mx-auto" style="max-width: 750px;">
    <div class="card-body p-4">
        <div class="text-center border-bottom pb-3 mb-3">
            <h4 class="fw-bold mb-0">SMK NUSANTARA</h4>
            <div>BUKTI PENDAFTARAN PPDB ONLINE</div>
            <div class="small">Tahun Ajaran 2027/2028</div>
        </div>

        <table class="table table-sm table-borderless">
            <tr><td width="220">No. Pendaftaran</td><td>: <b><?php echo aman($data['no_pendaftaran']) ?></b></td></tr>
            <tr><td>NISN</td><td>: <?php echo aman($data['nisn']) ?></td></tr>
            <tr><td>Nama Lengkap</td><td>: <?php echo aman($data['nama_lengkap']) ?></td></tr>
            <tr><td>Tempat, Tanggal Lahir</td><td>: <?php echo aman($data['tempat_lahir']) ?>, <?php echo date('d-m-Y', strtotime($data['tanggal_lahir'])) ?></td></tr>
            <tr><td>Jenis Kelamin</td><td>: <?php echo ucfirst($data['jenis_kelamin']) ?></td></tr>
            <tr><td>Agama</td><td>: <?php echo aman($data['agama']) ?></td></tr>
            <tr><td>Alamat</td><td>: <?php echo aman($data['alamat']) ?></td></tr>
            <tr><td>No. HP / Email</td><td>: <?php echo aman($data['no_hp']) ?> / <?php echo aman($data['email']) ?></td></tr>
            <tr><td>Asal Sekolah</td><td>: <?php echo aman($data['asal_sekolah']) ?></td></tr>
            <tr><td>Orang Tua / Wali</td><td>: <?php echo aman($data['nama_ortu']) ?> (<?php echo aman($data['no_hp_ortu']) ?>)</td></tr>
            <tr><td>Nilai Rata-rata</td><td>: <?php echo $data['nilai_rata'] ?></td></tr>
            <tr><td>Jurusan Pilihan</td><td>: <b><?php echo aman($data['nama_jurusan']) ?></b></td></tr>
            <tr><td>Kelengkapan Berkas</td><td>: <?php echo jumlah_berkas($db, $data['id']) ?> dari <?php echo count($daftar_berkas) ?> berkas</td></tr>
            <tr><td>Status Verifikasi</td><td>: <?php echo badge_verifikasi($data['status_verifikasi']) ?></td></tr>
            <tr><td>Tanggal Daftar</td><td>: <?php echo date('d-m-Y H:i', strtotime($data['tanggal_daftar'])) ?></td></tr>
        </table>

        <p class="small text-muted mt-3 mb-0">
            Simpan bukti ini dan bawa saat daftar ulang jika dinyatakan diterima.
        </p>
    </div>
</div>

<div class="text-center mt-3 d-print-none">
    <button onclick="window.print()" class="btn btn-success">Cetak / Simpan PDF</button>
    <a href="dashboard.php" class="btn btn-secondary">Kembali</a>
</div>

<?php include("../includes/footer.php"); ?>
