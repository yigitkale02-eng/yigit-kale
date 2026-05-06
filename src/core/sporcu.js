import { Kullanici } from './Kullanici.js';

// BGT 132 - Kalıtım (Inheritance Uygulandı)
export class Sporcu extends Kullanici {
    #boy;
    #kilo;
    #cinsiyet;

    constructor(isim, yas, boy, kilo, cinsiyet) {
        super(isim, yas);
        this.setBoy(boy);
        this.setKilo(kilo);
        this.#cinsiyet = cinsiyet;
    }

    getBoy() { return this.#boy; }
    setBoy(deger) {
        if (!deger || deger < 100 || deger > 250) throw new Error("Geçerli bir boy giriniz.");
        this.#boy = deger;
    }

    getKilo() { return this.#kilo; }
    setKilo(deger) {
        if (!deger || deger < 30 || deger > 250) throw new Error("Geçerli bir kilo giriniz.");
        this.#kilo = deger;
    }

    getCinsiyet() { return this.#cinsiyet; }
}