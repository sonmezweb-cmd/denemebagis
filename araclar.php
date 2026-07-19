<?php
require_once __DIR__ . '/config.php';

$cat = trim((string)($_GET['kategori'] ?? ''));
$vites = trim((string)($_GET['vites'] ?? ''));
$yakit = trim((string)($_GET['yakit'] ?? ''));

$sql = 'SELECT * FROM vehicles WHERE active = 1';
$params = [];
if ($cat !== '')   { $sql .= ' AND category = ?'; $params[] = $cat; }
if ($vites !== '') { $sql .= ' AND gearbox = ?';  $params[] = $vites; }
if ($yakit !== '') { $sql .= ' AND fuel = ?';     $params[] = $yakit; }
$sql .= ' ORDER BY featured DESC, price_daily';

$st = $db->prepare($sql);
$st->execute($params);
$vehicles = $st->fetchAll();

$cats   = $db->query("SELECT DISTINCT category FROM vehicles WHERE active = 1 ORDER BY category")->fetchAll(PDO::FETCH_COLUMN);
$gears  = $db->query("SELECT DISTINCT gearbox FROM vehicles WHERE active = 1 ORDER BY gearbox")->fetchAll(PDO::FETCH_COLUMN);
$fuels  = $db->query("SELECT DISTINCT fuel FROM vehicles WHERE active = 1 ORDER BY fuel")->fetchAll(PDO::FETCH_COLUMN);

$pageTitle = 'Araçlarımız';
$pageDesc  = 'WizeGo Rent A Car araç filosu: ekonomik, orta sınıf, üst sınıf ve minivan araç kiralama seçenekleri. Tuzla / İstanbul.';
$activePage = 'araclar';
require __DIR__ . '/includes/header.php';
?>

<section class="page-hero">
  <div class="container">
    <h1 data-reveal>Araçlarımız</h1>
    <p data-reveal data-reveal-delay="100">Bakımlı, sigortalı ve her ihtiyaca uygun filomuzu keşfedin.</p>
  </div>
</section>

<section class="section">
  <div class="container">
    <form class="filter-bar" method="get" data-reveal>
      <div class="qb-field">
        <label for="fCat">Kategori</label>
        <select id="fCat" name="kategori" onchange="this.form.submit()">
          <option value="">Tümü</option>
          <?php foreach ($cats as $c): ?>
            <option value="<?= e($c) ?>" <?= $cat === $c ? 'selected' : '' ?>><?= e($c) ?></option>
          <?php endforeach; ?>
        </select>
      </div>
      <div class="qb-field">
        <label for="fGear">Vites</label>
        <select id="fGear" name="vites" onchange="this.form.submit()">
          <option value="">Tümü</option>
          <?php foreach ($gears as $g): ?>
            <option value="<?= e($g) ?>" <?= $vites === $g ? 'selected' : '' ?>><?= e($g) ?></option>
          <?php endforeach; ?>
        </select>
      </div>
      <div class="qb-field">
        <label for="fFuel">Yakıt</label>
        <select id="fFuel" name="yakit" onchange="this.form.submit()">
          <option value="">Tümü</option>
          <?php foreach ($fuels as $f): ?>
            <option value="<?= e($f) ?>" <?= $yakit === $f ? 'selected' : '' ?>><?= e($f) ?></option>
          <?php endforeach; ?>
        </select>
      </div>
      <?php if ($cat || $vites || $yakit): ?>
        <a href="araclar.php" class="btn btn-outline-dark btn-sm filter-clear">Filtreyi Temizle</a>
      <?php endif; ?>
    </form>

    <?php if (!$vehicles): ?>
      <p class="empty-note" data-reveal>Bu kriterlere uygun araç bulunamadı. Lütfen filtreyi değiştirin ya da bizi arayın.</p>
    <?php else: ?>
    <div class="vehicle-grid">
      <?php foreach ($vehicles as $i => $v): ?>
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
            <li><?= (int)$v['year'] ?></li>
          </ul>
          <div class="vehicle-foot">
            <div class="vehicle-price"><strong><?= format_price((float)$v['price_daily']) ?> ₺</strong><span>/ gün</span></div>
            <a href="<?= e(wa_link($db, $v['name'] . ' aracını kiralamak istiyorum.')) ?>" target="_blank" rel="noopener" class="btn btn-primary btn-sm">Hemen Kirala</a>
          </div>
        </div>
      </article>
      <?php endforeach; ?>
    </div>
    <?php endif; ?>
  </div>
</section>

<?php require __DIR__ . '/includes/footer.php'; ?>
