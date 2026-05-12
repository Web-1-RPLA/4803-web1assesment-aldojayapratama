<?php 
require_once "koneksi.php";

$id = $_GET["id"];
$data = mysqli_query($conn,"SELECT * FROM mahasiswa WHERE nim=$id");
$row = mysqli_fetch_assoc($data);

?>



<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Document</title>
</head>
<body>
    <h2>Edit mahasiswa</h2>
    <form action="proses_edit_mahasiswa.php" method="post">
        <input type="hidden" name="nim_lama" value="<?= $row['nim'] ?>">
    input nim: <br/>
    <input type="text" name="nim" value="<?= $row['nim'] ?>"><br/>
    input nama: <br/>
    <input type="text" name="nama"value="<?= $row['nama'] ?>"><br/>
    <input type="submit" value="simpan">
    </form>
</body>
</html>