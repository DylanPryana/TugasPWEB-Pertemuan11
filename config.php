<?php
// mulai session buat nyimpen data login
// nama session dibedain biar ga ketuker sama aplikasi lain di localhost (misal versi pertemuan 10)
session_name("PPDB_NUSANTARA_V2");
session_start();

// setting koneksi database (default XAMPP: user root, password kosong)
$server = "localhost";
$user = "root";
$password = "";
$nama_database = "ppdb_smk_nusantara_v2";

$db = mysqli_connect($server, $user, $password, $nama_database);

if (!$db) {
    die("Gagal terhubung ke database: " . mysqli_connect_error());
}

// cek apakah user sudah login dan role-nya sesuai
// kalau belum login / role beda, lempar ke halaman login
function cek_login($role) {
    global $db;

    if (!isset($_SESSION['user_id']) || $_SESSION['role'] != $role) {
        header("Location: ../login.php");
        exit;
    }

    // pastiin akunnya masih ada di database (misal udah dihapus admin)
    $stmt = mysqli_prepare($db, "SELECT id FROM users WHERE id = ? AND role = ?");
    mysqli_stmt_bind_param($stmt, "is", $_SESSION['user_id'], $role);
    mysqli_stmt_execute($stmt);
    mysqli_stmt_store_result($stmt);

    if (mysqli_stmt_num_rows($stmt) == 0) {
        session_unset();
        session_destroy();
        header("Location: ../login.php");
        exit;
    }
}

// biar aman waktu nampilin data ke html
function aman($teks) {
    return htmlspecialchars($teks ?? '');
}

// label status verifikasi
function badge_verifikasi($status) {
    if ($status == 'terverifikasi') {
        return "<span class='badge bg-success'>Terverifikasi</span>";
    } elseif ($status == 'ditolak') {
        return "<span class='badge bg-danger'>Ditolak</span>";
    } else {
        return "<span class='badge bg-warning text-dark'>Menunggu Verifikasi</span>";
    }
}

// label status seleksi
function badge_seleksi($status) {
    if ($status == 'diterima') {
        return "<span class='badge bg-success'>Diterima</span>";
    } elseif ($status == 'tidak_diterima') {
        return "<span class='badge bg-danger'>Tidak Diterima</span>";
    } else {
        return "<span class='badge bg-secondary'>Belum Diseleksi</span>";
    }
}

// folder tempat nyimpen berkas upload siswa
$folder_upload = __DIR__ . "/uploads/";

// daftar berkas yang wajib diupload
$daftar_berkas = [
    'kk'    => 'Kartu Keluarga',
    'akta'  => 'Akta Kelahiran',
    'rapor' => 'Rapor SMP/MTs',
    'foto'  => 'Pas Foto',
];

// nyatet setiap perubahan status ke tabel riwayat_status
// $admin_id = null kalau perubahannya dari siswa sendiri
function catat_riwayat($db, $pendaftaran_id, $status_lama, $status_baru, $catatan, $admin_id) {
    $stmt = mysqli_prepare($db, "INSERT INTO riwayat_status (pendaftaran_id, status_lama, status_baru, catatan, admin_id) VALUES (?, ?, ?, ?, ?)");
    mysqli_stmt_bind_param($stmt, "isssi", $pendaftaran_id, $status_lama, $status_baru, $catatan, $admin_id);
    mysqli_stmt_execute($stmt);
}

// nama status yang enak dibaca
function nama_status($status) {
    $nama = [
        'menunggu' => 'Menunggu Verifikasi',
        'terverifikasi' => 'Terverifikasi',
        'ditolak' => 'Ditolak',
    ];
    return $nama[$status] ?? '-';
}

// hitung berkas yang sudah diupload sama satu pendaftar
function jumlah_berkas($db, $pendaftaran_id) {
    $stmt = mysqli_prepare($db, "SELECT COUNT(*) FROM berkas WHERE pendaftaran_id = ?");
    mysqli_stmt_bind_param($stmt, "i", $pendaftaran_id);
    mysqli_stmt_execute($stmt);
    return mysqli_fetch_row(mysqli_stmt_get_result($stmt))[0];
}

// cek pengumuman udah dibuka admin atau belum
function pengumuman_dibuka($db) {
    $query = mysqli_query($db, "SELECT pengumuman_dibuka FROM pengaturan WHERE id = 1");
    $data = mysqli_fetch_assoc($query);
    return $data && $data['pengumuman_dibuka'] == 1;
}
?>
