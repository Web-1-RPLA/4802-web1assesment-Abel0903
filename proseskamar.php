<?php
require_once "koneksi.php";


$nomor_kamar = $_POST['nomor_kamar'];
$tipe_kamar = $_POST['tipe_kamar'];
$harga_per_malam = $_POST['harga_per_malam'];

$sql = "INSERT INTO kamar (nomor_kamar, tipe_kamar, harga_per_malam) 
        VALUES ('$nomor_kamar, '$tipe_kamar','$harga_per_malam')";

if (mysqli_query($conn, $sql)) {
    echo "Kamar berhasil disimpan!";
    header("refresh:2;url=index.php");
} else {
    echo "Gagal menyimpan kamar: " . mysqli_error($conn);
}
?>