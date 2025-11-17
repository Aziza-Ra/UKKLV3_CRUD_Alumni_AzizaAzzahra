<?php include 'koneksi.php'; ?>
<!DOCTYPE html>
<html>
<head>
    <title>Data Alumni</title>
    <link rel="stylesheet" href="style.css">
</head>
<body>
    <nav>
        <h3> APLIKASI DATA ALUMNI</h3>
    </nav>
   <h1>DATA ALUMNI SMK TELKOM LAMPUNG</h1> 
   <a href="tambah_alumni.php">TAMBAH DATA</a>
   <table>
    <tr>
        <th>NAMA</th>
        <th>TAHUN LULUS</th>
        <th>JURUSAAN</th>
        <th>PEKERJAAN SAAT INI</th>
        <th>NOMOR TELEPON</th>
        <th>EMAIL</th>
        <th>ALAMAT</th>
        <th>AKSI</th>
    </tr>
    <?php
    $result = mysqli_query($conn, "SELECT * FROM alumni");
    while ($row = mysqli_fetch_assoc($result)) {
        echo "<tr>
    <td>{$row['Nama_Lengkap']}</td>
    <td>{$row['Tahun_Lulus']}</td>
    <td>{$row['Jurusan']}</td>
    <td>{$row['Pekerjaan_Saat_Ini']}</td>
    <td>{$row['Nomor_Telepon']}</td>
    <td>{$row['Email']}</td>
    <td>{$row['Alamat']}</td>
    <td>
        <a href='edit.php?Id_Alumni={$row['Id_Alumni']}'>Edit</a> |
          <a href='hapus.php?Id_Alumni={$row['Id_Alumni']}' onclick=\"return confirm('Yakin ingin hapus?')\">Hapus</a>
        </td>
      </tr>";
        
    }
    ?>
    </table>
</body>
</html>