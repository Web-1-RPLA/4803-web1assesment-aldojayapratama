<?php
require_once "koneksi.php";

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $nama = $_POST['nama'];
    $email = $_POST['email'];
    $telepon = $_POST['telepon'];
    $kamar_id = $_POST['kamar_id'];

    $sql = "INSERT INTO reservasi (nama, email, telepon, kamar_id) VALUES ('$nama', '$email', '$telepon', '$kamar_id')";
    
    if (mysqli_query($conn, $sql)) {
        header("Location: index.php");
    } else {
        echo "Error: " . mysqli_error($conn);
    }
}