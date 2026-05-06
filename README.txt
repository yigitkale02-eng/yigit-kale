# Yiğit Kale - Online Fitness & Vücut Geliştirme Platformu
### BGT 132 Yazılım Geliştirme Teknolojileri Final Projesi

Bu proje, sporcuların metabolik verilerini, hidrasyon ihtiyaçlarını, progressive overload gelişimlerini ve supplement gereksinimlerini kanıta dayalı algoritmalarla analiz eden, Nesne Yönelimli Programlama (OOP) prensiplerine uygun olarak geliştirilmiş modüler bir web uygulamasıdır.

---

## 🛠️ Kullanılan Teknolojiler
- **Frontend:** HTML5, CSS3, Bootstrap 5.3, FontAwesome 6.4
- **Backend / Programlama:** Vanilla JavaScript (ES6+ Modules, Object-Oriented Programming)
- **Sunucu Ortamı:** XAMPP (Apache)

---

## 🏗️ Proje Klasör Yapısı
```text
yigit-kale/
├── docs/                      # Gereksinim analizi ve UML diyagramları dökümanları
├── css/
│   └── style.css              # Premium Kırmızı-Siyah-Gold CSS Tasarımı
├── src/
│   ├── assets/
│   │   └── images/
│   │       └── yigit-profil.png  # Profil Fotoğrafı
│   ├── core/                  # Temel Sınıflar (Kapsülleme & Kalıtım)
│   │   ├── Kullanici.js
│   │   └── Sporcu.js
│   ├── modules/               # İş Mantığı ve Algoritmalar (Çok Biçimlilik)
│   │   ├── Hesaplayici.js
│   │   ├── SupplementRehberi.js
│   │   └── OdemeSistemi.js
│   └── ui/                    # Arayüz Çalıştırıcısı ve Hata Yönetimi (Try-Catch)
│       └── app.js
├── index.php                  # Ana Giriş Sayfası
└── README.md                  # Proje Dökümantasyonu
🎓 Akademik OOP Standartları (BGT 132)
Proje, ders müfredatındaki tüm zorunlu yazılım mimarisi kurallarına birebir uymaktadır:

1. Kapsülleme (Encapsulation)
Kullanici ve Sporcu sınıflarındaki tüm hassas veriler # (private) olarak tanımlanmış, doğrudan erişim engellenmiştir. Bu verilere erişim ve veri yazma süreçleri, kontrollü get ve set metotlarıyla denetlenmektedir. Böylece veri güvenliği ve bütünlüğü sağlanmıştır.

2. Kalıtım (Inheritance)
Sporcu sınıfı, Kullanici sınıfından extends anahtar kelimesiyle türetilmiştir. super() metodu çağrılarak üst sınıfın constructor yapısı ve metotları miras alınmış, böylece kod tekrarı engellenerek temiz bir sınıf hiyerarşisi kurulmuştur.

3. Çok Biçimlilik (Polymorphism)
SupplementRehberi.js ve Hesaplayici.js sınıflarındaki dinamik yapılar, sisteme girilen farklı girdi kombinasyonlarına (hedef, diyet, uyku, eklem vb.) göre bambaşka çıktılar üretecek esneklikte tasarlanmıştır. Algoritmaların esnekliği sayesinde çok biçimlilik prensibi kod seviyesinde simüle edilmiştir.

4. Hata Yönetimi (Exception Handling)
Kullanıcı kayıt işlemlerinde, giriş formlarında ve ödeme simülasyonlarında tüm veriler try-catch blokları içinde kontrol edilmektedir. Kurallara uymayan durumlarda programın çökmesi engellenerek throw new Error ile özel hata mesajları fırlatılmakta ve kullanıcıya uyarılar gösterilmektedir.

5. Simüle Veritabanı ve Oturum Yönetimi
Sistem, harici bir veritabanı sunucusuna bağımlı kalmadan taşınabilir çalışabilmesi amacıyla tarayıcının yerleşik localStorage yapısını kullanır. Kayıt olan kullanıcılar anahtar-değer (Key-Value) çifti olarak saklanır ve "Beni Hatırla" oturum kontrolleri bu veri tabanı üzerinden yönetilir.

🚀 Kurulum ve Çalıştırma Talimatları
Projede JavaScript ES6 Modülleri kullanıldığından, güvenlik (CORS) politikaları gereği tarayıcıda doğrudan çift tıklayarak çalıştırılamaz. Mutlaka bir lokal sunucu (XAMPP) kullanılmalıdır:

Proje klasörünü (yigit-kale) tamamen kopyalayıp C:/xampp/htdocs/ dizininin altına yapıştırın.

XAMPP Control Panel uygulamasını açın ve Apache servisini "Start" butonuna basarak başlatın.

Tarayıcınızı açın ve adres çubuğuna http://localhost/yigit-kale/ yazarak projeyi çalıştırın.