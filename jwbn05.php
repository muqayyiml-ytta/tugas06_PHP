<?php
function hitungTotalNilai($nilai) {
    $total = 0;

    foreach ($nilai as $n) {
        $total += $n;
    }

    return $total;
}

$nilai = [80, 75, 90, 85];
echo "Total Nilai: " . hitungTotalNilai($nilai);
?>
