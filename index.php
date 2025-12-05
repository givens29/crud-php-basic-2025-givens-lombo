<?php
// Koneksi database
$host = "localhost";
$user = "root";
$pass = "";
$db = "db_makanan";

$conn = new mysqli($host, $user, $pass, $db);
if($conn->connect_error)
{
    die("Koneksi Gagal");
}

$data = $conn->query("SELECT * FROM makanan");

?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Document</title>
</head>
<style>
    table, th, td{
        border: 1px solid black;
        border-collapse: collapse;
    }
</style>
<body>
    <h1>Daftar Makanan</h1>
    <a href="tambah.php">Tambah Data</a>

    <table>
        <thead>
            <tr>
                <th>No</th>
                <th>Nama</th>
                <th>Harga</th>
                <th>#</td>
            </tr>
        </thead>
        <tbody>
            <?php 
            $no = 1;

            while($row = $data -> fetch_assoc()){
                ?>
            <tr>
                <td><?= $no++?></td>
                <td><?= $row ["nama"]?></td>
                <td><?= $row ["harga"]?></td>
                <td>
                <a href="hapus.php">Hapus</a>
                <a href="ubah.php">Ubah</a>
                </td>
            </tr>   
            <?php }?>
        </tbody>
    </table>
</body>
</html>