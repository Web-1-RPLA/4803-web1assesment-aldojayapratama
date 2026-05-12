<?php
require_once "koneksi.php";

$id = $_GET['id'];
$data = mysqli_query($conn, "SELECT * FROM berita WHERE id=$id");
$row = mysqli_fetch_assoc($data);

$res_kategori = mysqli_query($conn, "SELECT * FROM kategori");
?>
<!DOCTYPE html>
<html>
<head><title>Edit Tamu</title></head>
<body>
    <h2>Edit Tamu</h2>
    <form action="prosesedit.php" method="POST">
        <input type="hidden" name="id" value="<?php echo $row['id']; ?>">

        <label>Nama:</label><br>
        <input type="text" name="nama" value="<?php echo $row['nama']; ?>" style="width:100%;" required><br><br>

        <label>Email:</label><br>
        <input type="email" name="email" value="<?php echo $row['email']; ?>" style="width:100%;" required><br><br>

        <label>Pesan:</label><br>
        <textarea name="pesan" rows="5" style="width:100%;" required><?php echo $row['pesan']; ?></textarea><br><br>

        <button type="submit" name="simpan">Simpan Perubahan</button>
        <a href="index.php">Batal</a>
    </form>
</body>
</html>
         <select name="id_kategori">
            <?php while($kat = mysqli_fetch_array($res_kategori)) { ?>
            <option value="<?php echo $kat['id']; ?>" <?php if($kat['id'] == $row['id_kategori']) echo 'selected'; ?>>
                <?php echo $kat['nama']; ?>
            </option>
            <?php } ?>
        </select><br><br>

        <button type="submit" name="simpan">Simpan Perubahan</button>
        <a href="index.php">Batal</a>
    </form>
</body>
</html>