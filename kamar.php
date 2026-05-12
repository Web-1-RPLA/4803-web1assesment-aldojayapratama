<?php
require_once "koneksi.php";

if (isset($_GET['kamar'])){
    $kamar = $_GET['kamar'];
    

    $sql = "SELECT 
            FROM reservasi
            INNER JOIN kamar ON nomor_kamar = k.id
            WHERE LOWER(k.nama) = LOWER('$kamar')";
            
    $result = mysqli_query($conn, $sql);

    echo "<h1> $kamar</h1>";


    if (mysqli_num_rows($result) > 0) {
        while ($row = mysqli_fetch_array($result)) {
            echo "<h3>" . $row['Data kamar'] . "</h3>";
            echo "<p>" . $row['Nomor kamar'] . "</p>";
            echo "<hr>". $row['tipe'] . "<hr>";
            echo "<p>" . $row['Harga/malam'] . "</p>";
            echo "<p>" . $row['Status'] . "</p>";
            echo "<p>" . $row['Nama tamu'] . "</p>";
            echo "<a href='edittamu.php?id=" . $row['id'] . "'>Edit</a> | ";
            echo "<a href='hapustamu.php?id=" . $row['id'] . "' onclick='return confirm(\"Yakin hapus?\")'>Hapus</a>";
        }
    } else {
        echo "<p>Belum ada data kamar.</p>";
    }
}
?>
<br>
<a href="index.php">Kembali ke Utama</a>

<body>
    <header><h1>Hotel D3 RPLA Telkom University</h1></header>
    <nav>
        <a href="tamu.php">Tamu</a>
        <a href="kamar.php">Kamar</a>
        <a href="reservasi.php">Reservasi</a>
    </nav>
    <div class="content">
        <h2>Selamat datang di Sistem Manajemen Hotel</h2>
        <p>Kelola tamu, kamar, dan reservasi dengan mudah.</p>
    </div>
    <footer><p>&copy; 2026 D3 RPLA Telkom University</p></footer>
</body>
</html>