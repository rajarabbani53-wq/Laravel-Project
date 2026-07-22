<!DOCTYPE html>
<html lang="en">
<body>
    <h2>Program Keluarga Harapan</h2>
    <?php
    $nama = "Bambang Pamungkas";
    $status = "NON-PNS";
    $pendapatan = 2000000;
    $tanggungan = 2;

    echo "Nama : $nama<br>";
    echo "status : $status<br>";
    echo "pendapatan : $pendapatan<br>";
    echo "tanggungan : $tanggungan<br>";
    ?>

    <?php
    $statusValid      = ($status !== "PNS");
    $pendapatanValid  = ($pendapatan <= 2000000);
    $tanggunganValid  = ($tanggungan >= 2);

    $layak = $statusValid && $pendapatanValid && $tanggunganValid;

    if ($layak) {
        echo "Status Bantuan: Mendapat Bantuan";
    } else {
        echo "Status Bantuan: Tidak Mendapat Bantuan";
    }
    ?>

</body>
</html>