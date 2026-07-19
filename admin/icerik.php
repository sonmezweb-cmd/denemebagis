<?php
require_once dirname(__DIR__) . '/config.php';
require_admin();

$fields = [
    'İletişim Bilgileri' => [
        'phone'      => ['Telefon (görünen)', 'text'],
        'phone_link' => ['Telefon (uluslararası, örn +905304724369)', 'text'],
        'whatsapp'   => ['WhatsApp numarası (örn 905304724369)', 'text'],
        'instagram'  => ['Instagram linki', 'text'],
        'email'      => ['E-posta', 'text'],
        'address'    => ['Adres', 'text'],
        'work_hours' => ['Çalışma saatleri', 'text'],
        'map_embed'  => ['Google Maps embed adresi', 'text'],
    ],
    'Kurumsal Metinler' => [
        'about'          => ['Biz Kimiz?', 'textarea'],
        'mission'        => ['Misyonumuz', 'textarea'],
        'vision'         => ['Vizyonumuz', 'textarea'],
        'corporate_text' => ['Kurumsal kiralama metni', 'textarea'],
    ],
    'İstatistikler (ana sayfa sayaçları)' => [
        'stat_customers' => ['Mutlu müşteri sayısı', 'text'],
        'stat_vehicles'  => ['Araç sayısı', 'text'],
        'stat_years'     => ['Tecrübe (yıl)', 'text'],
        'stat_partners'  => ['Kurumsal partner sayısı', 'text'],
    ],
    'Genel' => [
        'site_name' => ['Site adı', 'text'],
        'slogan'    => ['Slogan', 'text'],
    ],
];

$flash = ''; $error = '';
if ($_SERVER['REQUEST_METHOD'] === 'POST' && csrf_check()) {
    if (($_POST['action'] ?? '') === 'password') {
        $current = (string)($_POST['current'] ?? '');
        $new     = (string)($_POST['new'] ?? '');
        $st = $db->prepare('SELECT * FROM admins WHERE id = ?');
        $st->execute([(int)$_SESSION['admin_id']]);
        $admin = $st->fetch();
        if (!$admin || !password_verify($current, $admin['pass_hash'])) {
            $error = 'Mevcut şifre hatalı.';
        } elseif (mb_strlen($new) < 8) {
            $error = 'Yeni şifre en az 8 karakter olmalıdır.';
        } else {
            $db->prepare('UPDATE admins SET pass_hash = ? WHERE id = ?')
               ->execute([password_hash($new, PASSWORD_DEFAULT), $admin['id']]);
            $flash = 'Şifreniz güncellendi.';
        }
    } else {
        $up = $db->prepare('INSERT INTO settings (key, value) VALUES (?, ?) ON CONFLICT(key) DO UPDATE SET value = excluded.value');
        foreach ($fields as $group) {
            foreach ($group as $key => $meta) {
                if (isset($_POST[$key])) {
                    $up->execute([$key, trim((string)$_POST[$key])]);
                }
            }
        }
        $flash = 'İçerikler kaydedildi.';
    }
}

$s = [];
foreach ($db->query('SELECT key, value FROM settings') as $row) { $s[$row['key']] = $row['value']; }

$adminTitle = 'İçerik & Ayarlar';
$adminActive = 'icerik';
require __DIR__ . '/includes/admin-header.php';
?>

<?php if ($flash): ?><p class="alert alert-success"><?= e($flash) ?></p><?php endif; ?>
<?php if ($error): ?><p class="alert alert-error"><?= e($error) ?></p><?php endif; ?>

<form method="post" class="admin-form">
  <?= csrf_field() ?>
  <?php foreach ($fields as $groupName => $group): ?>
  <div class="panel">
    <div class="panel-head"><h2><?= e($groupName) ?></h2></div>
    <div class="form-grid">
      <?php foreach ($group as $key => [$label, $type]): ?>
        <div class="af-field <?= $type === 'textarea' ? 'af-wide' : '' ?>">
          <label><?= e($label) ?></label>
          <?php if ($type === 'textarea'): ?>
            <textarea name="<?= e($key) ?>" rows="5"><?= e($s[$key] ?? '') ?></textarea>
          <?php else: ?>
            <input type="text" name="<?= e($key) ?>" value="<?= e($s[$key] ?? '') ?>">
          <?php endif; ?>
        </div>
      <?php endforeach; ?>
    </div>
  </div>
  <?php endforeach; ?>
  <div class="form-actions"><button type="submit" class="btn-admin">Tümünü Kaydet</button></div>
</form>

<div class="panel">
  <div class="panel-head"><h2>Şifre Değiştir</h2></div>
  <form method="post" class="admin-form">
    <?= csrf_field() ?>
    <input type="hidden" name="action" value="password">
    <div class="form-grid">
      <div class="af-field"><label>Mevcut Şifre</label><input type="password" name="current" required autocomplete="current-password"></div>
      <div class="af-field"><label>Yeni Şifre (en az 8 karakter)</label><input type="password" name="new" required minlength="8" autocomplete="new-password"></div>
    </div>
    <div class="form-actions"><button type="submit" class="btn-admin">Şifreyi Güncelle</button></div>
  </form>
</div>

<?php require __DIR__ . '/includes/admin-footer.php'; ?>
