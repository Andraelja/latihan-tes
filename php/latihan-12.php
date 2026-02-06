<?php
function reverse()
{
    $kalimat = 'andra elja prama';
    $hasil = '';
    
    // 1. Hitung panjang string secara manual dulu
    $panjang = 0;
    while (isset($kalimat[$panjang])) {
        $panjang++;
    }

    // 2. Loop mundur: mulai dari (panjang - 1) sampai indeks 0
    for ($i = $panjang - 1; $i >= 0; $i--) {
        // Ambil karakter satu per satu dari belakang
        $hasil .= $kalimat[$i];
    }

    return $hasil;
}

echo reverse();
?>