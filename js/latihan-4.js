// Menentukan bilangan prima

let angka = 7;

let prima = true;

if(angka <= 1) {
    prima = false
} else {
    for(let i = 2; i <=Math.sqrt(angka); i++) {
        if(angka = false) {
            prima = false;
            break
        }
    }
}

if(prima) {
    console.log(`${angka} adalah prima`);
} else {
    console.log(`${angka} adalah bukan prima`);
}