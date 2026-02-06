<?php
function maxke2()
{
    $nilai = [80, 90, 70, 85];
    $max1 = 0;
    $max2 = 0;

    for ($i = 0; $i < count($nilai); $i++) {
        if ($nilai[$i] > $max1) {
            $max2 = $max1;
            $max1 = $nilai[$i];
        } elseif ($nilai[$i] > $max2) {
            $max2 = $nilai[$i];
        }
    }

    return $max2;
}

echo (maxke2());
?>