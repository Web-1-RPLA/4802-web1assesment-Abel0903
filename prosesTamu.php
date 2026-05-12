<?php
require_once "koneksi.php";

if (empty($_POST['nama'])) {
    echo "<p>Nama tidak boleh kosong.</p>"; exit();
}
if (empty($_POST['no_ktp'])) {
    echo "<p>No KTP tidak boleh kosong.</p>"; exit();
}
if (empty($_POST['no_hp'])) {
    echo "<p>No HP tidak boleh kosong.</p>"; exit();
}
if (empty($_POST['alamat'])) {
    echo "<p> tidak boleh kosong.</p>"; exit();
}

$nama = $_POST['nama'];
$no_ktp = $_POST['no_ktp'];
$no_hp = $_POST['no_hp'];
$alamat =$_POST['alamat'];

$sql = "INSERT INTO tamu (nama, no_ktp, no_hp, alamat) 
        VALUES ('$nama, '$no_ktp','$no_hp','$alamat')";

if (mysqli_query($conn, $sql)) {
    echo "Tamu berhasil disimpan!";
    header("refresh:2;url=index.php");
} else {
    echo "Gagal menyimpan tamu: " . mysqli_error($conn);
}
?>