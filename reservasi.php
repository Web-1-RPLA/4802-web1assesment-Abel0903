<?php
require_once "koneksi.php";

if(isset($_GET['reservasi'])) {
    $reservasi = $_GET['reservasi'];

    $sql = "SELECT id_tamu,id_kamar,tanggal_checkin,tanggal_checkout, status
            FROM reservasi
            INNER JOIN tamu ON id = k.id
            INNER JOIN kamar ON
            WHERE k.nama = '$kategori'
            ORDER BY b.id DESC";
            
    $result = mysqli_query($conn, $sql);
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title> D3IF-49-02 607062530024 IRFAN AZMII MUSYAFFA</title>
</head>
<body>
     <h1>Data Tamu</h1>
    <a href="index.php">Home</a>
    <a href="tambahreservasi.php">Tambah Reservasi</a><br>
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
                <th>Tamu</th>
                <th>Kamar</th>
                <th>Tipe</th>
                <th>Check-in</th>
                <th>Check-out</th>
                <th>Status</th>
            </tr>
    <?php
    $nomor = 0;
    while ($row = mysqli_fetch_array($result)) {

    ?>
        <tr>
            <td><?php echo $row['id_tamu']; ?></td><td></td>
            <td><?php echo $row['id_kamar']; ?></td><td></td>
            <td><?php echo $row['ktanggal_checkin']; ?></td><td></td>
            <td><?php echo $row['tanggal_checkout']; ?></td><td></td>
            <td><?php echo $row['status']; ?></td><td>
            </td>
        </tr>
            <?php
            }
            ?>
        </table>
    <?php
    } else {
        echo '<div class="empty-message">Belum ada data reservasi</div>';
    }
    ?>
    