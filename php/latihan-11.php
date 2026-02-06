<?php
function ganjilGenap()
{
    $angka = [1, 2, 3, 4, 5, 6];
    $ganjil = [];
    $genap = [];

    for ($i = 0; $i < count($angka); $i++) {
        if ($angka[$i] % 2 == 0) {
            $genap[] = $angka[$i];
        } else {
            $ganjil[] = $angka[$i];
        }
    }

    return 'Genap: ' . implode(', ', $genap) . '<br>' . 'Ganjil: ' . implode(', ', $ganjil);
}

echo (ganjilGenap());
?>