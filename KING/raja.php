<?php

$nama = "Raja Azamghar";
$nim = "241230026";
$prodi = "sistem informasi";
$statusAktif = true;

$uts = 90;
$uas = 98;

$nilaiAkhir = ($uts * 0.4) + ($uas * 0.6);

if ($nilaiAkhir >= 85) {
    $nilaiHuruf = "A";
} elseif ($nilaiAkhir >= 75) {
    $nilaiHuruf = "B";
} elseif ($nilaiAkhir >= 60) {
    $nilaiHuruf = "C";
} else {
    $nilaiHuruf = "D";
}

if ($statusAktif && $nilaiAkhir >= 75) {
    $statusKelulusan = "LULUS";
} else {
    $statusKelulusan = "TIDAK LULUS";
}
?>

<!DOCTYPE html>
<html>
<head>
    <title>Learning PHP</title>
</head>
<body>

<h3>Biodata Mahasiswa</h3>
<p>Nama : <?php echo $nama; ?></p>
<p>NIM : <?php echo $nim; ?></p>
<p>Prodi : <?php echo $prodi; ?></p>

<h3>Nilai</h3>
<p>UTS : <?php echo $uts; ?></p>
<p>UAS : <?php echo $uas; ?></p>
<p>Nilai Akhir : <?php echo $nilaiAkhir; ?></p>
<p>Nilai Huruf : <?php echo $nilaiHuruf; ?></p>

<h3>Status Kelulusan</h3>
<p>Status : <b><?php echo $statusKelulusan; ?></b></p>

</body>
</html>