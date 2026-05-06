// BGT 132 - Çok Biçimlilik (Polymorphism) ve Karar Destek Sınıfı
export class SupplementRehberi {
    static createProtocol(goal, diet, sleep, joint) {
        let protocol = [];

        if (diet === "yetersiz") {
            protocol.push({ name: "Whey Protein", description: "Protein makronuzu tamamlamak için pratik destek." });
        } else if (diet === "vegan") {
            protocol.push({ name: "Bitkisel Protein (Bezelye)", description: "Vegan sporcuların aminogram profilini tamamlar." });
            protocol.push({ name: "B12 & Demir Kompleksi", description: "Vegan beslenmede eksik kalabilecek mikro besinleri tamamlar." });
        }

        if (goal === "guc") {
            protocol.push({ name: "Kreatin Monohidrat", description: "Saf güç kazancı sağlar, hücreleri hidre eder (Her gün 5g)." });
        } else if (goal === "yag_yakimi") {
            protocol.push({ name: "L-Karnitin & Kafein", description: "Antrenmandaki yağ yakımını ve odaklanmayı artırır." });
        } else if (goal === "pump") {
            protocol.push({ name: "Sitrülin Malat", description: "Nitrik oksit seviyesini artırarak maksimum kas pumpı sağlar." });
        }

        if (sleep === "kutu") {
            protocol.push({ name: "ZMA (Çinko, Magnezyum, B6)", description: "Derin uykuyu destekleyerek geceleri doğal kas onarımını artırır." });
        } else if (sleep === "stresli") {
            protocol.push({ name: "Ashwagandha (KSM-66)", description: "Kortizol seviyelerini düşürerek anabolik ortamı korur." });
        }

        if (joint === "var") {
            protocol.push({ name: "Glukozamin & MSM", description: "Ağır antrenmanların eklemlere verdiği yükü hafifletir." });
        }

        if (protocol.length === 0) {
            protocol.push({ name: "Omega-3", description: "Genel hücre ve bağışıklık sağlığı için her sporcuya tavsiye edilir." });
        }

        return protocol;
    }
}