<?php
$adminErr = isset($_GET['err']) && $_GET['err'] === '1';
$rezOk = isset($_GET['ok']) && $_GET['ok'] === '1';
?>
<!DOCTYPE html>
<html lang="tr">
<head>
  <meta charset="UTF-8" />
  <meta name="viewport" content="width=device-width, initial-scale=1" />
  <title>Mavera Bistro | Online Rezervasyon</title>
  <meta name="description" content="Mavera Bistro online rezervasyon sistemi. Şube seçin, kişi sayısını belirleyin ve hızlıca masanızı ayırtın.">
  <link rel="stylesheet" href="style.css" />

  <link rel="icon" type="image/svg+xml"
        href='data:image/svg+xml;utf8,<svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 64 64"><rect width="64" height="64" rx="14" fill="%232563eb"/><path d="M21 16h4v32h-4z" fill="white"/><path d="M28 16h4v14c0 4-3 7-7 7h-4v-4h4c2 0 3-1 3-3V16z" fill="white"/><path d="M40 16h3v32h-3z" fill="white"/><path d="M45 16h4v12c0 6-4 10-10 10h-2v-4h2c4 0 6-2 6-6V16z" fill="white" opacity="0.95"/></svg>'>
</head>
<body>

<?php if($rezOk): ?>
  <div id="flashToast" class="toast toast-success" role="status" aria-live="polite">
    ✅ Rezervasyon alındı
  </div>
<?php endif; ?>


<!-- TOP BAR -->
<div class="topbar">
  <div class="container topbar-inner">
    <div class="topbar-left">
      <span>📍 İstanbul</span>
      <span class="sep">•</span>
      <span>⏰ 12:00–23:30</span>
      <span class="sep">•</span>
      <span>☎️ 0 (212) 555 55 55</span>
    </div>

    <div class="topbar-right">
      <a href="#contact">İletişim</a>
      <span class="sep">•</span>
      <a href="#faq">SSS</a>
      <span class="sep">•</span>
      <button class="btn btn-sm btn-admin" id="adminOpen" type="button">Admin Girişi</button>
    </div>
  </div>
</div>

<!-- HEADER -->
<header class="header">
  <div class="container header-inner">
    <a class="brand" href="#home" aria-label="Mavera Bistro">
      <span class="brand-badge">🍽️</span>
      <div>
        <div class="brand-title">Mavera Bistro</div>
        <div class="brand-sub">Lezzet • Atmosfer • Kusursuz Servis</div>
      </div>
    </a>

    <nav class="nav">
      <a href="#home">Ana Sayfa</a>
      <a href="#about">Hakkımızda</a>
      <a href="#menu">Menü</a>
      <a href="#branches">Şubeler</a>
      <a href="#events">Etkinlikler</a>
      <a class="nav-cta" href="#reservation">Rezervasyon</a>
    </nav>
  </div>
</header>

<main>

  <section id="home" class="hero-clean">

  <div class="container hero-inner">

    <!-- SOL -->
    <div class="hero-text">

      <span class="pill pill-soft">Online Rezervasyon Sistemi</span>

      <h1 class="hero-title">
        Masanızı<br>
        <span class="hero-accent">dakikalar içinde</span><br>
        ayırtın
      </h1>

      <p class="hero-desc">
        Mavera Bistro’ta şubenizi seçin, tarih ve saati belirleyin.
        Kapasite kontrolü otomatik yapılır, rezervasyonunuz güvenle oluşturulur.
      </p>

      <div class="hero-actions">
        <a class="btn btn-primary btn-lg" href="#reservation">Rezervasyon Yap</a>
        <a class="btn btn-outline btn-lg" href="#menu">Menüyü İncele</a>
      </div>

      <div class="stats stats-clean">
        <div class="stat">
          <div class="stat-number">4</div>
          <div class="stat-label">Şube</div>
        </div>
        <div class="stat">
          <div class="stat-number">80+</div>
          <div class="stat-label">Masa</div>
        </div>
        <div class="stat">
          <div class="stat-number">7/24</div>
          <div class="stat-label">Online</div>
        </div>
      </div>

    </div>

    <!-- SAĞ -->
    <aside class="hero-card hero-card-clean hero-card-highlight">
      <h3>Hızlı Rezervasyon</h3>
      <p class="muted">Sadece 1 dakikada masanız hazır.</p>

      <ul class="hero-info">
        <li>📞 0 (212) 555 55 55</li>
        <li>✉️ rezervasyon@bulutrestaurant.com</li>
        <li>🕒 12:00 – 23:30</li>
      </ul>

      <a class="btn btn-primary btn-block" href="#reservation">
        Rezervasyon Formunu Aç
      </a>

      <div class="note note-soft">
        10+ kişi için telefonla iletişime geçiniz.
      </div>
    </aside>

  </div>
</section>



  <!-- ABOUT -->
  <section id="about" class="section">
    <div class="container">
      <div class="section-head">
        <span class="kicker">Hikayemiz</span>
        <h2>Hakkımızda</h2>
        <p>Mevsimsel ürünler, imza reçeteler ve sıcak bir atmosfer</p>
      </div>

      <div class="grid-2">
        <div class="panel">
          <h3>Mavera Bistro</h3>
          <p>
            Mavera Bistro; modern mutfak yorumları, taze ve yerel ürünler, şık sunumlar ve güçlü servis kültürü ile
            lezzeti bir deneyime dönüştürür.
          </p>
          <p>
            Online rezervasyon sistemimiz ile şubenizi seçip tarih-saat aralığını belirleyerek masanızı hızlıca ayırtabilirsiniz.
            Rezervasyon bilgileri güvenli şekilde kayıt altına alınır.
          </p>

          <div class="highlights">
            <div class="highlight">
              <div class="h-ico">🥘</div>
              <div>
                <div class="h-title">Mevsimsel Menü</div>
                <div class="h-sub">Yerel ürünler ve şef dokunuşu</div>
              </div>
            </div>
            <div class="highlight">
              <div class="h-ico">🕯️</div>
              <div>
                <div class="h-title">Atmosfer</div>
                <div class="h-sub">Rahat oturma düzeni ve sıcak ambiyans</div>
              </div>
            </div>
            <div class="highlight">
              <div class="h-ico">🧾</div>
              <div>
                <div class="h-title">Şeffaf Süreç</div>
                <div class="h-sub">Slot ve kapasite kontrolü ile düzenli operasyon</div>
              </div>
            </div>
          </div>
        </div>

        <div class="panel">
          <h3>Çalışma Saatleri</h3>
          <div class="hours">
            <div class="hours-row"><span>Hafta içi</span><span>12:00–23:30</span></div>
            <div class="hours-row"><span>Cumartesi</span><span>12:00–00:30</span></div>
            <div class="hours-row"><span>Pazar</span><span>12:00–23:30</span></div>
          </div>

          <div class="callout">
            <strong>Online Rezervasyon:</strong> 7/24 erişilebilir.
          </div>

          <h3 style="margin-top:14px;">Öne Çıkanlar</h3>
          <div class="chips">
            <span class="chip">Vegan Seçenek</span>
            <span class="chip">Glutensiz</span>
            <span class="chip">Çocuk Menüsü</span>
            <span class="chip">Özel Gün</span>
          </div>
        </div>
      </div>
    </div>
  </section>

  <!-- MENU -->
  <section id="menu" class="section section-soft">
    <div class="container">
      <div class="section-head">
        <span class="kicker">Seçkiler</span>
        <h2>Menü</h2>
        <p>İmza lezzetlerimizden seçkiler</p>
      </div>

      <div class="cards cards-3">
  <div class="card card-accent">
    <div class="card-head">
      <div class="tag tag-purple">Şefin İmzası</div>
      <div class="card-ico">🍄</div>
    </div>
    <h3>Trüflü Mantarlı Risotto</h3>
    <p>Kremamsı risotto, mantar çeşitleri ve trüf aroması</p>
  </div>

  <div class="card card-accent">
    <div class="card-head">
      <div class="tag tag-blue">Popüler</div>
      <div class="card-ico">🐟</div>
    </div>
    <h3>Izgara Somon</h3>
    <p>Mevsim sebzeleri ve limonlu sos ile</p>
  </div>

  <div class="card card-accent">
    <div class="card-head">
      <div class="tag tag-green">Vegan</div>
      <div class="card-ico">🥗</div>
    </div>
    <h3>Fırın Sebze Kasesi</h3>
    <p>Kinoa, fırın sebzeler, tahinli sos</p>
  </div>

  <div class="card">
    <div class="card-head">
      <div class="tag tag-orange">Başlangıç</div>
      <div class="card-ico">🥖</div>
    </div>
    <h3>Humus &amp; Focaccia</h3>
    <p>Zeytinyağlı humus ve sıcak focaccia</p>
  </div>

  <div class="card">
    <div class="card-head">
      <div class="tag tag-pink">Tatlı</div>
      <div class="card-ico">🍰</div>
    </div>
    <h3>San Sebastian</h3>
    <p>Karamelize kabuk, yumuşak iç doku</p>
  </div>

  <div class="card">
    <div class="card-head">
      <div class="tag tag-sky">İçecek</div>
      <div class="card-ico">🍋</div>
    </div>
    <h3>Ev Yapımı Limonata</h3>
    <p>Taze nane ve limon ile</p>
  </div>
</div>
    </div>
  </section>

  <!-- BRANCHES -->
  <section id="branches" class="section">
    <div class="container">
      <div class="section-head">
        <span class="kicker">Lokasyonlar</span>
        <h2>Şubeler</h2>
        <p>Şubeyi seçin, rezervasyon formunda otomatik işaretlensin</p>
      </div>

      <div class="doctor-grid">
        <div class="doctor">
          <div class="avatar avatar-galata">🗼</div>
          <div class="d-body">
            <div class="d-name">Galata</div>
            <div class="d-meta">Merkez • 12:00–23:30</div>
            <div class="d-tags"><span>Bahçe</span><span>Vale</span><span>Şarap</span></div>
            <button class="d-btn" type="button" data-branch="Galata">Rezervasyon Yap</button>
          </div>
        </div>

        <div class="doctor">
          <div class="avatar avatar-fener">🌊</div>
          <div class="d-body">
            <div class="d-name">Fenerbahçe</div>
            <div class="d-meta">Anadolu • 12:00–23:30</div>
            <div class="d-tags"><span>Deniz Esintisi</span><span>Canlı Müzik</span></div>
            <button class="d-btn" type="button" data-branch="Fenerbahçe">Rezervasyon Yap</button>
          </div>
        </div>

        <div class="doctor">
          <div class="avatar avatar-maslak">🏙️</div>
          <div class="d-body">
            <div class="d-name">Maslak</div>
            <div class="d-meta">Avrupa • 12:00–00:30 (Cmt)</div>
            <div class="d-tags"><span>Terasa Açık</span><span>Kokteyl</span></div>
            <button class="d-btn" type="button" data-branch="Maslak">Rezervasyon Yap</button>
          </div>
        </div>

        <div class="doctor">
          <div class="avatar avatar-bostanci">🌿</div>
          <div class="d-body">
            <div class="d-name">Bostancı</div>
            <div class="d-meta">Anadolu • 12:00–23:30</div>
            <div class="d-tags"><span>Family</span><span>Otopark</span></div>
            <button class="d-btn" type="button" data-branch="Bostancı">Rezervasyon Yap</button>
          </div>
        </div>
      </div>
    </div>
  </section>

  <!-- EVENTS -->
  <section id="events" class="section section-soft">
    <div class="container">
      <div class="section-head">
        <span class="kicker">Duyurular</span>
        <h2>Etkinlikler</h2>
        <p>Güncel duyurular ve kampanyalar</p>
      </div>

      <div class="cards cards-3">
  <div class="card card-accent">
    <div class="card-head">
      <div class="tag tag-blue">Haftalık</div>
      <div class="card-ico">🎶</div>
    </div>
    <h3>Canlı Müzik Gecesi</h3>
    <p>Cuma 20:30 itibarıyla Fenerbahçe şubemizde canlı müzik.</p>
  </div>

  <div class="card card-accent">
    <div class="card-head">
      <div class="tag tag-green">Yeni</div>
      <div class="card-ico">🌿</div>
    </div>
    <h3>Mevsim Menüsü</h3>
    <p>Yeni sezon ürünleriyle hazırlanan menümüz raflarda.</p>
  </div>

  <div class="card card-accent">
    <div class="card-head">
      <div class="tag tag-pink">Özel Gün</div>
      <div class="card-ico">🎂</div>
    </div>
    <h3>Doğum Günü Paketleri</h3>
    <p>Özel masa süsleme ve tatlı ikramı seçenekleri.</p>
  </div>
</div>
    </div>
  </section>

  <!-- RESERVATION -->
  <section id="reservation" class="section">
    <div class="container">
      <div class="section-head">
        <h2>Online Rezervasyon</h2>
        <p>Lütfen bilgilerinizi eksiksiz girin</p>
      </div>

      <form id="rezForm" action="kaydet.php" method="post" class="form" novalidate>
        <div class="form-row">
          <div class="form-field">
            <label>Ad</label>
            <input type="text" name="ad" placeholder="Adınız" required>
          </div>
          <div class="form-field">
            <label>Soyad</label>
            <input type="text" name="soyad" placeholder="Soyadınız" required>
          </div>
        </div>

        <div class="form-row">
          <div class="form-field">
            <label>Telefon</label>
            <input id="telInput" type="text" name="telefon" placeholder="Telefon numaranız" inputmode="numeric" maxlength="11" required>
            <div class="field-hint">Sadece rakam giriniz (başında 0 olacak şekilde).</div>
          </div>
          <div class="form-field">
            <label>E-posta (opsiyonel)</label>
            <input type="email" name="email" placeholder="E-posta adresiniz">
            <div class="field-hint">Onay ve bilgilendirme için kullanılabilir.</div>
          </div>
        </div>

        <div class="form-row">
          <div class="form-field">
            <label>Şube</label>
            <select id="branchSelect" name="sube" required>
              <option value="" selected disabled>Şube seçin</option>
              <option>Galata</option>
              <option>Fenerbahçe</option>
              <option>Maslak</option>
              <option>Bostancı</option>
            </select>
            <div class="field-hint">Şubeye göre aynı tarih/saat kapasitesi doluysa sistem uyarır.</div>
          </div>

          <div class="form-field">
            <label>Kişi Sayısı</label>
            <input id="kisiInput" type="number" name="kisi_sayisi" min="1" max="10" value="2" required>
            <div class="field-hint">1–10 kişi. 10+ kişi için telefonla iletişime geçin.</div>
          </div>
        </div>

        <div class="form-row">
          <div class="form-field">
            <label>Tarih</label>
            <input id="tarihInput" type="date" name="tarih" required>
          </div>
          <div class="form-field">
            <label>Saat</label>
            <select id="saatSelect" name="saat" required>
              <option value="" selected disabled>Saat seçin</option>
              <optgroup label="Öğle">
                <option>12:00</option><option>12:30</option><option>13:00</option><option>13:30</option><option>14:00</option>
              </optgroup>
              <optgroup label="Akşam">
                <option>18:00</option><option>18:30</option><option>19:00</option><option>19:30</option><option>20:00</option><option>20:30</option>
                <option>21:00</option><option>21:30</option><option>22:00</option><option>22:30</option>
              </optgroup>
            </select>
            <div class="field-hint">Yoğun saatlerde erken rezervasyon önerilir.</div>
          </div>
        </div>

        <div class="form-row">
          <div class="form-field" style="grid-column:1 / -1;">
            <label>Notlar (opsiyonel)</label>
            <textarea name="notlar" rows="3" placeholder="Alerjen, doğum günü, pencere kenarı isteği vb."></textarea>
          </div>
        </div>

        <div id="formError" class="form-error" style="display:none;"></div>

        <button type="submit" class="btn btn-submit">Rezervasyonu Tamamla</button>

        <div class="legal">
          Rezervasyon oluşturduğunuzda, bilgilerinizin hizmet sunumu amacıyla işlenmesini kabul etmiş olursunuz.
        </div>
      </form>
    </div>
  </section>

  <!-- FAQ + CONTACT -->
  <section id="faq" class="section section-soft">
    <div class="container">
      <div class="grid-2">
        <div class="panel">
          <h3>Sık Sorulan Sorular</h3>
          <div class="faq">
            <details>
              <summary>Rezervasyon için hangi bilgiler gerekli?</summary>
              <p>Ad, soyad, telefon, şube seçimi ve tarih-saat bilgisi yeterlidir.</p>
            </details>
            <details>
              <summary>Aynı saat için rezervasyon kapasitesi doluysa ne olur?</summary>
              <p>Sistem, seçilen şube/tarih/saat slotu için kapasite kontrolü yapar ve doluysa rezervasyonu engeller.</p>
            </details>
            <details>
              <summary>Rezervasyonu iptal/erteleme nasıl yapılır?</summary>
              <p>Yönetim panelinden rezervasyon düzenleme/iptal işlemi yapılır.</p>
            </details>
          </div>
        </div>

        <div id="contact" class="panel">
          <h3>İletişim</h3>
          <p><strong>Telefon:</strong> 0 (212) 555 55 55</p>
          <p><strong>E-posta:</strong> rezervasyon@bulutrestaurant.com</p>
          <p><strong>Adres:</strong> İstanbul / Türkiye</p>

          <form class="mini-form" onsubmit="return false;">
            <input type="text" placeholder="Ad Soyad">
            <input type="email" placeholder="E-posta">
            <textarea rows="4" placeholder="Mesajınız..."></textarea>
            <button class="btn btn-outline">Gönder (Demo)</button>
          </form>
          <div class="muted2">Bu form demo amaçlıdır.</div>
        </div>
      </div>
    </div>
  </section>

</main>

<footer class="footer">
  <div class="container footer-inner">
    <div>
      <strong>Mavera Bistro</strong>
      <div class="muted2">© 2025 • Tüm hakları saklıdır.</div>
    </div>
    <div class="muted2">Gizlilik • Çerez Politikası</div>
  </div>
</footer>

<!-- ✅ ADMIN MODAL -->
<div class="modal-backdrop" id="adminModal" aria-hidden="true">
  <div class="modal-card" role="dialog" aria-modal="true" aria-labelledby="adminTitle">
    <button class="modal-close" type="button" id="adminClose" aria-label="Kapat">✕</button>

    <div class="modal-head">
      <div class="modal-badge">🔒</div>
      <div>
        <h3 id="adminTitle" style="margin:0;">Admin Girişi</h3>
        <div class="muted2">Yönetim paneline erişim</div>
      </div>
    </div>

    <?php if (isset($_GET['err']) && $_GET['err'] == '1'): ?>
      <div class="form-error" style="display:block;">Şifre yanlış. Tekrar deneyin.</div>
    <?php endif; ?>

    <form action="admin_login.php" method="post" class="form" style="margin-top:10px;">
      <div class="form-row">
        <div class="form-field" style="grid-column:1 / -1;">
          <label>Admin Şifresi</label>
          <input type="password" name="pass" placeholder="Şifre" required>
        </div>
      </div>

      <button type="submit" class="btn btn-submit">Giriş Yap</button>
    </form>
  </div>
</div>


<script>
  // ✅ Telefonu sadece rakam yap
  const telInput = document.getElementById('telInput');
  const form = document.getElementById('rezForm');
  const formError = document.getElementById('formError');
  const branchSelect = document.getElementById('branchSelect');
  const tarihInput = document.getElementById('tarihInput');
  const kisiInput = document.getElementById('kisiInput');

  function showError(msg){
    formError.style.display = 'block';
    formError.textContent = msg;
  }
  function clearError(){
    formError.style.display = 'none';
    formError.textContent = '';
  }

  telInput?.addEventListener('input', () => {
    telInput.value = telInput.value.replace(/\D/g,'').slice(0,11);
  });

  // ✅ Tarih min/max (bugün - +60 gün)
  (function setDateLimits(){
    if(!tarihInput) return;
    const now = new Date();
    const pad = (n) => String(n).padStart(2,'0');
    const today = `${now.getFullYear()}-${pad(now.getMonth()+1)}-${pad(now.getDate())}`;
    const max = new Date(now.getTime() + 60*24*60*60*1000);
    const maxStr = `${max.getFullYear()}-${pad(max.getMonth()+1)}-${pad(max.getDate())}`;
    tarihInput.min = today;
    tarihInput.max = maxStr;
  })();

  form?.addEventListener('submit', (e) => {
    clearError();

    const tel = (telInput?.value || '').trim();
    if(tel.length < 10){
      e.preventDefault();
      showError('Telefon numarası en az 10 haneli olmalıdır.');
      telInput?.focus();
      return;
    }

    const kisi = parseInt(kisiInput?.value || '0', 10);
    if(!kisi || kisi < 1 || kisi > 10){
      e.preventDefault();
      showError('Kişi sayısı 1 ile 10 arasında olmalıdır.');
      kisiInput?.focus();
      return;
    }

    if(!branchSelect?.value){
      e.preventDefault();
      showError('Lütfen şube seçin.');
      branchSelect?.focus();
      return;
    }
  });

  // ✅ Şube kartındaki buton tıklanınca formda şube seçilsin
  document.querySelectorAll('.d-btn').forEach(btn => {
    btn.addEventListener('click', () => {
      const val = btn.getAttribute('data-branch');
      if(branchSelect && val){
        branchSelect.value = val;
      }
      document.getElementById('reservation')?.scrollIntoView({behavior:'smooth'});
    });
  });

    // ✅ Admin modal (Topbar'daki Admin butonu açar)
  const adminOpen = document.getElementById('adminOpen');
  const adminModal = document.getElementById('adminModal');
  const adminClose = document.getElementById('adminClose');

  function openAdminModal(){
    if(!adminModal) return;
    adminModal.classList.add('is-open');
    adminModal.setAttribute('aria-hidden','false');
  }
  function closeAdminModal(){
    if(!adminModal) return;
    adminModal.classList.remove('is-open');
    adminModal.setAttribute('aria-hidden','true');
  }

  adminOpen?.addEventListener('click', openAdminModal);
  adminClose?.addEventListener('click', closeAdminModal);

  // dışarı tıklayınca kapat
  adminModal?.addEventListener('click', (e) => {
    if(e.target === adminModal) closeAdminModal();
  });

  // ESC ile kapat
  document.addEventListener('keydown', (e) => {
    if(e.key === 'Escape') closeAdminModal();
  });

  // yanlış şifre olursa (?err=1) modal otomatik açılsın
  const params = new URLSearchParams(window.location.search);
  if(params.get('err') === '1'){
    openAdminModal();
  }


  // rezervasyon kaydedildiyse kısa bildirim göster (3 sn) ve URL'den ?ok=1'i temizle
  const toast = document.getElementById('flashToast');
  if(toast){
    setTimeout(() => {
      toast.classList.add('is-hidden');
    }, 3000);

    // query paramı temizle (sayfa yenilenince tekrar görünmesin)
    const url = new URL(window.location.href);
    url.searchParams.delete('ok');
    window.history.replaceState({}, document.title, url.toString());
  }

</script>

</body>
</html>
