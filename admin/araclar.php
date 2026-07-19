<?php
require_once dirname(__DIR__) . '/config.php';
require_admin();

$flash = '';
if ($_SERVER['REQUEST_METHOD'] === 'POST' && csrf_check()) {
    $id = (int)($_POST['id'] ?? 0);
    if (($_POST['action'] ?? '') === 'delete' && $id) {
        $db->prepare('DELETE FROM vehicles WHERE id = ?')->execute([$id]);
        $flash = 'Araç silindi.';
    } elseif (($_POST['action'] ?? '') === 'toggle' && $id) {
        $db->prepare('UPDATE vehicles SET active = 1 - active WHERE id = ?')->execute([$id]);
        $flash = 'Yayın durumu güncellendi.';
    } elseif (($_POST['action'] ?? '') === 'feature' && $id) {
        $db->prepare('UPDATE vehicles SET featured = 1 - featured WHERE id = ?')->execute([$id]);
        $flash = 'Öne çıkarma durumu güncellendi.';
    }
}

$vehicles = $db->query('SELECT * FROM vehicles ORDER BY id DESC')->fetchAll();

$adminTitle = 'Araçlar';
$adminActive = 'araclar';
require __DIR__ . '/includes/admin-header.php';
?>

<?php if ($flash): ?><p class="alert alert-success"><?= e($flash) ?></p><?php endif; ?>

<div class="panel">
  <div class="panel-head">
    <h2>Araç Listesi (<?= count($vehicles) ?>)</h2>
    <a href="arac-form.php" class="btn-admin">+ Yeni Araç Ekle</a>
  </div>
  <?php if (!$vehicles): ?>
    <p class="empty">Henüz araç eklenmemiş.</p>
  <?php else: ?>
  <table class="admin-table">
    <thead><tr><th>Görsel</th><th>Araç</th><th>Kategori</th><th>Günlük Fiyat</th><th>Durum</th><th>Öne Çıkan</th><th>İşlem</th></tr></thead>
    <tbody>
      <?php foreach ($vehicles as $v): ?>
      <tr>
        <td><img src="../<?= e($v['image']) ?>" alt="" class="thumb"></td>
        <td><strong><?= e($v['name']) ?></strong><br><small><?= e($v['gearbox']) ?> · <?= e($v['fuel']) ?> · <?= (int)$v['year'] ?></small></td>
        <td><?= e($v['category']) ?></td>
        <td><?= format_price((float)$v['price_daily']) ?> ₺</td>
        <td>
          <form method="post" class="inline-form"><?= csrf_field() ?>
            <input type="hidden" name="action" value="toggle"><input type="hidden" name="id" value="<?= (int)$v['id'] ?>">
            <button type="submit" class="pill <?= $v['active'] ? 'pill-on' : 'pill-off' ?>"><?= $v['active'] ? 'Yayında' : 'Pasif' ?></button>
          </form>
        </td>
        <td>
          <form method="post" class="inline-form"><?= csrf_field() ?>
            <input type="hidden" name="action" value="feature"><input type="hidden" name="id" value="<?= (int)$v['id'] ?>">
            <button type="submit" class="pill <?= $v['featured'] ? 'pill-star' : 'pill-off' ?>"><?= $v['featured'] ? '★ Öne Çıkan' : '☆ Normal' ?></button>
          </form>
        </td>
        <td class="actions">
          <a href="arac-form.php?id=<?= (int)$v['id'] ?>" class="btn-link">Düzenle</a>
          <form method="post" class="inline-form" onsubmit="return confirm('<?= e($v['name']) ?> silinsin mi?');"><?= csrf_field() ?>
            <input type="hidden" name="action" value="delete"><input type="hidden" name="id" value="<?= (int)$v['id'] ?>">
            <button type="submit" class="btn-link btn-danger-link">Sil</button>
          </form>
        </td>
      </tr>
      <?php endforeach; ?>
    </tbody>
  </table>
  <?php endif; ?>
</div>

<?php require __DIR__ . '/includes/admin-footer.php'; ?>
