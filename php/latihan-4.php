<!-- Menentukan bilangan prima -->

<?php
$angka = 7;

$prima = true;

if ($angka <= 1) {
    $prima = false;
} else {
    for ($i = 2; $i <= sqrt($angka); $i++) {
        if ($angka % $i == 0) {
            $prima = false;
            break;
        }
    }
}

if ($prima) {
    echo "$angka adalah bilangan prima";
} else {
    echo "$angka bukan bilangan prima";
}
?>