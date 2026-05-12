<?php
require_once "koneksi.php";

$sql = "SELECT * FROM kamar ORDER BY id DESC";
$result = mysqli_query($conn, $sql);

if (!$result) {
    die("Error: " . mysqli_error($conn));
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title> D3IF-49-02 607062530024 IRFAN AZMII MUSYAFFA</title>
</head>
<body>
     <h1>Data Kamar</h1>
    <a href="index.php">Home</a>
    <a href="tambahKamar.php">Tambah Kamar</a><br>
<style>
        body{
            font-family: Arial;
            background:#f2f2f2;
        }

        .container{
            width:80%;
            margin:auto;
            background:white;
            padding:20px;
        }

        table{
            width:100%;
            border-collapse: collapse;
        }

        th, td{
            border:1px solid #ddd;
            padding:10px;
        }

        th{
            background:#007bff;
            color:white;
        }

        a{
            text-decoration:none;
        }
    </style>
    
    <script>
        function confirmDelete(id) {
            return confirm("Yakin ingin menghapus?");
        }
    </script>
</head>
<body>

    <?php
    if (mysqli_num_rows($result) > 0) {
    ?>
    <div class="container">
    <h1 align="center">Edit Data Tamu</h1>
        <table>
            <tr>
                <th>ID</th>
                <th>Nomor Kamar</th>
                <th>Tipe</th>
                <th>Harga/Malam</th>
                <th>Status</th>
                <th>Aksi</th>
            </tr>
    <?php
    $nomor = 0;
    while ($row = mysqli_fetch_array($result)) {
    $nomor++;
    ?>

        <tr>
            <td><?php echo $nomor; ?></td>
            <td><?php echo $row['nomor_kamar']; ?></td><td></td>
            <td><?php echo $row['tipe_kamar']; ?></td><td></td>
            <td><?php echo $row['harga_per_malam']; ?></td><td></td>
            <td><?php echo $row['status']; ?></td><td>
                <a href="edittamu.php?id=<?php echo $row['id']; ?>">Edit</a>
                <a href="hapustamu.php?id=<?php echo $row['id']; ?>" 
                onclick="return confirm('Hapus data ini?')">Hapus</a>
            </td>
        </tr>
            <?php
            }
            ?>
        </table>
    <?php
    } else {
        echo '<div class="empty-message">Belum ada data kamar</div>';
    }
    ?>