
<?php

// Memanggil class Proyek dan ProyekWeb
require_once "Proyek.php";

// Membuat objek dari class ProyekWeb (OOP)
$o_proyek = new ProyekWeb(
    "My Digital Space",
    "Website",
    "Website untuk menyimpan proyek pribadi",
    "2026-11-30"
);

// Menampilkan informasi proyek melalui method
echo "Informasi Proyek: " . $o_proyek->getInformasi();
echo "<br>";

echo "Jenis Proyek: " . $o_proyek->getJenis();

?>
