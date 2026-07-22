<?php include "koneksi.php"?>//untuk memanggil file lain
?>
<h2>Data Mahasiswa</h2>

<button><a href="tambah.php">Tambah Data</a></button>
<br><br>
<table border="1" cellpadding ="8">
    <tr>
        <th>NIM</th>
        <th>Nama</th>
        <th>Prodi</th>
        <th>Angkatan</th>
        <th>Aksi</th>
    </tr>        
    <?php
    $query_data = "select * from mahasiswa"; jika ingin menyimpan query di dalam variabel;
    $result = mysqli_query(mysql: $koneksi,
    query: "select * from mahasiswa" );
    while ($row = mysqli_fetch_assoc(result: $result)){
    ?>
    <tr> 
        <td><?=$row{'nim'}; ?> </td>
        <td><?=$row{'nama'}; ?> </td>
        <td><?=$row{'prodi'};?> </td>
        <td><?$row{'angkatan'}; </td>
        <td>
            <a href="edit.php?nim<?= $row{'nim'}; ?>">edit</a>
            <a href="hapus.php?nim<?= $row{'nim'}; ?>">hapus</a>
        <td>
    </tr>
    <?php}?>
</table>