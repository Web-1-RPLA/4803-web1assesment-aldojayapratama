<?php
require_once "koneksi.php";
if (isset($_POST['simpan'])) {
    $datatamu = mysqli_real_escape_string($conn, $_POST['data tamu']);
    $isi = mysqli_real_escape_string($conn, $_POST['']);
    $id_kamar = $_POST['id_kamar'];
    $sql = "INSERT INTO HOTEL (data tamu, tamabh tamu, id_kamar)
    VALUES ('$datatamu', '$isi', '$id_kamar')";
    if (mysqli_query($conn, $sql)) {
        header("Location: index.php");
        } else {
        echo "Gagal menyimpan: " . mysqli_error($conn);
        }
    }
?>