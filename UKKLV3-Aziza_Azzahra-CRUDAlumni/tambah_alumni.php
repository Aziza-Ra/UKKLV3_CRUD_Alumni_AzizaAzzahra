<?php include 'koneksi.php'; ?>
<!DOCTYPE html>
<html>
<head>
    <title>Tambah Data</title>
    <link rel = "stylesheet" href="style.css">
</head>
<body>
    <nav>
        <h3> APLIKASI DATA ALUMNI</h3>
    </nav>
    <h2>Tambah Data</h2>
    <form method = "POST">
        <input type="text" name="Nama_Lengkap" placeholder="NAMA" required>
        <input type="text" name="Tahun_Lulus" placeholder="TAHUN LULUS" required>
         <input type="text" name="Jurusan" placeholder="JURUSAN" required>
        <input type="text" name="Pekerjaan_Saat_Ini" placeholder="PEKERJAAN SAAT INI" required>
        <input type="text" name="Nomor_Telepon" placeholder="NOMOR TELEPON" required>
        <input type="text" name="Email" placeholder="EMAIL" required>
        <textarea name="Alamat" placeholder="ALAMAT" required></textarea>
        <button type="submit" name="submit">SIMPAN</button>

        <?php
        if (isset($_POST['submit'])) {
            $sql = "INSERT INTO Alumni(Nama_Lengkap, Tahun_Lulus, Jurusan, Pekerjaan_Saat_Ini, Nomor_Telepon, Email, Alamat)
            VALUES ('$_POST[Nama_Lengkap]', '$_POST[Tahun_Lulus]', '$_POST[Jurusan]', '$_POST[Pekerjaan_Saat_Ini]', '$_POST[Nomor_Telepon]', '$_POST[Email]', '$_POST[Alamat]')";
            mysqli_query($conn, $sql);
            echo "<p>Data Berasil disimpan! <a href = 'index.php'>Kembali</a></p>";
        }
        ?>
</body>
</html>