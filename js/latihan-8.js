function terbesarKedua() {
  const angka = [2, 4, 5, 6, 3, 7, 8];
  let max1 = 0;
  let max2 = 0;

  for (let i = 0; i < angka.length; i++) {
    if (angka[i] > max1) {
      max2 = max1;
      max1 = angka[i];
    } else if (angka[i] > max2) {
      max2 = angka[i];
    }
  }

  return max2;
}

console.log(terbesarKedua());
