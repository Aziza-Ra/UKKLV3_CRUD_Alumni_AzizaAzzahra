<?php
include 'koneksi.php';
$id = $_GET['Id_Alumni'];
mysqli_query($conn, "DELETE FROM alumni WHERE Id_Alumni=$id");
header("location: index.php");
?>