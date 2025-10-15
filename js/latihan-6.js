// Menghitung kalimat

function hitung_kalimat(kalimat) {
    let arrayKata = kalimat.split(" ");
    return arrayKata.length;
}

let text = "Halo, saya andra elja prama";
console.log(hitung_kalimat(text));
