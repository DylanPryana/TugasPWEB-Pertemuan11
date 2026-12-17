<?php
include("../config.php");
cek_login('admin');

if (isset($_GET['id'])) {
    $id = (int) $_GET['id'];

    // cek dulu masih ada pendaftar yang milih jurusan ini atau ngga
    $stmt = mysqli_prepare($db, "SELECT COUNT(*) FROM pendaftaran WHERE jurusan_id = ?");
    mysqli_stmt_bind_param($stmt, "i", $id);
    mysqli_stmt_execute($stmt);
    $jumlah = mysqli_fetch_row(mysqli_stmt_get_result($stmt))[0];

    if ($jumlah > 0) {
        header("Location: jurusan.php?pesan=masih-dipakai");
        exit;
    }

    $stmt = mysqli_prepare($db, "DELETE FROM jurusan WHERE id = ?");
    mysqli_stmt_bind_param($stmt, "i", $id);
    mysqli_stmt_execute($stmt);

    header("Location: jurusan.php?pesan=hapus-sukses");
} else {
    die("Akses dilarang...");
}
?>
