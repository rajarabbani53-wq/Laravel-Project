<!DOCTYPE html>
<html>
<body>
    <h2>Biodata Mahasiswa</h2>

    <?php
    $nama = 'Raja Azamghar';
    $nim = '241230026';
    $prodi = "sistem informasi";

    echo "Nama: $nama<br>";
    echo "Nim: $nim<br>";
    echo "Prodi: $prodi<br>";
    
    $statusAktif = true;
    if ($statusAktif) {
    echo "Status: Aktif";
    } else {
    echo "Status: Tidak Aktif";
}
    ?>
    <h2>Nilai</h2>

    <?php
    $uts = 90;
    $uas = 94;

    $nilai_akhir = ($uts*0.4) + ($uas*0.6);
    echo "UTS: $uts<br>";
    echo "UAS: $uas<br>";
    echo "Nilai Akhir: $nilai_akhir<br>";

    if($nilai_akhir >= 85){
        $grade = "A";
    } elseif ($nilai_akhir >= 75) {
        $grade = "B";
    } elseif ($nilai_akhir >= 60) {
        $grade = "C";
    } else{
        $grade = "D";
    }
    echo "Nilai baru: $grade <br>";
    echo "<h2>Status Kelulusan</h2>";
    ?>
</body>
</html>
