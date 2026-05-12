<?php
require_once "koneksi.php";
$id = $_GET['id'];
$sql = "DELETE FROM hotel WHERE id=" . $id;

if (mysqli_query($conn, $sql)) {
    header("refresh:3;url=index.php");
    echo "<p>Tamu berhasil dihapus.</p>";
} else {
    echo "<p>Ups, berita gagal dihapus: " . mysqli_error($conn) . "</p>";
}
?>
