<?php
require_once __DIR__ . '/config.php';
$s = settings($db);

$pageTitle = 'Kurumsal — Biz Kimiz, Misyon & Vizyon';
$pageDesc  = 'WizeGo Rent A Car hakkında: biz kimiz, misyonumuz ve vizyonumuz. Tuzla / İstanbul merkezli güvenilir araç kiralama.';
$activePage = 'kurumsal';
require __DIR__ . '/includes/header.php';
?>

<section class="page-hero">
  <div class="container">
    <h1 data-reveal>Kurumsal</h1>
    <p data-reveal data-reveal-delay="100">Bizi tanıyın: değerlerimiz, hedeflerimiz ve çalışma şeklimiz.</p>
  </div>
</section>

<section class="section">
  <div class="container about-grid">
    <div data-reveal>
      <span class="section-kicker">Biz Kimiz?</span>
      <h2>WizeGo Rent A Car</h2>
      <p class="lead"><?= nl2br(e($s['about'])) ?></p>
    </div>
    <div class="about-side" data-reveal data-reveal-delay="150">
      <div class="about-card">
        <h3>Bir bakışta WizeGo</h3>
        <ul>
          <li><strong><?= e($s['stat_vehicles']) ?>+</strong> araçlık bakımlı filo</li>
          <li><strong><?= e($s['stat_customers']) ?>+</strong> mutlu müşteri</li>
          <li><strong><?= e($s['stat_partners']) ?>+</strong> kurumsal iş ortağı</li>
          <li><strong>7/24</strong> WhatsApp destek hattı</li>
        </ul>
      </div>
    </div>
  </div>
</section>

<section class="section section-dark">
  <div class="container mv-grid">
    <div class="mv-card" data-reveal>
      <div class="why-icon">🎯</div>
      <h2>Misyonumuz</h2>
      <p><?= nl2br(e($s['mission'])) ?></p>
    </div>
    <div class="mv-card" data-reveal data-reveal-delay="150">
      <div class="why-icon">🚀</div>
      <h2>Vizyonumuz</h2>
      <p><?= nl2br(e($s['vision'])) ?></p>
    </div>
  </div>
</section>

<section class="section">
  <div class="container">
    <div class="section-head" data-reveal>
      <span class="section-kicker">Değerlerimiz</span>
      <h2>Bizi Biz Yapan İlkeler</h2>
    </div>
    <div class="why-grid">
      <div class="why-card why-card-light" data-reveal><div class="why-icon">🤝</div><h3>Güven</h3><p>Sözleşmeden teslimata her adımda açık ve dürüst iletişim.</p></div>
      <div class="why-card why-card-light" data-reveal data-reveal-delay="100"><div class="why-icon">✨</div><h3>Kalite</h3><p>Her araç, teslim öncesi detaylı bakım ve temizlikten geçer.</p></div>
      <div class="why-card why-card-light" data-reveal data-reveal-delay="200"><div class="why-icon">⏱️</div><h3>Hız</h3><p>Zamanınız değerli; süreçlerimiz dakikalarla ölçülür.</p></div>
      <div class="why-card why-card-light" data-reveal data-reveal-delay="300"><div class="why-icon">📍</div><h3>Ulaşılabilirlik</h3><p>Tuzla merkezli, İstanbul'un her noktasına teslimat.</p></div>
    </div>
  </div>
</section>

<?php require __DIR__ . '/includes/footer.php'; ?>
