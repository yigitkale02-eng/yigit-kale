import { Sporcu } from '../core/Sporcu.js';
import { Hesaplayici } from '../modules/Hesaplayici.js';
import { SupplementRehberi } from '../modules/SupplementRehberi.js';
import { OdemeSistemi } from '../modules/OdemeSistemi.js';

document.addEventListener('DOMContentLoaded', () => {

    // --- BENİ HATIRLA / COKIE SİMÜLASYONU ---
    const hatirlananKullanici = localStorage.getItem('hatirlananKullanici');
    const isimInput = document.getElementById('isim');
    const menuGirisLink = document.getElementById('menuGirisLink');

    if (hatirlananKullanici) {
        if (isimInput) isimInput.value = hatirlananKullanici;
        if (menuGirisLink) {
            menuGirisLink.innerText = `Hoş geldin, ${hatirlananKullanici}`;
            menuGirisLink.removeAttribute('data-bs-toggle'); // Modalı kapat
        }
    }

    // --- YENİ: DİNAMİK KAYIT OLMA FONKSİYONU ---
    const btnKayitOl = document.getElementById('btnKayitOl');
    if (btnKayitOl) {
        btnKayitOl.addEventListener('click', () => {
            try {
                const kadi = document.getElementById('kayitKullaniciAdi').value.trim();
                const sifre = document.getElementById('kayitSifre').value.trim();
                const sifreTekrar = document.getElementById('kayitSifreTekrar').value.trim();

                if (!kadi || !sifre || !sifreTekrar) throw new Error("Lütfen tüm alanları doldurunuz.");
                if (sifre.length < 4) throw new Error("Şifre en az 4 haneli olmalıdır.");
                if (sifre !== sifreTekrar) throw new Error("Şifreler birbiriyle uyuşmuyor!");

                // LocalStorage'a kaydet (Simüle Veritabanı)
                localStorage.setItem(`user_${kadi}`, sifre);
                alert("Kayıt Başarılı! 'Giriş Yap' sekmesinden giriş yapabilirsiniz.");

                // Kayıt formunu sıfırla ve otomatik Giriş Yap sekmesine geçir
                document.getElementById('kayitFormu').reset();
                const loginTab = new bootstrap.Tab(document.getElementById('login-tab'));
                loginTab.show();

            } catch (hata) {
                alert("KAYIT HATASI: " + hata.message);
            }
        });
    }

    // --- DİNAMİK GİRİŞ YAPMA FONKSİYONU (Veritabanı Doğrulamalı) ---
    const btnGirisYap = document.getElementById('btnGirisYap');
    if (btnGirisYap) {
        btnGirisYap.addEventListener('click', () => {
            try {
                const kadi = document.getElementById('girisKullaniciAdi').value.trim();
                const sifre = document.getElementById('girisSifre').value.trim();
                const beniUnutma = document.getElementById('beniUnutma').checked;

                if (!kadi || !sifre) throw new Error("Kullanıcı adı ve şifre boş bırakılamaz.");

                // Simüle veritabanından kullanıcı şifresini çek
                const kayitliSifre = localStorage.getItem(`user_${kadi}`);

                if (!kayitliSifre) throw new Error("Böyle bir kullanıcı kayıtlı değil! Önce Kayıt Ol sekmesinden hesap açın.");
                if (kayitliSifre !== sifre) throw new Error("Hatalı şifre girdiniz!");

                // Beni Hatırla seçildiyse kalıcı kaydet, seçilmediyse geçici
                if (beniUnutma) {
                    localStorage.setItem('hatirlananKullanici', kadi);
                } else {
                    localStorage.removeItem('hatirlananKullanici');
                }

                // UI Güncelleme
                if (menuGirisLink) {
                    menuGirisLink.innerText = `Hoş geldin, ${kadi}`;
                    menuGirisLink.removeAttribute('data-bs-toggle');
                }
                if (isimInput) {
                    isimInput.value = kadi; // İsmi forma yaz
                }

                // Modalı kapat
                const modalElement = document.getElementById('girisModali');
                const modalInstance = bootstrap.Modal.getInstance(modalElement);
                if (modalInstance) modalInstance.hide();

                alert(`Giriş Başarılı! Keyifli antrenmanlar, ${kadi}.`);

            } catch (hata) {
                alert("GİRİŞ HATASI: " + hata.message);
            }
        });
    }
    
    // --- 1. KALORİ VE MAKRO HESAPLAYICI ---
    const btnHesapla = document.getElementById('btnHesapla');
    if (btnHesapla) {
        btnHesapla.addEventListener('click', () => {
            try {
                const isim = document.getElementById('isim').value;
                const yas = parseInt(document.getElementById('yas').value);
                const boy = parseInt(document.getElementById('boy').value);
                const kilo = parseInt(document.getElementById('kilo').value);
                const cinsiyet = document.querySelector('input[name="cinsiyet"]:checked')?.value;
                const hedef = document.getElementById('hedef').value;

                if (!cinsiyet) throw new Error("Cinsiyet seçimi yapınız.");

                const sporcu = new Sporcu(isim, yas, boy, kilo, cinsiyet);
                const bmr = Hesaplayici.bmrHesapla(sporcu, hedef);
                const makrolar = Hesaplayici.makroHesapla(sporcu.getKilo(), bmr);

                document.getElementById('bmrSonuc').innerText = `${bmr} kcal`;
                document.getElementById('makroSonuc').innerHTML = `
                    <div class="row">
                        <div class="col-4 border-end border-secondary"><strong class="text-white fs-5">${makrolar.protein}g</strong><br><small>Protein</small></div>
                        <div class="col-4 border-end border-secondary"><strong class="text-white fs-5">${makrolar.karb}g</strong><br><small>Karb</small></div>
                        <div class="col-4"><strong class="text-white fs-5">${makrolar.yag}g</strong><br><small>Yağ</small></div>
                    </div>`;
                document.getElementById('sonucAlani').style.display = 'block';
            } catch (hata) { alert("HATA: " + hata.message); }
        });
    }

    // --- 2. SU HESAPLAYICI ---
    const btnSuHesapla = document.getElementById('btnSuHesapla');
    if (btnSuHesapla) {
        btnSuHesapla.addEventListener('click', () => {
            try {
                const kilo = parseFloat(document.getElementById('suKilo').value);
                if (isNaN(kilo) || kilo <= 0) throw new Error("Kilonuzu giriniz.");
                document.getElementById('suSonucYazisi').innerText = `${Hesaplayici.suIhtiyaciHesapla(kilo)} L`;
                document.getElementById('suSonucAlani').style.display = 'block';
            } catch (hata) { alert("HATA: " + hata.message); }
        });
    }

    // --- 3. OVERLOAD HESAPLAYICI ---
    const btnOverload = document.getElementById('btnOverload');
    if (btnOverload) {
        btnOverload.addEventListener('click', () => {
            try {
                const agirlik = parseFloat(document.getElementById('kaldirilanAgirlik').value);
                const tekrar = parseInt(document.getElementById('tekrar').value);
                if (isNaN(agirlik) || isNaN(tekrar)) throw new Error("Verileri tam giriniz.");
                const birRm = Hesaplayici.birRmHesapla(agirlik, tekrar);
                document.getElementById('birRmSonuc').innerText = `${birRm} kg`;
                document.getElementById('gelecekHedefSonuc').innerText = `${birRm + 2.5} kg`;
                document.getElementById('overloadSonucAlani').style.display = 'block';
            } catch (hata) { alert("HATA: " + hata.message); }
        });
    }

    // --- 4. SUPPLEMENT TESTI ---
    const btnSupplement = document.getElementById('btnSupplement');
    if (btnSupplement) {
        btnSupplement.addEventListener('click', () => {
            try {
                const hedef = document.getElementById('supHedef').value;
                const diyet = document.getElementById('supDiyet').value;
                const uyku = document.getElementById('supUyku').value;
                const eklem = document.getElementById('supEklem').value;

                const oneriler = SupplementRehberi.createProtocol(hedef, diyet, uyku, eklem);
                const listeHTML = oneriler.map(item => `
                    <li class="mb-3 border-bottom border-dark pb-2">
                        <span class="text-white fw-semibold d-block fs-7"><i class="fa-solid fa-check text-success me-2"></i> ${item.name}</span>
                        <span class="small text-secondary" style="padding-left: 24px; display:block;">${item.description}</span>
                    </li>`).join('');
                
                document.getElementById('supplementListe').innerHTML = listeHTML;
                document.getElementById('supplementSonucAlani').style.display = 'block';
            } catch (hata) { alert("HATA: " + hata.message); }
        });
    }

    // --- 5. ÖDEME SİMÜLASYONU ---
    const btnOdemeYap = document.getElementById('btnOdemeYap');
    if (btnOdemeYap) {
        btnOdemeYap.addEventListener('click', () => {
            try {
                const kartSahibi = document.getElementById('kartSahibi').value;
                const kartNo = document.getElementById('kartNo').value;
                const ay = document.getElementById('sktAy').value;
                const yil = document.getElementById('sktYil').value;
                const cvv = document.getElementById('cvv').value;

                const sonuc = OdemeSistemi.islemYap(kartSahibi, kartNo, ay, yil, cvv);
                document.getElementById('odemeMesajAlani').innerHTML = `<div class="alert alert-success border-0 bg-gold text-black rounded-0 fw-bold">${sonuc.mesaj} (Kod: ${sonuc.islemKodu})</div>`;
            } catch (hata) {
                document.getElementById('odemeMesajAlani').innerHTML = `<div class="alert alert-danger border-0 rounded-0">${hata.message}</div>`;
            }
        });
    }
// --- GİZLİ YÖNETİCİ PANELİ: ÜYELERİ LİSTELEME ---
    const btnUyeListele = document.getElementById('btnUyeListele');
    if (btnUyeListele) {
        btnUyeListele.addEventListener('click', () => {
            const listAlani = document.getElementById('uyeListesiAlani');
            const liste = document.getElementById('uyeListesi');
            liste.innerHTML = ''; // Eski listeyi temizle

            let uyeSayisi = 0;

            // Tarayıcı hafızasındaki (LocalStorage) tüm anahtarları dön
            for (let i = 0; i < localStorage.length; i++) {
                const key = localStorage.key(i);
                
                // Eğer anahtar "user_" ile başlıyorsa bu bir üyedir
                if (key.startsWith('user_')) {
                    uyeSayisi++;
                    const kullaniciAdi = key.replace('user_', '');
                    const sifre = localStorage.getItem(key);

                    // Listeye ekle
                    liste.innerHTML += `
                        <li class="list-group-item bg-transparent text-secondary d-flex justify-content-between border-secondary px-0">
                            <span class="text-white"><i class="fa-solid fa-user text-danger me-2"></i> ${kullaniciAdi}</span>
                            <span class="font-monospace small">Şifre: ${sifre}</span>
                        </li>`;
                }
            }

            if (uyeSayisi === 0) {
                liste.innerHTML = `<li class="list-group-item bg-transparent text-secondary border-0 text-center">Henüz kayıtlı üye yok.</li>`;
            }

            // Paneli görünür yap
            listAlani.style.display = listAlani.style.display === 'none' ? 'block' : 'none';
        });
    }



});