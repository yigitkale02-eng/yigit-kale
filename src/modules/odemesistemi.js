// BGT 132 - Hata Yönetimli (Try-Catch) Ödeme Sınıfı
export class OdemeSistemi {
    static islemYap(kartSahibi, kartNo, ay, yil, cvv) {
        if (!kartSahibi || kartSahibi.length < 3) throw new Error("Geçerli bir kart sahibi adı giriniz.");
        if (!kartNo || kartNo.length !== 16 || isNaN(kartNo)) throw new Error("Kart numarası 16 haneli rakam olmalıdır.");
        if (!ay || !yil || !cvv) throw new Error("Tarih veya CVV eksik.");
        
        return {
            mesaj: "Ödemeniz başarıyla alındı! Danışmanlık süreciniz başlıyor.",
            islemKodu: "TR-" + Math.floor(Math.random() * 100000)
        };
    }
}