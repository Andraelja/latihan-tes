function isPalindrome(str) {
  for (let kiri = 0, kanan = str.length - 1; kiri < kanan; kiri++, kanan--) {
    if (str[kiri] !== str[kanan]) {
      return false;
    }
  }
  return true;
}

console.log(isPalindrome("katak"))
