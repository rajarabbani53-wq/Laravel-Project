<?php
include "koneksi.php";

$nim = $_POST['nim'];
$name = $_POST['nama'];
$prodi = $_POST['prodi'];
$angkatan = $_POST['amgkatan'];

$sql = "insert into mahasiswa values
('$nim','$nama','$prodi','$angkatan')";

mysqli_query(mysql: $koenksi,query: $sql);

// untuk kembali kehalaman index.php
header(header: "location:index.php")
?>