<?php
require_once __DIR__ . '/config.php';

$pageTitle = 'Nasıl Çalışır?';
$pageDesc  = 'WizeGo Rent A Car kiralama süreci: 4 adımda araç kiralama, gerekli evraklar ve sık sorulan sorular.';
$activePage = 'nasil';
require __DIR__ . '/includes/header.php';

$faqs = [
    ['Araç kiralamak için hangi belgeler gerekli?', 'Nüfus cüzdanı (veya pasaport) ve en az 2 yıllık sürücü belgesi yeterlidir. Kurumsal kiralamalarda vergi levhası ve imza sirküleri istenir.'],
    ['Yaş sınırı var mı?', 'Ekonomik ve orta sınıf araçlar için 21 yaş, üst sınıf araçlar için 25 yaş şartı aranır.'],
    ['Depozito alıyor musunuz?', 'Araç sınıfına göre değişen tutarda depozito alınır ve araç sorunsuz iade edildiğinde aynı gün iade edilir.'],
    ['Araçlar sigortalı mı?', 'Evet. Tüm araçlarımız kasko ve zorunlu trafik sigortalıdır.'],
    ['Kilometre sınırı var mı?', 'Günlük kiralamalarda 300 km, aylık kiralamalarda 5.000 km sınırı uygulanır. Detaylar sözleşmede belirtilir.'],
    ['Adresime araç teslim ediyor musunuz?', 'Evet. Tuzla ve çevre ilçelere ücretsiz, İstanbul geneline uygun ücretle vale teslimat yapıyoruz.'],
    ['Ödemeyi nasıl yapabilirim?', 'Nakit, havale/EFT ve kredi kartı ile ödeme kabul ediyoruz.'],
];
?>

<section class="page-hero">
  <div class="container">
    <h1 data-reveal>Nasıl Çalışır?</h1>
    <p data-reveal data-reveal-delay="100">Kiralama sürecimiz baştan sona şeffaf ve basittir.</p>
  </div>
</section>

<section class="section">
  <div class="container">
    <div class="section-head" data-reveal>
      <span class="section-kicker">Süreç</span>
      <h2>4 Adımda Aracınız Kapınızda</h2>
    </div>
    <div class="steps-grid">
      <div class="step" data-reveal><span class="step-num">01</span><h3>Aracını Seç</h3><p>Web sitemizden ya da WhatsApp'tan filomuzu inceleyin, size uygun aracı seçin.</p></div>
      <div class="step" data-reveal data-reveal-delay="100"><span class="step-num">02</span><h3>Rezervasyon Yap</h3><p>Tarih ve teslimat noktanızı iletin; aracınızı dakikalar içinde ayıralım.</p></div>
      <div class="step" data-reveal data-reveal-delay="200"><span class="step-num">03</span><h3>Sözleşme & Teslim</h3><p>Ehliyet ve kimliğinizle 5 dakikada sözleşmenizi yapalım, aracınızı teslim edelim.</p></div>
      <div class="step" data-reveal data-reveal-delay="300"><span class="step-num">04</span><h3>İade Et</h3><p>Süre sonunda aracı teslim edin; depozitonuz aynı gün iade edilsin.</p></div>
    </div>
  </div>
</section>

<section class="section section-gray">
  <div class="container form-narrow">
    <div class="section-head" data-reveal>
      <span class="section-kicker">Merak Edilenler</span>
      <h2>Sık Sorulan Sorular</h2>
    </div>
    <div class="faq-list" data-reveal>
      <?php foreach ($faqs as $i => [$q, $a]): ?>
      <details class="faq-item" <?= $i === 0 ? 'open' : '' ?>>
        <summary><?= e($q) ?></summary>
        <p><?= e($a) ?></p>
      </details>
      <?php endforeach; ?>
    </div>
  </div>
</section>

<?php require __DIR__ . '/includes/footer.php'; ?>
