<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title> D3IF-49-02 607062530024 IRFAN AZMII MUSYAFFA</title>
</head>
    <h1>Tambah Kamar Baru</h1>
    <form action="proseskamar.php" method="POST">
        Nomor Kamar:<br/>
        <input type="text" name="nama"/><br/>
        Tipe Kamar:<br/>
        <select name="tipe_kamar">
            <option value="1">Single</option>
            <option value="2">Duoble</option>
            <option value="3">Suite</option>
        </select><br/>
        <br/>
        Harga per Malam:<br/>
        <input type="text" name="harga_per_malam"/><br/>
        <input type="submit" value="Simpan Kamar"/>
    </form>
</body>