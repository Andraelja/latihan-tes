function hitungHurufVokal(str) {
  const vokal = "aiueoAIUEO";
  let jumlah = 0;

  for (let i = 0; i < str.length; i++) {
    for (let j = 0; j < vokal.length; j++) {
      if (str[i] === vokal[j]) {
        jumlah++;
        break;
      }
    }
  }

  return jumlah;
}

console.log(hitungHurufVokal("Genesis Digital"));
