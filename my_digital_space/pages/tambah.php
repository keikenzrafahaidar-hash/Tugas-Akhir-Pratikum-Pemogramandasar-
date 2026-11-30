
<?php

include "../config/koneksi.php";
require_once "../classes/proyek.php";

// Menyiapkan pesan notifikasi
$pesan = "";

// Mengecek apakah proyek berhasil disimpan (Conditional)
if (isset($_GET["berhasil"])) {
    $pesan = "Proyek berhasil disimpan!";
}

// Memproses data ketika tombol Simpan ditekan (Conditional)
if (isset($_POST["simpan"])) {

    // Mengambil data dari formulir
    $nama_proyek = trim($_POST["nama_proyek"]);
    $kategori = trim($_POST["kategori"]);
    $deskripsi = trim($_POST["deskripsi"]);
    $tanggal = $_POST["tanggal"];

    // Mengambil informasi gambar
    $nama_gambar = $_FILES["gambar"]["name"];
    $tmp_gambar = $_FILES["gambar"]["tmp_name"];
    $ukuran_gambar = $_FILES["gambar"]["size"];

    // Mengecek apakah semua kolom sudah diisi (Conditional)
    if (
        empty($nama_proyek) ||
        empty($kategori) ||
        empty($deskripsi) ||
        empty($tanggal) ||
        empty($nama_gambar)
    ) {
        $error = "Semua kolom wajib diisi, termasuk gambar.";

    } else {

        // Mengambil ekstensi file gambar
        $ekstensi = strtolower(pathinfo($nama_gambar, PATHINFO_EXTENSION));

        // Array berisi ekstensi gambar yang diperbolehkan
        $ekstensi_diizinkan = ["jpg", "jpeg", "png", "webp"];

        // Mengecek format dan ukuran gambar (Conditional)
        if (!in_array($ekstensi, $ekstensi_diizinkan)) {
            $error = "Format gambar harus JPG, JPEG, PNG, atau WEBP.";

        } elseif ($ukuran_gambar > 5 * 1024 * 1024) {
            $error = "Ukuran gambar maksimal 5 MB.";

        } elseif (getimagesize($tmp_gambar) === false) {
            $error = "File yang diunggah bukan gambar yang valid.";

        } else {

            // Membuat objek proyek dari class ProyekWeb (OOP)
            $o_proyek = new ProyekWeb(
                $nama_proyek,
                $kategori,
                $deskripsi,
                $tanggal
            );

            // Membuat nama file gambar baru
            $nama_file_baru = uniqid() . "." . $ekstensi;

            // Menentukan folder penyimpanan gambar
            $folder_gambar = "../assets/images/";

            // Memindahkan gambar ke folder penyimpanan (Conditional)
            if (move_uploaded_file($tmp_gambar, $folder_gambar . $nama_file_baru)) {

                // Menyiapkan query untuk menyimpan data (Function)
                $query = mysqli_prepare(
                    $koneksi,
                    "INSERT INTO proyek (nama_proyek, kategori, deskripsi, tanggal, gambar)
                    VALUES (?, ?, ?, ?, ?)"
                );

                // Menghubungkan data objek dengan query
                mysqli_stmt_bind_param(
                    $query,
                    "sssss",
                    $o_proyek->nama_proyek,
                    $o_proyek->kategori,
                    $o_proyek->deskripsi,
                    $o_proyek->tanggal,
                    $nama_file_baru
                );

                // Menjalankan query untuk menyimpan proyek
                if (mysqli_stmt_execute($query)) {

                    header("Location: tambah.php?berhasil=1");
                    exit;

                } else {

                    // Menghapus gambar jika data gagal disimpan
                    if (is_file($folder_gambar . $nama_file_baru)) {
                        unlink($folder_gambar . $nama_file_baru);
                    }

                    $error = "Gagal menyimpan proyek ke database.";
                }

                mysqli_stmt_close($query);

            } else {
                $error = "Gagal mengunggah gambar.";
            }
        }
    }
}

?>

<!DOCTYPE html>
<html lang="id">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Tambah Proyek - My Digital Space</title>

    <!-- Menghubungkan halaman dengan file CSS (GUI) -->
    <link rel="stylesheet" href="../assets/css/style.css">

    <style>
        /* Tampilan notifikasi berhasil */
        .notifikasi-sukses {
            display: flex;
            align-items: center;
            gap: 15px;
            max-width: 500px;
            margin: 20px auto;
            padding: 18px;
            background: #e8f8ee;
            border-left: 5px solid #28a745;
            border-radius: 10px;
            animation: muncul 0.6s ease;
        }

        /* Ikon pada notifikasi berhasil */
        .ikon-sukses {
            width: 40px;
            height: 40px;
            flex-shrink: 0;
            border-radius: 50%;
            background: #28a745;
            color: white;
            display: flex;
            align-items: center;
            justify-content: center;
            font-size: 25px;
            animation: putar 0.7s ease;
        }

        .notifikasi-sukses p {
            margin: 5px 0 0;
        }

        /* Tampilan notifikasi error */
        .notifikasi-error {
            max-width: 500px;
            margin: 20px auto;
            padding: 15px;
            background: #ffeaea;
            border-left: 5px solid #dc3545;
            border-radius: 10px;
            color: #a71d2a;
        }

        /* Animasi notifikasi */
        @keyframes muncul {
            from {
                opacity: 0;
                transform: translateY(-20px);
            }

            to {
                opacity: 1;
                transform: translateY(0);
            }
        }

        /* Animasi ikon */
        @keyframes putar {
            from {
                transform: rotate(-180deg) scale(0.5);
            }

            to {
                transform: rotate(0) scale(1);
            }
        }
    </style>
</head>

<body>

    <!-- Menampilkan notifikasi berhasil (Conditional) -->
    <?php if (!empty($pesan)) { ?>

        <div class="notifikasi-sukses">
            <div class="ikon-sukses">✓</div>

            <div>
                <strong>Berhasil!</strong>
                <p><?php echo htmlspecialchars($pesan); ?></p>
            </div>
        </div>

    <?php } ?>

    <!-- Menampilkan pesan error jika ada -->
    <?php if (isset($error)) { ?>

        <div class="notifikasi-error">
            <?php echo htmlspecialchars($error); ?>
        </div>

    <?php } ?>

    <header>
        <h1>Tambah Proyek</h1>
        <p>Masukkan informasi proyek pribadimu.</p>
    </header>

    <main>

        <section class="projects">

            <!-- Formulir untuk menambahkan proyek (GUI) -->
            <form method="POST" enctype="multipart/form-data">

                <label>Nama Proyek</label>
                <input
                    type="text"
                    name="nama_proyek"
                    placeholder="Masukkan nama proyek"
                    required>

                <br><br>

                <label>Kategori</label>
                <input
                    type="text"
                    name="kategori"
                    placeholder="Contoh: Web Development"
                    required>

                <br><br>

                <label>Deskripsi</label>
                <textarea
                    name="deskripsi"
                    placeholder="Ceritakan tentang proyekmu"
                    required></textarea>

                <br><br>

                <label>Tanggal Proyek</label>
                <input
                    type="date"
                    name="tanggal"
                    required>

                <br><br>

                <label>Gambar Proyek</label>
                <input
                    type="file"
                    name="gambar"
                    accept=".jpg,.jpeg,.png,.webp"
                    required>

                <br><br>

                <button
                    type="submit"
                    name="simpan"
                    class="btn-tambah">
                    Simpan Proyek
                </button>

                <a href="../index.php" class="btn-tambah">
                    Kembali
                </a>

            </form>

        </section>

    </main>

    <script>
        // Mengambil elemen notifikasi dari halaman
        const notifikasi = document.querySelector(".notifikasi-sukses");

        // Mengecek apakah notifikasi tersedia (Conditional)
        if (notifikasi) {

            // Menjalankan perintah setelah jeda waktu (Function)
            setTimeout(function () {

                notifikasi.classList.add("menghilang");

                // Menghapus notifikasi setelah animasi selesai
                setTimeout(function () {
                    notifikasi.remove();
                }, 500);

            }, 3000);
        }
    </script>

</body>
</html>
