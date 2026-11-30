
<?php
include "../config/koneksi.php";

// Mengambil ID proyek dari URL
$id = filter_input(INPUT_GET, "id", FILTER_VALIDATE_INT);

// Mengecek apakah ID valid (Conditional)
if (!$id || $id <= 0) {
    die("ID proyek tidak valid.");
}

// Mengambil nama gambar proyek dari database
$query = mysqli_prepare(
    $koneksi,
    "SELECT gambar FROM proyek WHERE id = ?"
);

mysqli_stmt_bind_param($query, "i", $id);
mysqli_stmt_execute($query);

$hasil = mysqli_stmt_get_result($query);

// Menyimpan hasil database ke dalam array (Array)
$proyek = mysqli_fetch_assoc($hasil);

mysqli_stmt_close($query);

// Mengecek apakah proyek ditemukan (Conditional)
if (!$proyek) {
    die("Proyek tidak ditemukan.");
}

// Menghapus data proyek dari database
$hapus = mysqli_prepare(
    $koneksi,
    "DELETE FROM proyek WHERE id = ?"
);

mysqli_stmt_bind_param($hapus, "i", $id);

// Menjalankan proses penghapusan (Conditional)
if (mysqli_stmt_execute($hapus)) {

    // Mengambil nama dan lokasi gambar
    $nama_gambar = $proyek["gambar"];
    $lokasi_gambar = "../assets/images/" . $nama_gambar;

    // Mengecek dan menghapus gambar jika tersedia
    if (!empty($nama_gambar) && is_file($lokasi_gambar)) {
        unlink($lokasi_gambar);
    }

    // Kembali ke halaman utama
    header("Location: ../index.php");
    exit;

} else {
    echo "Gagal menghapus proyek.";
}

mysqli_stmt_close($hapus);
?>
