<?php
require_once __DIR__ . '/config.php';

$sliders = $db->query('SELECT * FROM sliders WHERE active = 1 ORDER BY sort, id')->fetchAll();
$featured = $db->query('SELECT * FROM vehicles WHERE active = 1 AND featured = 1 ORDER BY price_daily LIMIT 6')->fetchAll();
if (!$featured) {
    $featured = $db->query('SELECT * FROM vehicles WHERE active = 1 ORDER BY id DESC LIMIT 6')->fetchAll();
}
$s = settings($db);

$pageTitle = 'Tuzla Araç Kiralama';
$activePage = 'index';
require __DIR__ . '/includes/header.php';
?>

<!-- HERO SLIDER -->
<section class="hero" id="hero">
  <?php foreach ($sliders as $i => $slide): ?>
  <div class="hero-slide <?= $i === 0 ? 'is-active' : '' ?>" style="background-image:url('<?= e($slide['image']) ?>')">
    <div class="hero-overlay"></div>
    <div class="container hero-content">
      <span class="hero-kicker">WizeGo Rent A Car</span>
      <h1><?= e($slide['title']) ?></h1>
      <p><?= e($slide['subtitle']) ?></p>
      <div class="hero-actions">
        <?php if ($slide['btn_text']): ?>
          <a href="<?= e($slide['btn_link']) ?>" class="btn btn-primary btn-lg"><?= e($slide['btn_text']) ?></a>
        <?php endif; ?>
        <a href="<?= e(wa_link($db, 'Merhaba, araç kiralamak istiyorum.')) ?>" target="_blank" rel="noopener" class="btn btn-outline btn-lg">WhatsApp'tan Yaz</a>
      </div>
    </div>
  </div>
  <?php endforeach; ?>
  <?php if (count($sliders) > 1): ?>
  <div class="hero-dots">
    <?php foreach ($sliders as $i => $slide): ?>
      <button class="hero-dot <?= $i === 0 ? 'is-active' : '' ?>" data-slide="<?= $i ?>" aria-label="Slayt <?= $i + 1 ?>"></button>
    <?php endforeach; ?>
  </div>
  <?php endif; ?>
  <div class="hero-scroll-hint" aria-hidden="true"><span></span></div>
</section>

<!-- HIZLI REZERVASYON -->
<section class="quick-book">
  <div class="container">
    <form class="quick-book-form" id="quickBook" data-wa="<?= e(wa_link($db)) ?>">
      <div class="qb-field">
        <label for="qbLocation">Alış Yeri</label>
        <input type="text" id="qbLocation" value="Tuzla / İstanbul" required>
      </div>
      <div class="qb-field">
        <label for="qbStart">Alış Tarihi</label>
        <input type="date" id="qbStart" required>
      </div>
      <div class="qb-field">
        <label for="qbEnd">İade Tarihi</label>
        <input type="date" id="qbEnd" required>
      </div>
      <div class="qb-field">
        <label for="qbType">Araç Tipi</label>
        <select id="qbType">
          <option>Farketmez</option>
          <option>Ekonomik</option>
          <option>Orta Sınıf</option>
          <option>Üst Sınıf</option>
          <option>Minivan</option>
        </select>
      </div>
      <button type="submit" class="btn btn-primary qb-submit">WhatsApp ile Rezervasyon</button>
    </form>
  </div>
</section>

<!-- ÖNE ÇIKAN ARAÇLAR -->
<section class="section">
  <div class="container">
    <div class="section-head" data-reveal>
      <span class="section-kicker">Filomuz</span>
      <h2>Öne Çıkan Araçlar</h2>
      <p>Her bütçeye ve her ihtiyaca uygun, bakımlı ve sigortalı araçlar.</p>
    </div>
    <div class="vehicle-grid">
      <?php foreach ($featured as $i => $v): ?>
      <article class="vehicle-card" data-reveal data-reveal-delay="<?= ($i % 3) * 100 ?>">
        <a href="arac-detay.php?id=<?= (int)$v['id'] ?>" class="vehicle-img">
          <img src="<?= e($v['image']) ?>" alt="<?= e($v['name']) ?>" loading="lazy">
          <span class="vehicle-cat"><?= e($v['category']) ?></span>
        </a>
        <div class="vehicle-body">
          <h3><a href="arac-detay.php?id=<?= (int)$v['id'] ?>"><?= e($v['name']) ?></a></h3>
          <ul class="vehicle-specs">
            <li><?= e($v['gearbox']) ?></li>
            <li><?= e($v['fuel']) ?></li>
            <li><?= (int)$v['seats'] ?> Koltuk</li>
          </ul>
          <div class="vehicle-foot">
            <div class="vehicle-price"><strong><?= format_price((float)$v['price_daily']) ?> ₺</strong><span>/ gün</span></div>
            <a href="<?= e(wa_link($db, $v['name'] . ' aracını kiralamak istiyorum.')) ?>" target="_blank" rel="noopener" class="btn btn-primary btn-sm">Hemen Kirala</a>
          </div>
        </div>
      </article>
      <?php endforeach; ?>
    </div>
    <div class="section-more" data-reveal>
      <a href="araclar.php" class="btn btn-outline-dark">Tüm Araçları Gör</a>
    </div>
  </div>
</section>

<!-- NEDEN WIZEGO -->
<section class="section section-dark why-section">
  <div class="container">
    <div class="section-head" data-reveal>
      <span class="section-kicker">Neden WizeGo?</span>
      <h2>Kiralamayı Kolaylaştırıyoruz</h2>
    </div>
    <div class="why-grid">
      <div class="why-card" data-reveal>
        <div class="why-icon">🛡️</div>
        <h3>Tam Sigortalı Filo</h3>
        <p>Tüm araçlarımız kasko ve trafik sigortalıdır; yola gönül rahatlığıyla çıkarsınız.</p>
      </div>
      <div class="why-card" data-reveal data-reveal-delay="100">
        <div class="why-icon">⚡</div>
        <h3>Dakikalar İçinde Teslim</h3>
        <p>Evrak süreçlerini sadeleştirdik. Rezervasyondan teslimata ortalama 15 dakika.</p>
      </div>
      <div class="why-card" data-reveal data-reveal-delay="200">
        <div class="why-icon">💬</div>
        <h3>7/24 WhatsApp Destek</h3>
        <p>Yolculuğunuzun her anında tek mesaj uzağınızdayız.</p>
      </div>
      <div class="why-card" data-reveal data-reveal-delay="300">
        <div class="why-icon">💳</div>
        <h3>Şeffaf Fiyat</h3>
        <p>Gizli ücret yok. Gördüğünüz fiyat, ödeyeceğiniz fiyattır.</p>
      </div>
    </div>
    <div class="stats-grid" data-reveal>
      <div class="stat"><span class="stat-num" data-count="<?= e($s['stat_customers']) ?>">0</span><span class="stat-plus">+</span><p>Mutlu Müşteri</p></div>
      <div class="stat"><span class="stat-num" data-count="<?= e($s['stat_vehicles']) ?>">0</span><span class="stat-plus">+</span><p>Araçlık Filo</p></div>
      <div class="stat"><span class="stat-num" data-count="<?= e($s['stat_years']) ?>">0</span><span class="stat-plus">+</span><p>Yıllık Tecrübe</p></div>
      <div class="stat"><span class="stat-num" data-count="<?= e($s['stat_partners']) ?>">0</span><span class="stat-plus">+</span><p>Kurumsal Partner</p></div>
    </div>
  </div>
</section>

<!-- MARKA ŞERİDİ -->
<div class="brand-strip" aria-hidden="true">
  <div class="brand-track">
    <?php for ($r = 0; $r < 2; $r++): foreach (['RENAULT', 'FIAT', 'TOYOTA', 'VOLKSWAGEN', 'MERCEDES-BENZ', 'HYUNDAI', 'PEUGEOT', 'FORD'] as $brand): ?>
      <span><?= e($brand) ?></span><i>•</i>
    <?php endforeach; endfor; ?>
  </div>
</div>

<!-- MÜŞTERİ YORUMLARI -->
<section class="section testimonial-section">
  <div class="container">
    <div class="section-head" data-reveal>
      <span class="section-kicker">Yorumlar</span>
      <h2>Müşterilerimiz Ne Diyor?</h2>
    </div>
    <div class="testimonial-grid">
      <?php
      $testimonials = [
          ['Emre K.', 'Bireysel Kiralama', 'Sabah aradım, öğlen araç kapımdaydı. Araç tertemizdi ve anlatılanın aynısıydı. Depozito iadesi de aynı gün yapıldı, tereddütsüz tavsiye ederim.'],
          ['Selin A.', 'Kurumsal Müşteri', 'Şirketimizin 4 araçlık filosunu 1 yıldır WizeGo yönetiyor. Bakım ve sigorta derdimiz kalmadı; ikame araç sözü ne verildiyse o yapıldı.'],
          ['Murat T.', 'Bireysel Kiralama', 'WhatsApp üzerinden 5 dakikada rezervasyon yaptım. Fiyatta sürpriz yok, sözleşme net. İstanbul’da bu kadar hızlısını görmedim.'],
      ];
      foreach ($testimonials as $i => [$tName, $tRole, $tText]): ?>
      <figure class="testimonial-card" data-reveal data-reveal-delay="<?= $i * 100 ?>">
        <div class="stars" aria-label="5 üzerinden 5 yıldız">★★★★★</div>
        <blockquote>“<?= e($tText) ?>”</blockquote>
        <figcaption><strong><?= e($tName) ?></strong><span><?= e($tRole) ?></span></figcaption>
      </figure>
      <?php endforeach; ?>
    </div>
  </div>
</section>

<!-- KURUMSAL BAND -->
<section class="section corporate-band">
  <div class="container corporate-inner">
    <div class="corporate-text" data-reveal>
      <span class="section-kicker">Şirketlere Özel</span>
      <h2>Kurumsal Filo Kiralama</h2>
      <p><?= nl2br(e(mb_substr($s['corporate_text'], 0, 260))) ?>…</p>
      <a href="kurumsal-kiralama.php" class="btn btn-primary">Detaylı Bilgi Al</a>
    </div>
    <div class="corporate-visual" data-reveal data-reveal-delay="150">
      <ul class="corporate-list">
        <li>Tek sözleşme ile çoklu araç yönetimi</li>
        <li>Bakım, sigorta ve lastik takibi bizde</li>
        <li>İkame araç garantisi</li>
        <li>Kurumsal faturalandırma</li>
      </ul>
    </div>
  </div>
</section>

<!-- NASIL ÇALIŞIR -->
<section class="section section-gray">
  <div class="container">
    <div class="section-head" data-reveal>
      <span class="section-kicker">Süreç</span>
      <h2>4 Adımda Aracınız Hazır</h2>
    </div>
    <div class="steps-grid">
      <div class="step" data-reveal><span class="step-num">01</span><h3>Aracını Seç</h3><p>Filomuzdan ihtiyacına uygun aracı belirle.</p></div>
      <div class="step" data-reveal data-reveal-delay="100"><span class="step-num">02</span><h3>Rezervasyon Yap</h3><p>WhatsApp'tan ya da telefonla tarihini ayırt.</p></div>
      <div class="step" data-reveal data-reveal-delay="200"><span class="step-num">03</span><h3>Evraklarını Getir</h3><p>Ehliyet ve kimlik yeterli; sözleşme 5 dakikada tamam.</p></div>
      <div class="step" data-reveal data-reveal-delay="300"><span class="step-num">04</span><h3>Yola Çık</h3><p>Aracını teslim al, güvenle yolculuğunun keyfini çıkar.</p></div>
    </div>
    <div class="section-more" data-reveal>
      <a href="nasil-calisir.php" class="btn btn-outline-dark">Tüm Detaylar & SSS</a>
    </div>
  </div>
</section>

<?php require __DIR__ . '/includes/footer.php'; ?>
