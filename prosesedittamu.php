<?php
require 'koneksi.php';
$sql = "SELECT * FROM kamar";

$result = mysqli_query($conn, $sql);
$kamar = [];
while ($row = mysqli_fetch_array($result)) {
    $kamar[] = $row;
}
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