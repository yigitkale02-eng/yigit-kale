// BGT 132 - Temel Sınıf (Kapsülleme / Encapsulation Uygulandı)
export class Kullanici {
    #isim;
    #yas;

    constructor(isim, yas) {
        this.setIsim(isim);
        this.setYas(yas);
    }

    getIsim() { return this.#isim; }
    setIsim(deger) { this.#isim = deger || "Sporcu"; }

    getYas() { return this.#yas; }
    setYas(deger) {
        if (!deger || deger < 10 || deger > 100) throw new Error("Yaş 10 ile 100 arasında olmalıdır.");
        this.#yas = deger;
    }
}