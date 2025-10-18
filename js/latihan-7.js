// Cek apakah palindrome (sama depan belakang)

function isPalindrome(kalimat) {
  const betul = kalimat.toLowerCase().replace("/[^a-z0-9]/", "", kalimat);
  return betul == betul.split("").reverse().join("");
}

const kalimat = "kasur rusak";
if (isPalindrome(kalimat)) {
  console.log("adalah palindrome");
} else {
  console.log("bukan palindrome");
}
