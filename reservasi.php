<?php
require_once 'koneksi.php';

$sql = "SELECT reservasi.*, kamar.nama AS kamar
        FROM reservasi
        JOIN kamar ON reservasi.kamar_id = kamar.id";

$result = mysqli_query($conn, $sql);

if (!$result) {
    die("Query gagal: " . mysqli_error($conn));
}

?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Document</title>
</head>
<style>
    body {
        font-family: 'Segoe UI', sans-serif;
        background-color: #f8f9fa;
        padding: 40px;
        color: #333;
    }
    h2 {
        color: #2c3e50;
        border-bottom: 2px solid #3498db;
        padding-bottom: 10px;
    }
    table {
        width: 100%;
        border-collapse: collapse;
        background: white;
        box-shadow: 0 4px 15px rgba(0,0,0,0.05);
        margin: 20px 0;
        border-radius: 8px;
        overflow: hidden;
    }
    th, td {
        padding: 12px 15px;
        text-align: left;
        border-bottom: 1px solid #ddd;
    }
    th {
        background-color: #3498db;
        color: white;
        text-transform: uppercase;
        font-size: 13px;
    }
    tr:hover {
        background-color: #f1f1f1;
    }
    .btn {
        text-decoration: none;
        padding: 5px 10px;
        border-radius: 4px;
        font-size: 12px;
        font-weight: bold;
    }
    .btn-edit { background-color: #f1c40f; color: #000; }
    .btn-hapus { background-color: #e74c3c; color: #fff; }
    .btn-tambah { 
        background-color: #2ecc71; 
        color: white; 
        padding: 10px 20px; 
        display: inline-block;
        margin-bottom: 15px;
    }
</style>
<body>
    <h2>reservasi</h2>
    <a href="create_m.php">Tambah mahasiswa</a>
    <table border="2"> 
        <tr>
        <th>NIM</th>
        <th>Nama</th>
        <th>Kelas</th>
        <th>AKSI</th>
        </tr>
        <?php
   while ($row = mysqli_fetch_assoc($result)){
        ?>
        <tr>
            <td><?= $row['nim']; ?></td>
            <td><?= $row['nama'] ?></td>
            <td><?= $row['kelas'] ?? 'Belum ada Kelas' ?></td>
            <td>
                <a href="edit_mahasiswa.php?id=<?= $row['nim']; ?>">Edit</a>
                 <a href="delete_mahasiswa.php?id=<?= $row['nim']; ?>">Hapus</a>
            </td>
        </tr>
        <?php } ?>
    </table>
    <a href="index.php">Beranda</a>

</body>
</html>