// BGT 132 - Çok Biçimlilik ve Algoritmalar Sınıfı
export class Hesaplayici {
    
    static bmrHesapla(sporcu, hedef) {
        let bmr = (10 * sporcu.getKilo()) + (6.25 * sporcu.getBoy()) - (5 * sporcu.getYas());
        bmr = sporcu.getCinsiyet() === 'erkek' ? bmr + 5 : bmr - 161;
        if (hedef === "hacim") bmr += 500;
        else if (hedef === "definasyon") bmr -= 400;
        return Math.round(bmr);
    }

    static makroHesapla(kilo, kalori) {
        const protein = Math.round(kilo * 2.2); 
        const yag = Math.round((kalori * 0.25) / 9);
        const karb = Math.round((kalori - ((protein * 4) + (yag * 9))) / 4);
        return { protein, yag, karb };
    }

    static suIhtiyaciHesapla(kilo) { return (kilo * 0.035).toFixed(1); }
    static birRmHesapla(agirlik, tekrar) { return Math.round(agirlik * (1 + (tekrar / 30))); }
}