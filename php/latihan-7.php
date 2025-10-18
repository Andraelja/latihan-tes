<!-- Cek apakah palindrome (baca depan belakang sama) -->

<?php
function isPalindrome($kalimat)
{
    $betul = strtolower(preg_replace('/[^a-z0-9]/', '', $kalimat));
    return $betul == strrev($betul);
}
$kalimat = "kasur rusak";

if(isPalindrome($kalimat)) {
    echo "adalah Palindrome";
} else {
    echo "Bukan palindrome";
}
?>
