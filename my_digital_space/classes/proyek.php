
<?php

// Class Proyek sebagai cetakan object proyek (OOP)
class Proyek {

    // Atribut untuk menyimpan data proyek
    public $nama_proyek;
    public $kategori;
    public $deskripsi;
    public $tanggal;

    // Constructor untuk mengisi data saat object dibuat
    public function __construct($nama, $kategori, $deskripsi, $tanggal) {
        $this->nama_proyek = $nama;
        $this->kategori = $kategori;
        $this->deskripsi = $deskripsi;
        $this->tanggal = $tanggal;
    }

    // Method untuk menampilkan informasi proyek
    public function getInformasi() {
        return $this->nama_proyek . " - " . $this->kategori;
    }

    // Method untuk menentukan jenis proyek
    public function getJenis() {
        return "Proyek Umum";
    }
}

// Class ProyekWeb merupakan turunan dari class Proyek (Inheritance)
class ProyekWeb extends Proyek {

    // Mengubah method getJenis() dari class induk (Overriding)
    public function getJenis() {
        return "Website";
    }

}

?>
