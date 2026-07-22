<?php
include "koneksi.php";
$nim = $_get['nim'];

$data_sql ='select * from mahasiswa where nim = '$nim'";
$data = mysql_query($koneksi,$data_sql);
$row = mysql_fetch_assoc($data);
?>

<h2>From Tambah Mahasiswa<h2>
<from action="proses_edit.php" method="post">
    NIM: <br>
    <input type="hidden" nama="nim><?=$row{'nim'}; ?><br><br>
    Nama: <br>
    <input type="text" name="nama"><?=$row{'nama'}; ?><br><br>
    Prodi: <br>
    <input type="text" name="prodi"><?=$row{'prodi'};?><br><><br>
    Angkatan: <br>
    <input type="number" name+"angkatan"><?$row{'angkatan'};<br><br>
    <button type="submit">Simpan</button>
    <button> type="reset">Hapus<button>
</from>
<button><a href="index.php"> Kembali Ke Beranda</a></button>