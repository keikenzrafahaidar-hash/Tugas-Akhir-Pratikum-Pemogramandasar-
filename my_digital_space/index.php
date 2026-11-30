
<?php
include "config/koneksi.php";

// Mengambil seluruh data proyek dari database
$o_query = mysqli_query($koneksi, "SELECT * FROM proyek ORDER BY id DESC");

// Menghitung jumlah proyek (Integer)
$i_total_proyek = mysqli_num_rows($o_query);


// Mengecek apakah gambar proyek tersedia (Function)
function cekGambar($s_nama_gambar) {
    $s_lokasi_gambar = "assets/images/" . $s_nama_gambar;
    $s_file_gambar = __DIR__ . "/" . $s_lokasi_gambar;

    // Mengembalikan nilai TRUE atau FALSE (Boolean)
    return !empty($s_nama_gambar) && is_file($s_file_gambar);
}

// Menampilkan pesan jika belum ada proyek (Function)
function tampilkanPesanKosong() {
    echo "<p>Belum ada proyek yang ditambahkan.</p>";
}

?>

<!DOCTYPE html>
<html lang="id">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>My Digital Space</title>

    <!-- Menghubungkan halaman dengan file CSS (GUI) -->
    <link rel="stylesheet" href="assets/css/style.css">
</head>

<body>

    <header>
        <h1>My Digital Space</h1>
        <p>Tempat menyimpan dan mengelola proyek pribadiku.</p>
    </header>

    <main>

        <section class="welcome">
            <h2>Selamat Datang!</h2>
            <p>Kelola dan simpan semua proyekmu di satu tempat.</p>

            <a href="pages/tambah.php" class="btn-tambah">
                + Tambah Proyek
            </a>
        </section>

        <section class="projects">

            <h2>Proyek Saya</h2>

            <!-- Menampilkan jumlah proyek -->
            <p>Total proyek: <?php echo $i_total_proyek; ?></p>

            <?php
            // Mengecek apakah sudah ada proyek (Conditional)
            if ($i_total_proyek > 0) {
            ?>

                <div class="project-list">

                    <?php
                    // Mengambil data proyek satu per satu (Looping)
                    while ($a_proyek = mysqli_fetch_assoc($o_query)) {

                        // Menyimpan data proyek dalam array asosiatif (Array)
                        $s_lokasi_gambar = "assets/images/" . $a_proyek['gambar'];
                    ?>

                        <div class="project-card">

                            <?php
                            // Mengecek ketersediaan gambar (Conditional)
                            if (cekGambar($a_proyek['gambar'])) {
                            ?>

                                <img
                                    src="<?php echo htmlspecialchars($s_lokasi_gambar); ?>"
                                    alt="Gambar proyek"
                                    style="display: block; width: 100%; max-width: 100%; height: 250px; object-fit: cover;">

                            <?php } else { ?>

                                <div class="image-placeholder">
                                    Gambar belum tersedia
                                </div>

                            <?php } ?>

                            <div class="project-info">

                                <h3>
                                    <?php echo htmlspecialchars($a_proyek['nama_proyek']); ?>
                                </h3>

                                <p>
                                    Kategori:
                                    <?php echo htmlspecialchars($a_proyek['kategori']); ?>
                                </p>

                                <p>
                                    <?php echo htmlspecialchars($a_proyek['deskripsi']); ?>
                                </p>

                                <p>
                                    Tanggal:
                                    <?php echo htmlspecialchars($a_proyek['tanggal']); ?>
                                </p>

                                <a href="pages/detail.php?id=<?php echo $a_proyek['id']; ?>" class="btn-tambah">
                                    Lihat Detail
                                </a>

                            </div>

                        </div>

                    <?php } ?>

                </div>

            <?php } else { ?>

                <!-- Menampilkan pesan jika belum ada proyek -->
                <?php tampilkanPesanKosong(); ?>

                <a href="pages/tambah.php" class="btn-tambah">
                    + Tambah Proyek
                </a>

            <?php } ?>

        </section>

    </main>

</body>
</html>
