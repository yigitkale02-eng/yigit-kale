<!DOCTYPE html>
<html lang="tr" data-bs-theme="dark">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Yiğit Kale | Online Fitness & Vücut Geliştirme Koçluğu</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.2/css/all.min.css">
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@300;400;600;700;800&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="css/style.css">
</head>
<body class="bg-black text-light font-inter">

    <nav class="navbar navbar-expand-lg navbar-dark bg-black sticky-top border-bottom border-dark py-3">
        <div class="container">
            <a class="navbar-brand text-white fs-3 fw-bold tracking-wide text-uppercase" href="#">YİĞİT <span class="text-danger">KALE</span></a>
            <button class="navbar-toggler border-0" type="button" data-bs-toggle="collapse" data-bs-target="#navbarNav">
                <span class="navbar-toggler-icon"></span>
            </button>
            <div class="collapse navbar-collapse" id="navbarNav">
                <ul class="navbar-nav mx-auto text-uppercase fw-semibold fs-7">
                    <li class="nav-item"><a class="nav-link px-3 text-light hover-danger transition" href="#">Anasayfa</a></li>
                    <li class="nav-item"><a class="nav-link px-3 text-light hover-danger transition" href="#hakkimda">Hakkımda</a></li>
                    <li class="nav-item"><a class="nav-link px-3 text-light hover-danger transition" href="#araclar">Araçlar</a></li>
                    <li class="nav-item"><a class="nav-link px-3 text-light hover-danger transition" href="#yazilar">Yazılar</a></li>
                    <li class="nav-item"><a class="nav-link px-3 text-light hover-danger transition" href="#akademi">Egzersiz Akademisi</a></li>
                    <li class="nav-item"><a class="nav-link px-3 text-light hover-danger transition" href="#paketler">Paketler</a></li>
                </ul>
                <div class="d-flex gap-3 align-items-center mt-3 mt-lg-0">
                    <a href="#" id="menuGirisLink" class="text-light text-decoration-none text-uppercase fw-semibold fs-7 hover-danger transition" data-bs-toggle="modal" data-bs-target="#girisModali">Giriş Yap / Üye Ol</a>
                    <a href="#paketler" class="btn btn-danger rounded-0 px-4 py-2 text-uppercase fw-bold">Hemen Başla</a>
                </div>
            </div>
        </div>
    </nav>

    <header class="hero-section d-flex flex-column justify-content-center position-relative">
        <div class="position-absolute top-0 start-0 w-100 h-100 bg-dark opacity-75 z-0"></div>
        <div class="container position-relative z-1 mt-auto pt-5 text-center text-lg-start">
            <div class="row">
                <div class="col-lg-8">
                    <p class="text-danger fw-bold tracking-wide text-uppercase mb-2">HEDEF DEĞİL SİSTEM</p>
                    <h1 class="display-3 text-white fw-bold text-uppercase lh-1 mb-4" style="letter-spacing: -2px;">Türkiye'nin önde gelen <br>online fitness koçluk platformu.</h1>
                    <p class="lead text-secondary fw-light fs-5 mb-5 pe-lg-5">Kişiselleştirilmiş antrenman ve beslenme programlarıyla vücut geliştirme hedeflerine ulaş. Bilimsel veriler, disiplinli takip ve birebir koçluk desteğiyle potansiyelini açığa çıkar.</p>
                    <div class="d-flex flex-column flex-sm-row gap-3 justify-content-center justify-content-lg-start">
                        <a href="#paketler" class="btn btn-danger rounded-0 px-5 py-3 text-uppercase fw-bold fs-6">Hemen Başla</a>
                    </div>
                </div>
            </div>
        </div>
        <div class="mt-auto pb-4 position-relative z-1 text-center d-none d-lg-block w-100">
            <span class="d-block text-secondary text-uppercase tracking-wide fs-8 mb-2">Aşağı Kaydır</span>
            <i class="fa-solid fa-chevron-down text-danger fs-5 bounce-anim"></i>
        </div>
    </header>

    <section id="hakkimda" class="py-5" style="background-color: #050505;">
        <div class="container py-5">
            <div class="row align-items-center g-5">
                <div class="col-lg-7">
                    <div style="border-left: 4px solid #ff3333; padding-left: 25px;">
                        <h2 class="fw-bold mb-3 text-uppercase">Yiğit Kale Kimdir?</h2>
                        <p class="text-secondary fs-5 mb-4">Spor bilimlerine olan tutkuyu, akademik disiplin ve kanıta dayalı sistemlerle birleştiren profesyonel koçluk anlayışı.</p>
                        <p class="text-secondary mb-4">Benim sistemimde tahminlere veya "bro-science" hurafelerine yer yoktur. Her sporcu, genetik sınırlarını matematiksel veriler ve doğru mekanik gerilim prensipleriyle maksimuma çıkarmayı hak eder.</p>
                        <div class="card-custom border-0 p-4 mt-2" style="background: linear-gradient(145deg, #111, #050505); border-right: 3px solid #ff3333 !important;">
                            <div class="d-flex align-items-center">
                                <i class="fa-solid fa-microscope fs-2 text-danger me-3"></i>
                                <div>
                                    <h5 class="fw-bold mb-0">Kanıta Dayalı Ekol</h5>
                                    <p class="text-secondary small mb-0">Antrenman bilimi ve ileri düzey beslenme protokolleri.</p>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
                <div class="col-lg-5 text-center">
                    <img src="src/assets/images/yigit-profil.png" alt="Yiğit Kale" class="img-fluid rounded shadow-lg" style="border-bottom: 5px solid #ff3333; max-height: 500px;">
                </div>
            </div>
        </div>
    </section>

    <section id="sistem" class="py-5 bg-black border-top border-dark">
        <div class="container py-5">
            <div class="text-center mb-5">
                <h2 class="fw-bold mb-3 text-uppercase">Sistem Nasıl İşler?</h2>
                <p class="text-secondary">Başarı şansa bırakılmaz. Bilimsel döngü, sürekli analiz ve mükemmel sonuç.</p>
            </div>
            <div class="row g-4">
                <div class="col-md-4">
                    <div class="step-card p-4 bg-dark border border-secondary h-100 position-relative transition">
                        <span class="step-number text-danger opacity-25 position-absolute top-0 end-0 pe-3 pt-2">01</span>
                        <h4 class="text-white text-uppercase fw-bold mb-3 position-relative z-1">Analiz & Planlama</h4>
                        <p class="text-secondary mb-0 position-relative z-1">Detaylı anamnez formu ile metabolik durumun, yaşam tarzın ve hedeflerin analiz edilir.</p>
                    </div>
                </div>
                <div class="col-md-4">
                    <div class="step-card p-4 bg-dark border border-secondary h-100 position-relative transition">
                        <span class="step-number text-danger opacity-25 position-absolute top-0 end-0 pe-3 pt-2">02</span>
                        <h4 class="text-white text-uppercase fw-bold mb-3 position-relative z-1">Uygulama & Takip</h4>
                        <p class="text-secondary mb-0 position-relative z-1">Kişiselleştirilmiş antrenman başlar. Haftalık check-inler ile formun kontrol altında tutulur.</p>
                    </div>
                </div>
                <div class="col-md-4">
                    <div class="step-card p-4 bg-dark border border-secondary h-100 position-relative transition">
                        <span class="step-number text-danger opacity-25 position-absolute top-0 end-0 pe-3 pt-2">03</span>
                        <h4 class="text-white text-uppercase fw-bold mb-3 position-relative z-1">Optimizasyon</h4>
                        <p class="text-secondary mb-0 position-relative z-1">Vücudunun verdiği tepkilere göre program revize edilir. Sürekli gelişim sağlanır.</p>
                    </div>
                </div>
            </div>
        </div>
    </section>

    <section id="araclar" class="py-5" style="background-color: #050505;">
        <div class="container py-5">
            <div class="text-center mb-5">
                <h2 class="fw-bold mb-3 text-uppercase">Ücretsiz Araçlar</h2>
                <p class="text-secondary">Online fitness koçluğundan hesaplama araçlarına her şey tek çatı altında.</p>
            </div>

            <div class="row g-4">
                <div class="col-lg-8">
                    <div class="calc-card bg-dark border border-secondary p-4 h-100">
                        <div class="d-flex align-items-center mb-4">
                            <i class="fa-solid fa-calculator fs-3 text-danger me-3"></i>
                            <h4 class="text-white fw-bold mb-0">Kalori & Makro Hesaplayıcı</h4>
                        </div>
                        <form id="bmrForm">
                            <div class="row g-3 mb-3">
                                <div class="col-md-6"><input type="text" class="form-control bg-black border-dark text-light rounded-0" id="isim" placeholder="İsim (Giriş yapıldıysa otomatik gelir)"></div>
                                <div class="col-md-6 d-flex gap-2">
                                    <input type="radio" class="btn-check" name="cinsiyet" id="erkek" value="erkek" checked>
                                    <label class="btn btn-outline-secondary rounded-0 w-50" for="erkek">Erkek</label>
                                    <input type="radio" class="btn-check" name="cinsiyet" id="kadin" value="kadin">
                                    <label class="btn btn-outline-secondary rounded-0 w-50" for="kadin">Kadın</label>
                                </div>
                            </div>
                            <div class="row g-3 mb-3">
                                <div class="col-4"><input type="number" class="form-control bg-black border-dark text-light rounded-0" id="yas" placeholder="Yaş"></div>
                                <div class="col-4"><input type="number" class="form-control bg-black border-dark text-light rounded-0" id="boy" placeholder="Boy (cm)"></div>
                                <div class="col-4"><input type="number" class="form-control bg-black border-dark text-light rounded-0" id="kilo" placeholder="Kilo (kg)"></div>
                            </div>
                            <div class="mb-4">
                                <select class="form-select bg-black border-dark text-light rounded-0" id="hedef">
                                    <option value="hacim">Hacim / Kilo Alma</option>
                                    <option value="koruma">Kiloyu Koruma</option>
                                    <option value="definasyon">Definasyon / Kilo Verme</option>
                                </select>
                            </div>
                            <button type="button" id="btnHesapla" class="btn btn-danger w-100 rounded-0 fw-bold py-3 text-uppercase">Hesapla</button>
                        </form>
                        <div id="sonucAlani" class="mt-4 p-4 border border-danger bg-black" style="display: none;">
                            <h5 class="text-danger fw-bold text-center mb-2">GÜNLÜK KALORİ İHTİYACI</h5>
                            <p class="display-5 text-white fw-bold mb-3 text-center" id="bmrSonuc"></p>
                            <div id="makroSonuc" class="border-top border-secondary pt-3 text-center text-secondary"></div>
                        </div>
                    </div>
                </div>

                <div class="col-lg-4">
                    <div class="calc-card bg-dark border border-secondary p-4 h-100 d-flex flex-column justify-content-center text-center">
                        <i class="fa-solid fa-droplet fs-1 text-primary mb-3"></i>
                        <h4 class="text-white fw-bold mb-3">Günlük Su İhtiyacı</h4>
                        <div class="mb-3 text-start">
                            <input type="number" class="form-control bg-black border-dark text-light rounded-0 form-control-lg" id="suKilo" placeholder="Kilonuz (kg)">
                        </div>
                        <button type="button" id="btnSuHesapla" class="btn btn-outline-primary w-100 rounded-0 fw-bold py-3 text-uppercase mb-4">Hesapla</button>
                        <div id="suSonucAlani" class="p-3 bg-black border border-primary" style="display:none;">
                            <p class="text-primary mb-1">Günlük Tüketim:</p>
                            <p class="display-6 fw-bold text-white mb-0" id="suSonucYazisi"></p>
                        </div>
                    </div>
                </div>

                <div class="col-12 mt-4">
                    <div class="calc-card bg-dark border border-secondary p-4">
                        <div class="d-flex align-items-center mb-4">
                            <i class="fa-solid fa-dumbbell fs-3 text-warning me-3"></i>
                            <h4 class="text-white fw-bold mb-0">Progressive Overload Takibi</h4>
                        </div>
                        <p class="text-secondary small mb-4">Son antrenmanındaki verileri gir. Sistem tahmini 1RM (Tekrar Maksimumu) değerini hesaplasın.</p>
                        <form id="overloadForm">
                            <div class="row g-3 mb-3">
                                <div class="col-md-4"><input type="text" class="form-control bg-black border-dark text-light rounded-0" id="hareket" placeholder="Hareket Adı"></div>
                                <div class="col-md-4"><input type="number" class="form-control bg-black border-dark text-light rounded-0" id="kaldirilanAgirlik" placeholder="Ağırlık (kg)"></div>
                                <div class="col-md-4"><input type="number" class="form-control bg-black border-dark text-light rounded-0" id="tekrar" placeholder="Tekrar Sayısı"></div>
                            </div>
                            <button type="button" id="btnOverload" class="btn btn-outline-warning w-100 rounded-0 fw-bold py-3 text-uppercase">Hedefi Analiz Et</button>
                        </form>
                        <div id="overloadSonucAlani" class="mt-4 p-4 border border-warning bg-black" style="display: none;">
                            <div class="row text-center">
                                <div class="col-md-6 border-end border-secondary">
                                    <p class="text-secondary mb-1">Tahmini 1RM (Maksimum Güç):</p>
                                    <p class="display-5 text-warning fw-bold mb-0" id="birRmSonuc"></p>
                                </div>
                                <div class="col-md-6 mt-3 mt-md-0">
                                    <p class="text-secondary mb-1">Gelecek Hafta Hedefi (+2.5kg):</p>
                                    <p class="display-5 text-white fw-bold mb-0" id="gelecekHedefSonuc"></p>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>

                <div class="col-12 mt-4">
                    <div class="calc-card bg-dark border border-secondary p-4">
                        <div class="d-flex align-items-center mb-4">
                            <i class="fa-solid fa-pills fs-3 text-success me-3"></i>
                            <h4 class="text-white fw-bold mb-0">Akıllı Supplement Testi</h4>
                        </div>
                        <form id="supplementForm">
                            <div class="row g-3 mb-4">
                                <div class="col-md-3">
                                    <select class="form-select bg-black border-dark text-light rounded-0" id="supHedef">
                                        <option value="guc">Maksimum Güç & Hacim</option>
                                        <option value="yag_yakimi">Definasyon & Yağ Yakımı</option>
                                        <option value="pump">Damarlanma & Pump</option>
                                    </select>
                                </div>
                                <div class="col-md-3">
                                    <select class="form-select bg-black border-dark text-light rounded-0" id="supDiyet">
                                        <option value="yetersiz">Zorlanıyorum (Protein Yetersiz)</option>
                                        <option value="yeterli">Düzenli ve Yeterli</option>
                                        <option value="vegan">Vegan / Vejetaryen</option>
                                    </select>
                                </div>
                                <div class="col-md-3">
                                    <select class="form-select bg-black border-dark text-light rounded-0" id="supUyku">
                                        <option value="iyi">Uykum İyi</option>
                                        <option value="kutu">Sabahları Yorgun Kalkıyorum</option>
                                        <option value="stresli">Gün İçi Stres Seviyem Yüksek</option>
                                    </select>
                                </div>
                                <div class="col-md-3">
                                    <select class="form-select bg-black border-dark text-light rounded-0" id="supEklem">
                                        <option value="yok">Eklem Sorunum Yok</option>
                                        <option value="var">Ağrı ve Hassasiyet Var</option>
                                    </select>
                                </div>
                            </div>
                            <button type="button" id="btnSupplement" class="btn btn-outline-success w-100 rounded-0 fw-bold py-3 text-uppercase">Protokolü Oluştur</button>
                        </form>
                        <div id="supplementSonucAlani" class="mt-4" style="display: none;">
                            <div class="d-flex justify-content-center mb-3">
                                <div class="border border-success rounded-pill px-4 py-2 bg-black">
                                    <h6 class="fw-bold mb-0 text-success text-uppercase">Kişiselleştirilmiş Supplement Protokolü</h6>
                                </div>
                            </div>
                            <div class="p-4 border border-secondary bg-black">
                                <ul id="supplementListe" class="list-unstyled text-secondary mb-0"></ul>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </section>

    <section id="yazilar" class="py-5 bg-black">
        <div class="container py-5">
            <div class="d-flex justify-content-between align-items-end mb-5">
                <div>
                    <h2 class="fw-bold mb-2 text-uppercase">Uzman Yazıları</h2>
                    <p class="text-secondary mb-0">Fitness, beslenme ve bilimsel antrenman üzerine makaleler.</p>
                </div>
                <button class="btn btn-outline-light d-none d-md-block">Tümünü Gör</button>
            </div>
            <div class="row g-4">
                <div class="col-md-4">
                    <div class="card-custom h-100 p-4">
                        <span class="badge bg-danger mb-3">Antrenman</span>
                        <h5 class="fw-bold">Mekanik Gerilim Neden Önemli?</h5>
                        <p class="text-secondary small mt-2">Hipertrofinin temel kuralı olan mekanik gerilimi nasıl maksimize edersiniz?</p>
                        <a href="#" class="text-danger text-decoration-none small fw-bold mt-auto d-inline-block pt-3">Devamını Oku &rarr;</a>
                    </div>
                </div>
                <div class="col-md-4">
                    <div class="card-custom h-100 p-4">
                        <span class="badge bg-danger mb-3">Beslenme</span>
                        <h5 class="fw-bold">Definasyon Dönemi Yanılgıları</h5>
                        <p class="text-secondary small mt-2">Kilo verirken kas kaybetmemek için karbonhidrat döngüsü nasıl kurulmalı?</p>
                        <a href="#" class="text-danger text-decoration-none small fw-bold mt-auto d-inline-block pt-3">Devamını Oku &rarr;</a>
                    </div>
                </div>
                <div class="col-md-4">
                    <div class="card-custom h-100 p-4">
                        <span class="badge bg-danger mb-3">Supplement</span>
                        <h5 class="fw-bold">Kreatin Kullanım Rehberi</h5>
                        <p class="text-secondary small mt-2">Yükleme yapmak şart mı? Bilimsel araştırmalar kreatin hakkında ne söylüyor?</p>
                        <a href="#" class="text-danger text-decoration-none small fw-bold mt-auto d-inline-block pt-3">Devamını Oku &rarr;</a>
                    </div>
                </div>
            </div>
        </div>
    </section>

    <section id="akademi" class="py-5" style="background-color: #050505;">
        <div class="container py-5 text-center">
            <h2 class="fw-bold mb-4 text-uppercase">Egzersiz Akademisi</h2>
            <div class="card-custom p-5 border border-danger mx-auto" style="max-width: 800px; background: radial-gradient(circle, #222 0%, #000 100%);">
                <i class="fa-brands fa-youtube text-danger" style="font-size: 60px; margin-bottom: 20px;"></i>
                <h3 class="fw-bold text-white mt-3">Doğru Form & Teknik Kütüphanesi</h3>
                <p class="text-secondary mb-4">Kapsamlı egzersiz video rehberi çok yakında sadece üyelerimize özel olarak aktif edilecek.</p>
                <button class="btn btn-danger rounded-0 px-4 py-2 text-uppercase fw-bold">Haberdar Et</button>
            </div>
        </div>
    </section>

    <section id="paketler" class="py-5 bg-black border-top border-dark">
        <div class="container py-5">
            <div class="row justify-content-center g-4">
                
                <div class="col-lg-4 col-md-6">
                    <div class="card-custom bg-dark h-100 p-0 d-flex flex-column rounded-0" style="border: 1px solid #333;">
                        <div class="p-4 text-center border-bottom border-dark">
                            <h6 class="text-white fw-bold mb-4 tracking-wide text-uppercase">Antrenman Planı</h6>
                            <h2 class="fw-bold text-gold mb-0">1990 ₺</h2>
                        </div>
                        <div class="p-4 flex-grow-1 bg-black">
                            <ul class="list-unstyled text-secondary small mb-5">
                                <li class="py-3 border-bottom border-dark">Kişiye özel antrenman planı</li>
                                <li class="py-3 border-bottom border-dark">Kardiyo planlaması</li>
                                <li class="py-3 border-bottom border-dark">Supplement önerileri</li>
                                <li class="py-3 border-bottom border-dark">Tek seferlik planlama</li>
                            </ul>
                        </div>
                        <div class="p-4 bg-black mt-auto">
                            <button class="btn border-gold text-gold w-100 rounded-0 py-2 fw-bold" data-bs-toggle="modal" data-bs-target="#odemeModali">DETAYLI BİLGİ</button>
                        </div>
                    </div>
                </div>

                <div class="col-lg-4 col-md-6">
                    <div class="card-custom bg-dark h-100 p-0 d-flex flex-column rounded-0" style="border: 1px solid #d4af37;">
                        <div class="p-4 text-center border-bottom border-dark">
                            <h6 class="text-gold fw-bold mb-4 tracking-wide text-uppercase">Naturel Pro</h6>
                            <h2 class="fw-bold text-gold mb-0">21.000 ₺</h2>
                        </div>
                        <div class="p-4 flex-grow-1 bg-black">
                            <ul class="list-unstyled text-secondary small mb-5">
                                <li class="py-3 border-bottom border-dark">Kişiye özel antrenman programı</li>
                                <li class="py-3 border-bottom border-dark">Kalori ve makro planlamaları</li>
                                <li class="py-3 border-bottom border-dark">Haftalık raporlama ve kontrol</li>
                                <li class="py-3 border-bottom border-dark">Sınırsız WhatsApp iletişim</li>
                            </ul>
                        </div>
                        <div class="p-4 bg-black mt-auto">
                            <button class="btn bg-gold text-black w-100 rounded-0 py-2 fw-bold" data-bs-toggle="modal" data-bs-target="#odemeModali">DETAYLI BİLGİ</button>
                        </div>
                    </div>
                </div>

                <div class="col-lg-4 col-md-6">
                    <div class="card-custom bg-dark h-100 p-0 d-flex flex-column rounded-0" style="border: 1px solid #333;">
                        <div class="p-4 text-center border-bottom border-dark">
                            <h6 class="text-white fw-bold mb-4 tracking-wide text-uppercase">İleri Seviye Paket</h6>
                            <h2 class="fw-bold text-gold mb-0">26.000 ₺</h2>
                        </div>
                        <div class="p-4 flex-grow-1 bg-black">
                            <ul class="list-unstyled text-secondary small mb-5">
                                <li class="py-3 border-bottom border-dark">İleri düzey manipülasyonlar</li>
                                <li class="py-3 border-bottom border-dark">Medikal testlerin değerlendirilmesi</li>
                                <li class="py-3 border-bottom border-dark">Blast/Cruise yönlendirmeleri</li>
                                <li class="py-3 border-bottom border-dark">12 Hafta sıkı takip</li>
                            </ul>
                        </div>
                        <div class="p-4 bg-black mt-auto">
                            <button class="btn border-gold text-gold w-100 rounded-0 py-2 fw-bold" data-bs-toggle="modal" data-bs-target="#odemeModali">DETAYLI BİLGİ</button>
                        </div>
                    </div>
                </div>

            </div>
        </div>
    </section>

    <div class="modal fade" id="girisModali" tabindex="-1" aria-hidden="true">
        <div class="modal-dialog modal-dialog-centered">
            <div class="modal-content bg-black border border-danger rounded-0">
                
                <div class="modal-header border-bottom border-dark p-0">
                    <ul class="nav nav-tabs w-100 border-0" id="authTabs" role="tablist">
                        <li class="nav-item w-50 text-center" role="presentation">
                            <button class="nav-link active text-light w-100 rounded-0 border-0 py-3 text-uppercase fw-bold" id="login-tab" data-bs-toggle="tab" data-bs-target="#login-panel" type="button" role="tab">Giriş Yap</button>
                        </li>
                        <li class="nav-item w-50 text-center" role="presentation">
                            <button class="nav-link text-light w-100 rounded-0 border-0 py-3 text-uppercase fw-bold" id="register-tab" data-bs-toggle="tab" data-bs-target="#register-panel" type="button" role="tab">Kayıt Ol</button>
                        </li>
                    </ul>
                </div>

                <div class="modal-body p-4">
                    <div class="tab-content">
                        
                        <div class="tab-pane fade show active" id="login-panel" role="tabpanel">
                            <form id="girisFormu">
                                <div class="mb-3">
                                    <input type="text" class="form-control bg-dark border-secondary text-light rounded-0" id="girisKullaniciAdi" placeholder="Kullanıcı Adı" required>
                                </div>
                                <div class="mb-3">
                                    <input type="password" class="form-control bg-dark border-secondary text-light rounded-0" id="girisSifre" placeholder="Şifre" required>
                                </div>
                                <div class="mb-4 form-check text-start">
                                    <input type="checkbox" class="form-check-input bg-dark border-secondary" id="beniUnutma">
                                    <label class="form-check-label text-secondary small" for="beniUnutma">Beni Hatırla</label>
                                </div>
                                <button type="button" id="btnGirisYap" class="btn btn-danger w-100 rounded-0 fw-bold py-3 text-uppercase">Giriş Yap</button>
                            </form>
                        </div>

                        <div class="tab-pane fade" id="register-panel" role="tabpanel">
                            <form id="kayitFormu">
                                <div class="mb-3">
                                    <input type="text" class="form-control bg-dark border-secondary text-light rounded-0" id="kayitKullaniciAdi" placeholder="Yeni Kullanıcı Adı" required>
                                </div>
                                <div class="mb-3">
                                    <input type="password" class="form-control bg-dark border-secondary text-light rounded-0" id="kayitSifre" placeholder="Şifre Belirleyin (En az 4 haneli)" required>
                                </div>
                                <div class="mb-4">
                                    <input type="password" class="form-control bg-dark border-secondary text-light rounded-0" id="kayitSifreTekrar" placeholder="Şifre Tekrar" required>
                                </div>
                                <button type="button" id="btnKayitOl" class="btn btn-outline-danger w-100 rounded-0 fw-bold py-3 text-uppercase">Hesap Oluştur</button>
                            </form>
                        </div>

                    </div>
                </div>
            </div>
        </div>
    </div>

    <div class="modal fade" id="odemeModali" tabindex="-1" aria-hidden="true">
        <div class="modal-dialog modal-dialog-centered">
            <div class="modal-content bg-black border border-gold rounded-0">
                <div class="modal-header border-bottom border-dark">
                    <h5 class="modal-title text-gold fw-bold">Güvenli Ödeme Ağı</h5>
                    <button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal"></button>
                </div>
                <div class="modal-body p-4">
                    <div id="odemeMesajAlani"></div>
                    <form id="odemeFormu">
                        <input type="text" class="form-control bg-dark border-secondary text-light rounded-0 mb-3" id="kartSahibi" placeholder="KART SAHİBİ">
                        <input type="text" class="form-control bg-dark border-secondary text-light rounded-0 mb-3" id="kartNo" placeholder="KART NUMARASI" maxlength="16">
                        <div class="d-flex gap-2 mb-4">
                            <input type="text" class="form-control bg-dark border-secondary text-light rounded-0 w-50" id="sktAy" placeholder="AY (01)" maxlength="2">
                            <input type="text" class="form-control bg-dark border-secondary text-light rounded-0 w-50" id="sktYil" placeholder="YIL (26)" maxlength="2">
                            <input type="text" class="form-control bg-dark border-secondary text-light rounded-0 w-50" id="cvv" placeholder="CVV" maxlength="3">
                        </div>
                        <button type="button" id="btnOdemeYap" class="btn bg-gold text-black w-100 rounded-0 fw-bold py-3">Ödemeyi Tamamla</button>
                    </form>
                </div>
            </div>
        </div>
    </div>

    <footer class="bg-black py-5 border-top border-dark">
        <div class="container text-center text-secondary small">
            &copy; 2026 Yiğit Kale Coaching. BGT 132 Final Projesi. Tüm Hakları Saklıdır.
        </div>
    </footer>
    <section class="py-5 bg-black border-top border-dark text-center">
        <div class="container">
            <button type="button" id="btnUyeListele" class="btn btn-outline-warning rounded-0 px-4 py-2 text-uppercase fw-bold">Kayıtlı Üyeleri Listele (SQL Simülasyonu)</button>
            <div id="uyeListesiAlani" class="mt-4 p-4 border border-warning bg-dark mx-auto" style="display: none; max-width: 500px;">
                <h5 class="text-warning fw-bold mb-3 text-uppercase">Kayıtlı Üyeler Veritabanı</h5>
                <ul id="uyeListesi" class="list-group list-group-flush text-start font-inter"></ul>
            </div>
        </div>
    </section>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/js/bootstrap.bundle.min.js"></script>
    <script type="module" src="src/ui/app.js"></script>
</body>
</html>