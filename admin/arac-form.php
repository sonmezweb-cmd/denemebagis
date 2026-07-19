<?php
require_once dirname(__DIR__) . '/config.php';
require_admin();

$id = (int)($_GET['id'] ?? $_POST['id'] ?? 0);
$vehicle = null;
if ($id) {
    $st = $db->prepare('SELECT * FROM vehicles WHERE id = ?');
    $st->execute([$id]);
    $vehicle = $st->fetch();
    if (!$vehicle) { header('Location: araclar.php'); exit; }
}

$allFeatures = $db->query('SELECT * FROM features ORDER BY name')->fetchAll();
$selectedFeatures = [];
if ($vehicle) {
    $st = $db->prepare('SELECT feature_id FROM vehicle_features WHERE vehicle_id = ?');
    $st->execute([$id]);
    $selectedFeatures = array_map('intval', $st->fetchAll(PDO::FETCH_COLUMN));
}

$error = '';
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    if (!csrf_check()) {
        $error = 'Oturum doğrulaması başarısız.';
    } else {
        $name  = trim((string)($_POST['name'] ?? ''));
        $cat   = trim((string)($_POST['category'] ?? 'Ekonomik'));
        $fuel  = trim((string)($_POST['fuel'] ?? 'Benzin'));
        $gear  = trim((string)($_POST['gearbox'] ?? 'Manuel'));
        $year  = (int)($_POST['year'] ?? date('Y'));
        $seats = (int)($_POST['seats'] ?? 5);
        $lugg  = (int)($_POST['luggage'] ?? 2);
        $price = (float)str_replace(',', '.', (string)($_POST['price_daily'] ?? 0));
        $desc  = trim((string)($_POST['description'] ?? ''));
        $featured = isset($_POST['featured']) ? 1 : 0;
        $active   = isset($_POST['active']) ? 1 : 0;
        $checked  = array_map('intval', (array)($_POST['features'] ?? []));

        if ($name === '' || $price <= 0) {
            $error = 'Araç adı ve geçerli bir günlük fiyat zorunludur.';
        } else {
            $newImage = handle_upload('image');
            if (!empty($_FILES['image']['name']) && $newImage === null) {
                $error = 'Görsel yüklenemedi. Sadece JPG, PNG veya WebP (max 5 MB) kabul edilir.';
            }
        }

        if ($error === '') {
            if ($vehicle) {
                $image = $newImage ?? $vehicle['image'];
                $db->prepare('UPDATE vehicles SET name=?, category=?, fuel=?, gearbox=?, year=?, seats=?, luggage=?, price_daily=?, image=?, description=?, featured=?, active=? WHERE id=?')
                   ->execute([$name, $cat, $fuel, $gear, $year, $seats, $lugg, $price, $image, $desc, $featured, $active, $id]);
            } else {
                $image = $newImage ?? 'assets/img/car-clio.svg';
                $db->prepare('INSERT INTO vehicles (name, category, fuel, gearbox, year, seats, luggage, price_daily, image, description, featured, active) VALUES (?,?,?,?,?,?,?,?,?,?,?,?)')
                   ->execute([$name, $cat, $fuel, $gear, $year, $seats, $lugg, $price, $image, $desc, $featured, $active]);
                $id = (int)$db->lastInsertId();
            }
            $db->prepare('DELETE FROM vehicle_features WHERE vehicle_id = ?')->execute([$id]);
            $insVF = $db->prepare('INSERT OR IGNORE INTO vehicle_features (vehicle_id, feature_id) VALUES (?, ?)');
            foreach ($checked as $fid) { $insVF->execute([$id, $fid]); }
            header('Location: araclar.php');
            exit;
        }
        // hata varsa formu girilen değerlerle tekrar doldur
        $vehicle = array_merge($vehicle ?? [], [
            'name' => $name, 'category' => $cat, 'fuel' => $fuel, 'gearbox' => $gear,
            'year' => $year, 'seats' => $seats, 'luggage' => $lugg,
            'price_daily' => $price, 'description' => $desc,
            'featured' => $featured, 'active' => $active,
            'image' => $vehicle['image'] ?? '',
        ]);
        $selectedFeatures = $checked;
    }
}

$adminTitle = $id ? 'Araç Düzenle' : 'Yeni Araç Ekle';
$adminActive = 'araclar';
require __DIR__ . '/includes/admin-header.php';

$val = fn(string $k, $d = '') => e((string)($vehicle[$k] ?? $d));
?>

<?php if ($error): ?><p class="alert alert-error"><?= e($error) ?></p><?php endif; ?>

<div class="panel">
  <form method="post" enctype="multipart/form-data" class="admin-form">
    <?= csrf_field() ?>
    <input type="hidden" name="id" value="<?= (int)$id ?>">

    <div class="form-grid">
      <div class="af-field af-wide">
        <label>Araç Adı *</label>
        <input type="text" name="name" value="<?= $val('name') ?>" required placeholder="Örn: Toyota Corolla">
      </div>
      <div class="af-field">
        <label>Kategori</label>
        <select name="category">
          <?php foreach (['Ekonomik', 'Orta Sınıf', 'Üst Sınıf', 'SUV', 'Minivan'] as $c): ?>
            <option <?= ($vehicle['category'] ?? '') === $c ? 'selected' : '' ?>><?= e($c) ?></option>
          <?php endforeach; ?>
        </select>
      </div>
      <div class="af-field">
        <label>Yakıt</label>
        <select name="fuel">
          <?php foreach (['Benzin', 'Dizel', 'Hibrit', 'Elektrik', 'LPG'] as $f): ?>
            <option <?= ($vehicle['fuel'] ?? '') === $f ? 'selected' : '' ?>><?= e($f) ?></option>
          <?php endforeach; ?>
        </select>
      </div>
      <div class="af-field">
        <label>Vites</label>
        <select name="gearbox">
          <?php foreach (['Manuel', 'Otomatik'] as $g): ?>
            <option <?= ($vehicle['gearbox'] ?? '') === $g ? 'selected' : '' ?>><?= e($g) ?></option>
          <?php endforeach; ?>
        </select>
      </div>
      <div class="af-field">
        <label>Model Yılı</label>
        <input type="number" name="year" min="2000" max="2035" value="<?= $val('year', date('Y')) ?>">
      </div>
      <div class="af-field">
        <label>Koltuk Sayısı</label>
        <input type="number" name="seats" min="2" max="17" value="<?= $val('seats', '5') ?>">
      </div>
      <div class="af-field">
        <label>Bagaj (valiz)</label>
        <input type="number" name="luggage" min="0" max="12" value="<?= $val('luggage', '2') ?>">
      </div>
      <div class="af-field">
        <label>Günlük Fiyat (₺) *</label>
        <input type="number" name="price_daily" min="1" step="0.01" value="<?= $val('price_daily') ?>" required>
      </div>
      <div class="af-field af-wide">
        <label>Açıklama</label>
        <textarea name="description" rows="4" placeholder="Aracın öne çıkan yönlerini yazın…"><?= $val('description') ?></textarea>
      </div>
      <div class="af-field af-wide">
        <label>Araç Görseli <?= $vehicle && $vehicle['image'] ? '(boş bırakılırsa mevcut görsel korunur)' : '' ?></label>
        <?php if (!empty($vehicle['image'])): ?>
          <img src="../<?= e($vehicle['image']) ?>" alt="" class="form-preview">
        <?php endif; ?>
        <input type="file" name="image" accept="image/jpeg,image/png,image/webp">
        <small>JPG, PNG veya WebP — en fazla 5 MB. Önerilen oran 16:10.</small>
      </div>
    </div>

    <fieldset class="feature-box">
      <legend>Donanım Özellikleri</legend>
      <p class="hint">Araçta bulunan özellikleri işaretleyin. Havuza yeni özellik eklemek için <a href="ozellikler.php">Araç Özellikleri</a> sayfasını kullanın.</p>
      <div class="feature-checks">
        <?php foreach ($allFeatures as $f): ?>
        <label class="check">
          <input type="checkbox" name="features[]" value="<?= (int)$f['id'] ?>" <?= in_array((int)$f['id'], $selectedFeatures, true) ? 'checked' : '' ?>>
          <span><?= e($f['name']) ?></span>
        </label>
        <?php endforeach; ?>
      </div>
    </fieldset>

    <div class="switch-row">
      <label class="check"><input type="checkbox" name="featured" <?= !empty($vehicle['featured']) ? 'checked' : '' ?>><span>Ana sayfada öne çıkar</span></label>
      <label class="check"><input type="checkbox" name="active" <?= $vehicle === null || !empty($vehicle['active']) ? 'checked' : '' ?>><span>Yayında (sitede göster)</span></label>
    </div>

    <div class="form-actions">
      <button type="submit" class="btn-admin"><?= $id ? 'Değişiklikleri Kaydet' : 'Aracı Ekle' ?></button>
      <a href="araclar.php" class="btn-admin btn-secondary-admin">Vazgeç</a>
    </div>
  </form>
</div>

<?php require __DIR__ . '/includes/admin-footer.php'; ?>
