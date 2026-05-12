<?php
require_once "koneksi.php";

$id_tamu = $_POST['id_tamu'];
$id_kamar = $_POST['id_kamar'];
$tanggal_checkin= $_POST['tanggal_checkin'];
$tanggal_checkout= $_POST['tanggal_checkout'];
$status =$_POST['status'];

$sql = "INSERT INTO reservasi (id_tamu, id_kamar, tanggal_checkin , tanggal_checkout, status) 
        VALUES ('$id_tamu, '$id_kamar','$tanggal_checkin','tanggal_checkout','status')";

if (mysqli_query($conn, $sql)) {
    echo "Tamu berhasil disimpan!";
    header("refresh:2;url=index.php");
} else {
    echo "Gagal menyimpan reservasi: " . mysqli_error($conn);
}
?>