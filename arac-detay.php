<?php
require_once __DIR__ . '/config.php';

$id = (int)($_GET['id'] ?? 0);
$st = $db->prepare('SELECT * FROM vehicles WHERE id = ? AND active = 1');
$st->execute([$id]);
$v = $st->fetch();

if (!$v) {
    http_response_code(404);
    $pageTitle = 'Araç Bulunamadı';
    require __DIR__ . '/includes/header.php';
    echo '<section class="section"><div class="container"><h1>Araç bulunamadı</h1><p>Aradığınız araç yayından kaldırılmış olabilir.</p><a href="araclar.php" class="btn btn-primary">Tüm Araçlar</a></div></section>';
    require __DIR__ . '/includes/footer.php';
    exit;
}

$features = vehicle_features($db, (int)$v['id']);
$others = $db->prepare('SELECT * FROM vehicles WHERE active = 1 AND id != ? AND category = ? LIMIT 3');
$others->execute([$id, $v['category']]);
$others = $others->fetchAll();

$pageTitle = $v['name'] . ' Kiralama';
$pageDesc  = $v['name'] . ' kiralama — ' . $v['category'] . ' sınıfı, ' . $v['gearbox'] . ' vites, günlük ' . format_price((float)$v['price_daily']) . ' TL. Tuzla / İstanbul.';
$activePage = 'araclar';
require __DIR__ . '/includes/header.php';
?>

<section class="page-hero page-hero-sm">
  <div class="container">
    <nav class="breadcrumb" aria-label="breadcrumb">
      <a href="index.php">Ana Sayfa</a> / <a href="araclar.php">Araçlarımız</a> / <span><?= e($v['name']) ?></span>
    </nav>
  </div>
</section>

<section class="section">
  <div class="container detail-grid">
    <div class="detail-media" data-reveal>
      <img src="<?= e($v['image']) ?>" alt="<?= e($v['name']) ?>">
      <span class="vehicle-cat"><?= e($v['category']) ?></span>
    </div>
    <div class="detail-info" data-reveal data-reveal-delay="100">
      <h1><?= e($v['name']) ?></h1>
      <div class="detail-price"><strong><?= format_price((float)$v['price_daily']) ?> ₺</strong><span>/ gün</span></div>
      <p class="detail-desc"><?= nl2br(e($v['description'])) ?></p>

      <div class="spec-table">
        <div><span>Kategori</span><strong><?= e($v['category']) ?></strong></div>
        <div><span>Vites</span><strong><?= e($v['gearbox']) ?></strong></div>
        <div><span>Yakıt</span><strong><?= e($v['fuel']) ?></strong></div>
        <div><span>Model Yılı</span><strong><?= (int)$v['year'] ?></strong></div>
        <div><span>Koltuk</span><strong><?= (int)$v['seats'] ?></strong></div>
        <div><span>Bagaj</span><strong><?= (int)$v['luggage'] ?> Valiz</strong></div>
      </div>

      <?php if ($features): ?>
      <h2 class="detail-sub">Donanım Özellikleri</h2>
      <ul class="feature-tags">
        <?php foreach ($features as $f): ?>
          <li>✓ <?= e($f) ?></li>
        <?php endforeach; ?>
      </ul>
      <?php endif; ?>

      <div class="detail-cta">
        <a href="<?= e(wa_link($db, $v['name'] . ' aracını kiralamak istiyorum. Uygunluk ve fiyat bilgisi alabilir miyim?')) ?>" target="_blank" rel="noopener" class="btn btn-primary btn-lg">WhatsApp ile Kirala</a>
        <a href="tel:<?= e(setting($db, 'phone_link')) ?>" class="btn btn-outline-dark btn-lg">Hemen Ara</a>
      </div>

      <ul class="rent-terms">
        <li>21 yaş ve 2 yıllık ehliyet şartı aranır.</li>
        <li>Araçlar tam depo teslim edilir, tam depo iade alınır.</li>
        <li>Kasko ve trafik sigortası fiyata dahildir.</li>
      </ul>
    </div>
  </div>
</section>

<?php if ($others): ?>
<section class="section section-gray">
  <div class="container">
    <div class="section-head" data-reveal>
      <span class="section-kicker">Alternatifler</span>
      <h2>Benzer Araçlar</h2>
    </div>
    <div class="vehicle-grid">
      <?php foreach ($others as $i => $o): ?>
      <article class="vehicle-card" data-reveal data-reveal-delay="<?= $i * 100 ?>">
        <a href="arac-detay.php?id=<?= (int)$o['id'] ?>" class="vehicle-img">
          <img src="<?= e($o['image']) ?>" alt="<?= e($o['name']) ?>" loading="lazy">
          <span class="vehicle-cat"><?= e($o['category']) ?></span>
        </a>
        <div class="vehicle-body">
          <h3><a href="arac-detay.php?id=<?= (int)$o['id'] ?>"><?= e($o['name']) ?></a></h3>
          <div class="vehicle-foot">
            <div class="vehicle-price"><strong><?= format_price((float)$o['price_daily']) ?> ₺</strong><span>/ gün</span></div>
            <a href="arac-detay.php?id=<?= (int)$o['id'] ?>" class="btn btn-primary btn-sm">İncele</a>
          </div>
        </div>
      </article>
      <?php endforeach; ?>
    </div>
  </div>
</section>
<?php endif; ?>

<?php require __DIR__ . '/includes/footer.php'; ?>
