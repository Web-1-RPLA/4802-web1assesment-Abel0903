<?php
$id = $_GET['id'];
require_once "koneksi.php";
$sql = "SELECT * FROM hotel WHERE id=$id";
$result = mysqli_query($conn, $sql);
$row = mysqli_fetch_assoc($result);
?>

<!DOCTYPE html>
<html>
<head>
    <title> D3IF-49-02 607062530024 IRFAN AZMII MUSYAFFA</title>
</head>
<body>

<div class="box">
    <h1>Edit Data Tamu</h1>
    <form action="prosesTamu.php" method="POST">
        Nama Lengkap:<br/>
        <input type="text" name="nama"value="<?php echo $row['nama']; ?>"/><br/>
        No KTP:<br/>
        <input type="text" name="no_ktp"value="<?php echo $row['no_ktp']; ?>"/><br/>
        No HP:<br/>
        <input type="text" name="no_hp"value="<?php echo $row['no_hp']; ?>"/><br/>
        Alamat:<br/>
        <input type="text" name="alamat"value="<?php echo $row['alamat']; ?>"/><br/>
        <input type="submit" value="Simpan Tamu"?>"/>
    </form>
</div>

</body>
</html>
