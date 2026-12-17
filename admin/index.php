<?php
include("../config.php");
cek_login('admin');
$judul = "Dashboard Admin";
$root = "../";

// fungsi kecil buat ngambil satu angka hasil COUNT
function hitung($db, $sql) {
    $query = mysqli_query($db, $sql);
    $baris = mysqli_fetch_row($query);
    return $baris[0];
}

$total = hitung($db, "SELECT COUNT(*) FROM pendaftaran");
$menunggu = hitung($db, "SELECT COUNT(*) FROM pendaftaran WHERE status_verifikasi = 'menunggu'");
$terverifikasi = hitung($db, "SELECT COUNT(*) FROM pendaftaran WHERE status_verifikasi = 'terverifikasi'");
$ditolak = hitung($db, "SELECT COUNT(*) FROM pendaftaran WHERE status_verifikasi = 'ditolak'");

// rekap per jurusan
$sql = "SELECT jurusan.kode, jurusan.nama, jurusan.kuota,
               COUNT(pendaftaran.id) AS total,
               COALESCE(SUM(pendaftaran.status_verifikasi = 'terverifikasi'), 0) AS verif,
               COALESCE(SUM(pendaftaran.status_seleksi = 'diterima'), 0) AS diterima
        FROM jurusan
        LEFT JOIN pendaftaran ON pendaftaran.jurusan_id = jurusan.id
        GROUP BY jurusan.id
        ORDER BY jurusan.id";
$rekap = mysqli_query($db, $sql);

// pendaftar yang masih nunggu verifikasi (5 paling lama)
$antrian = mysqli_query($db, "SELECT pendaftaran.id, no_pendaftaran, nama_lengkap, jurusan.kode, tanggal_daftar
                              FROM pendaftaran
                              JOIN jurusan ON pendaftaran.jurusan_id = jurusan.id
                              WHERE status_verifikasi = 'menunggu'
                              ORDER BY tanggal_daftar ASC
                              LIMIT 5");

include("../includes/header.php");
?>

<h3 class="mb-3">Dashboard Admin</h3>

<div class="row g-3 mb-4">
    <div class="col-md-3">
        <div class="card kartu-angka text-bg-primary"><div class="card-body">
            <div>Total Pendaftar</div><h2><?php echo $total ?></h2>
        </div></div>
    </div>
    <div class="col-md-3">
        <div class="card kartu-angka text-bg-warning"><div class="card-body">
            <div>Menunggu Verifikasi</div><h2><?php echo $menunggu ?></h2>
        </div></div>
    </div>
    <div class="col-md-3">
        <div class="card kartu-angka text-bg-success"><div class="card-body">
            <div>Terverifikasi</div><h2><?php echo $terverifikasi ?></h2>
        </div></div>
    </div>
    <div class="col-md-3">
        <div class="card kartu-angka text-bg-danger"><div class="card-body">
            <div>Ditolak</div><h2><?php echo $ditolak ?></h2>
        </div></div>
    </div>
</div>

<div class="row g-3">
    <div class="col-lg-7">
        <div class="card">
            <div class="card-header fw-bold">Rekap per Jurusan</div>
            <div class="card-body p-0">
                <table class="table table-bordered mb-0">
                    <thead class="table-light">
                        <tr><th>Jurusan</th><th>Kuota</th><th>Pendaftar</th><th>Terverifikasi</th><th>Diterima</th></tr>
                    </thead>
                    <tbody>
                        <?php while ($r = mysqli_fetch_assoc($rekap)): ?>
                            <tr>
                                <td><b><?php echo aman($r['kode']) ?></b> - <?php echo aman($r['nama']) ?></td>
                                <td><?php echo $r['kuota'] ?></td>
                                <td><?php echo $r['total'] ?></td>
                                <td><?php echo $r['verif'] ?></td>
                                <td><?php echo $r['diterima'] ?></td>
                            </tr>
                        <?php endwhile; ?>
                    </tbody>
                </table>
            </div>
        </div>
    </div>

    <div class="col-lg-5">
        <div class="card">
            <div class="card-header fw-bold">Antrian Verifikasi</div>
            <ul class="list-group list-group-flush">
                <?php $ada = false; ?>
                <?php while ($a = mysqli_fetch_assoc($antrian)): $ada = true; ?>
                    <li class="list-group-item d-flex justify-content-between align-items-center">
                        <div>
                            <b><?php echo aman($a['nama_lengkap']) ?></b><br>
                            <small class="text-muted"><?php echo aman($a['no_pendaftaran']) ?> | <?php echo aman($a['kode']) ?></small>
                        </div>
                        <a href="detail.php?id=<?php echo $a['id'] ?>" class="btn btn-sm btn-primary">Verifikasi</a>
                    </li>
                <?php endwhile; ?>
                <?php if (!$ada): ?>
                    <li class="list-group-item text-muted">Tidak ada antrian.</li>
                <?php endif; ?>
            </ul>
        </div>
    </div>
</div>

<?php include("../includes/footer.php"); ?>
