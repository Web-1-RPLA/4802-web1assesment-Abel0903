<?php
require_once "koneksi.php";

if (empty($_POST['judul'])) {
    echo "<p>Judul tidak boleh kosong.</p>"; exit();
}
if (empty($_POST['isi'])) {
    echo "<p>Isi tidak boleh kosong.</p>"; exit();
}

$id = $_GET['id'];
$nama = $_POST['nama'];
$no_ktp = $_POST['no_ktp'];
$no_hp = $_POST['no_hp'];
$alamat =$_POST['alamat'];

$sql = "UPDATE hotel SET nama='$nama', no_ktp='$no_ktp', no_hp='$no_hp', alamat ='$alamat' WHERE id=$id";


if (mysqli_query($conn, $sql)) {
    echo "Tamu berhasil disimpan!";
    header("refresh:2;url=index.php");
} else {
    echo "Gagal menyimpan tamu: " . mysqli_error($conn);
}
?>