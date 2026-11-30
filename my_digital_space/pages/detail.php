
<?php
include "../config/koneksi.php";
require_once "../classes/proyek.php";

// Mengambil ID proyek dari URL
$id = $_GET['id'];

// Mengambil data proyek berdasarkan ID
$query = mysqli_prepare($koneksi, "SELECT * FROM proyek WHERE id = ?");
mysqli_stmt_bind_param($query, "i", $id);
mysqli_stmt_execute($query);

$hasil = mysqli_stmt_get_result($query);

// Menyimpan hasil database ke dalam array (Array)
$proyek = mysqli_fetch_assoc($hasil);

// Mengecek apakah proyek ditemukan (Conditional)
if (!$proyek) {
    die("Proyek tidak ditemukan.");
}

// Membuat objek proyek dari class ProyekWeb (OOP)
$o_proyek = new ProyekWeb(
    $proyek['nama_proyek'],
    $proyek['kategori'],
    $proyek['deskripsi'],
    $proyek['tanggal']
);

// Menentukan lokasi gambar proyek
$lokasi_gambar = "../assets/images/" . $proyek['gambar'];
?>

<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Detail Proyek - My Digital Space</title>

    <!-- Menghubungkan halaman dengan file CSS (GUI) -->
    <link rel="stylesheet" href="../assets/css/style.css">
</head>

<body>

    <header>
        <h1>Detail Proyek</h1>
        <p>Informasi lengkap proyek yang tersimpan.</p>
    </header>

    <main>

        <section class="projects">

            <h2><?php echo htmlspecialchars($o_proyek->nama_proyek); ?></h2>

            <!-- Mengecek apakah gambar proyek tersedia (Conditional) -->
            <?php if (!empty($proyek['gambar']) && is_file(__DIR__ . "/" . $lokasi_gambar)) { ?>

                <img
                    src="<?php echo htmlspecialchars($lokasi_gambar); ?>"
                    alt="Gambar proyek"
                    style="display: block; width: 100%; max-width: 500px; height: 300px; object-fit: contain; background-color: #f4f3fa;">

            <?php } else { ?>

                <p>Gambar belum tersedia.</p>

            <?php } ?>

            <!-- Mengambil informasi dari method object (OOP) -->
            <p><strong>Informasi:</strong>
                <?php echo htmlspecialchars($o_proyek->getInformasi()); ?>
            </p>

            <p><strong>Jenis Proyek:</strong>
                <?php echo htmlspecialchars($o_proyek->getJenis()); ?>
            </p>

            <p><strong>Deskripsi:</strong>
                <?php echo nl2br(htmlspecialchars($o_proyek->deskripsi)); ?>
            </p>

            <p><strong>Tanggal:</strong>
                <?php echo htmlspecialchars($o_proyek->tanggal); ?>
            </p>

            <!-- Tombol untuk mengelola proyek (GUI) -->
            <a href="edit.php?id=<?php echo $proyek['id']; ?>" class="btn-tambah">
                Edit Proyek
            </a>

            <a href="hapus.php?id=<?php echo $proyek['id']; ?>"
               class="btn-tambah"
               onclick="return confirm('Apakah kamu yakin ingin menghapus proyek ini?');">
                Hapus Proyek
            </a>

            <a href="../index.php" class="btn-tambah">
                Kembali ke Beranda
            </a>

        </section>

    </main>

</body>
</html>
