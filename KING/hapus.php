<?php
include "koneksi.php";
$nim = $_GET['nim'];
mysqli_query(mysql:$koneksi, query: "delete from mahasiswa where nim = '$nim'");
header(header: "location:index.php");
?>