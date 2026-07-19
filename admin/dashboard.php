<?php
require_once dirname(__DIR__) . '/config.php';
require_admin();

$counts = [
    'vehicles' => (int)$db->query('SELECT COUNT(*) FROM vehicles')->fetchColumn(),
    'active'   => (int)$db->query('SELECT COUNT(*) FROM vehicles WHERE active = 1')->fetchColumn(),
    'sliders'  => (int)$db->query('SELECT COUNT(*) FROM sliders WHERE active = 1')->fetchColumn(),
    'messages' => (int)$db->query('SELECT COUNT(*) FROM messages WHERE is_read = 0')->fetchColumn(),
];
$lastMessages = $db->query('SELECT * FROM messages ORDER BY id DESC LIMIT 5')->fetchAll();

$adminTitle = 'Genel Bakış';
$adminActive = 'dashboard';
require __DIR__ . '/includes/admin-header.php';
?>

<div class="stat-cards">
  <a href="araclar.php" class="stat-card"><strong><?= $counts['vehicles'] ?></strong><span>Toplam Araç</span></a>
  <a href="araclar.php" class="stat-card"><strong><?= $counts['active'] ?></strong><span>Yayında Araç</span></a>
  <a href="slider.php" class="stat-card"><strong><?= $counts['sliders'] ?></strong><span>Aktif Slider</span></a>
  <a href="mesajlar.php" class="stat-card stat-card-orange"><strong><?= $counts['messages'] ?></strong><span>Okunmamış Mesaj</span></a>
</div>

<div class="panel">
  <div class="panel-head">
    <h2>Son Mesajlar</h2>
    <a href="mesajlar.php" class="btn-admin btn-sm-admin">Tümünü Gör</a>
  </div>
  <?php if (!$lastMessages): ?>
    <p class="empty">Henüz mesaj yok.</p>
  <?php else: ?>
  <table class="admin-table">
    <thead><tr><th>Ad</th><th>Telefon</th><th>Konu</th><th>Tarih</th><th></th></tr></thead>
    <tbody>
      <?php foreach ($lastMessages as $m): ?>
      <tr class="<?= $m['is_read'] ? '' : 'row-unread' ?>">
        <td><?= e($m['name']) ?></td>
        <td><?= e($m['phone']) ?></td>
        <td><?= e($m['subject']) ?></td>
        <td><?= e($m['created_at']) ?></td>
        <td><a href="mesajlar.php#msg-<?= (int)$m['id'] ?>" class="btn-link">Görüntüle</a></td>
      </tr>
      <?php endforeach; ?>
    </tbody>
  </table>
  <?php endif; ?>
</div>

<div class="panel">
  <div class="panel-head"><h2>Hızlı İşlemler</h2></div>
  <div class="quick-actions">
    <a href="arac-form.php" class="btn-admin">+ Yeni Araç Ekle</a>
    <a href="slider.php" class="btn-admin btn-secondary-admin">Ana Sayfa Görsellerini Düzenle</a>
    <a href="icerik.php" class="btn-admin btn-secondary-admin">Vizyon / Misyon Metinleri</a>
  </div>
</div>

<?php require __DIR__ . '/includes/admin-footer.php'; ?>
