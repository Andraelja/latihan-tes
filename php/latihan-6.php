<!-- Menghitung kalimat -->

<?php
function hitung_kalimat($sentence) {
    $kata = explode(' ', $sentence);
    return count($kata);
}

$sentence = "Halo, nama saya andra elja prama";
echo hitung_kalimat($sentence);

?>