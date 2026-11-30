
<?php
include "../config/koneksi.php";
require_once "../classes/Proyek.php";

// Mengambil ID proyek dari URL
$id = $_GET['id'];

// Mengambil data proyek dari database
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

// Menyiapkan pesan notifikasi
$pesan = "";

// Mengecek apakah perubahan berhasil disimpan
if (isset($_GET['berhasil'])) {
    $pesan = "Perubahan proyek berhasil disimpan!";
}

// Memproses data ketika tombol Simpan ditekan (Conditional)
if (isset($_POST['simpan'])) {

    // Mengambil data terbaru dari formulir
    $nama_proyek = $_POST['nama_proyek'];
    $kategori = $_POST['kategori'];
    $deskripsi = $_POST['deskripsi'];
    $tanggal = $_POST['tanggal'];

    // Membuat objek dari data proyek yang diedit (OOP)
    $o_proyek = new ProyekWeb(
        $nama_proyek,
        $kategori,
        $deskripsi,
        $tanggal
    );

    // Mengecek apakah pengguna memilih gambar baru (Conditional)
    if (!empty($_FILES['gambar']['name'])) {

        $nama_gambar = $_FILES['gambar']['name'];
        $tmp_gambar = $_FILES['gambar']['tmp_name'];

        // Mengambil ekstensi gambar
        $ekstensi = strtolower(pathinfo($nama_gambar, PATHINFO_EXTENSION));

        // Array berisi ekstensi gambar yang diperbolehkan
        $ekstensi_diizinkan = ['jpg', 'jpeg', 'png', 'webp'];

        // Mengecek format gambar (Conditional)
        if (!in_array($ekstensi, $ekstensi_diizinkan)) {
            die("Format gambar tidak didukung.");
        }

        // Mengecek ukuran gambar maksimal 5 MB
        if ($_FILES['gambar']['size'] > 5 * 1024 * 1024) {
            die("Ukuran gambar maksimal 5 MB.");
        }

        // Memastikan file yang diunggah merupakan gambar
        if (getimagesize($tmp_gambar) === false) {
            die("File yang diunggah bukan gambar yang valid.");
        }

        // Membuat nama file baru
        $nama_file_baru = uniqid() . "." . $ekstensi;
        $tujuan = "../assets/images/" . $nama_file_baru;

        // Memindahkan gambar ke folder penyimpanan
        if (!move_uploaded_file($tmp_gambar, $tujuan)) {
            die("Gagal mengunggah gambar.");
        }

    } else {

        // Menggunakan gambar lama jika tidak ada gambar baru
        $nama_file_baru = $proyek['gambar'];
    }

    // Menyiapkan query untuk memperbarui data proyek
    $update = mysqli_prepare(
        $koneksi,
        "UPDATE proyek SET nama_proyek = ?, kategori = ?, deskripsi = ?, tanggal = ?, gambar = ? WHERE id = ?"
    );

    // Menghubungkan data objek dengan query
    mysqli_stmt_bind_param(
        $update,
        "sssssi",
        $o_proyek->nama_proyek,
        $o_proyek->kategori,
        $o_proyek->deskripsi,
        $o_proyek->tanggal,
        $nama_file_baru,
        $id
    );

    // Menjalankan proses update (Conditional)
    if (mysqli_stmt_execute($update)) {

        // Menghapus gambar lama jika gambar berhasil diganti
        if (!empty($_FILES['gambar']['name'])) {

            $gambar_lama = "../assets/images/" . $proyek['gambar'];

            if (!empty($proyek['gambar']) && is_file($gambar_lama)) {
                unlink($gambar_lama);
            }
        }

        // Kembali ke halaman edit dengan pesan berhasil
        header("Location: edit.php?id=" . $id . "&berhasil=1");
        exit;

    } else {
        echo "Gagal memperbarui proyek.";
    }
}
?>

<!DOCTYPE html>
<html lang="id">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <title>Edit Proyek - My Digital Space</title>

    <!-- Menghubungkan halaman dengan file CSS (GUI) -->
    <link rel="stylesheet" href="../assets/css/style.css">
</head>

<body>

    <!-- Menampilkan notifikasi jika perubahan berhasil (Conditional) -->
    <?php if (!empty($pesan)) { ?>

        <div class="notifikasi-sukses">
            <div class="ikon-sukses">✓</div>

            <div>
                <strong>Berhasil!</strong>
                <p><?php echo htmlspecialchars($pesan); ?></p>
            </div>
        </div>

    <?php } ?>

    <header>
        <h1>Edit Proyek</h1>
        <p>Ubah informasi proyek yang sudah tersimpan.</p>
    </header>

    <main>

        <section class="projects">

            <!-- Formulir untuk mengubah data proyek (GUI) -->
            <form method="POST" enctype="multipart/form-data">

                <label>Nama Proyek</label>
                <input type="text" name="nama_proyek"
                    value="<?php echo htmlspecialchars($o_proyek->nama_proyek); ?>"
                    required>

                <br><br>

                <label>Kategori</label>
                <input type="text" name="kategori"
                    value="<?php echo htmlspecialchars($o_proyek->kategori); ?>"
                    required>

                <br><br>

                <label>Deskripsi</label>
                <textarea name="deskripsi" required><?php echo htmlspecialchars($o_proyek->deskripsi); ?></textarea>

                <br><br>

                <label>Tanggal</label>
                <input type="date" name="tanggal"
                    value="<?php echo htmlspecialchars($o_proyek->tanggal); ?>"
                    required>

                <br><br>

                <label>Gambar Saat Ini</label>

                <!-- Mengecek apakah gambar lama tersedia (Conditional) -->
                <?php if (!empty($proyek['gambar']) && is_file(__DIR__ . "/../assets/images/" . $proyek['gambar'])) { ?>
                    <br>
                    <img src="../assets/images/<?php echo htmlspecialchars($proyek['gambar']); ?>"
                        alt="Gambar proyek saat ini"
                        style="width: 200px; height: 150px; object-fit: contain;">
                <?php } ?>

                <br><br>

                <label>Ganti Gambar (Opsional)</label>
                <input type="file" name="gambar" accept="image/jpeg,image/png,image/webp">

                <br><br>

                <button type="submit" name="simpan" class="btn-tambah">
                    Simpan Perubahan
                </button>

                <a href="../index.php" class="btn-tambah">
                    Kembali ke Beranda
                </a>

            </form>

        </section>

    </main>

    <script>
        // Mengambil elemen notifikasi
        const notifikasi = document.querySelector(".notifikasi-sukses");

        // Mengecek apakah notifikasi tersedia (Conditional)
        if (notifikasi) {

            // Menjalankan perintah setelah jeda waktu (Function)
            setTimeout(function () {
                notifikasi.classList.add("menghilang");

                setTimeout(function () {
                    notifikasi.remove();
                }, 500);

            }, 3000);
        }
    </script>

</body>
</html>
