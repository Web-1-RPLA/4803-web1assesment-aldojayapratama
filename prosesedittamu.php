<?php
require 'koneksi.php';
$sql = "SELECT * FROM kamar";

$result = mysqli_query($conn, $sql);
$kamar = [];
while ($row = mysqli_fetch_array($result)) {
    $kamar[] = $row;
}
