<?php
require_once dirname(__DIR__) . '/config.php';
require_admin();

$flash = ''; $error = '';
if ($_SERVER['REQUEST_METHOD'] === 'POST' && csrf_check()) {
    $action = $_POST['action'] ?? '';
    $id = (int)($_POST['id'] ?? 0);

    if ($action === 'add' || $action === 'edit') {
        $title    = trim((string)($_POST['title'] ?? ''));
        $subtitle = trim((string)($_POST['subtitle'] ?? ''));
        $btnText  = trim((string)($_POST['btn_text'] ?? ''));
        $btnLink  = trim((string)($_POST['btn_link'] ?? ''));
        $sort     = (int)($_POST['sort'] ?? 0);
        $active   = isset($_POST['active']) ? 1 : 0;
        $newImage = handle_upload('image');

        if (!empty($_FILES['image']['name']) && $newImage === null) {
            $error = 'Görsel yüklenemedi. Sadece JPG, PNG veya WebP (max 5 MB) kabul edilir.';
        } elseif ($action === 'add') {
            if ($newImage === null) {
                $error = 'Yeni slider için görsel yüklemek zorunludur.';
            } else {
                $db->prepare('INSERT INTO sliders (image, title, subtitle, btn_text, btn_link, sort, active) VALUES (?,?,?,?,?,?,?)')
                   ->execute([$newImage, $title, $subtitle, $btnText, $btnLink, $sort, $active]);
                $flash = 'Slider eklendi.';
            }
        } else {
            $st = $db->prepare('SELECT image FROM sliders WHERE id = ?');
            $st->execute([$id]);
            $old = $st->fetchColumn();
            if ($old === false) {
                $error = 'Slider bulunamadı.';
            } else {
                $image = $newImage ?? $old;
                $db->prepare('UPDATE sliders SET image=?, title=?, subtitle=?, btn_text=?, btn_link=?, sort=?, active=? WHERE id=?')
                   ->execute([$image, $title, $subtitle, $btnText, $btnLink, $sort, $active, $id]);
                $flash = 'Slider güncellendi.';
            }
        }
    } elseif ($action === 'delete' && $id) {
        $db->prepare('DELETE FROM sliders WHERE id = ?')->execute([$id]);
        $flash = 'Slider silindi.';
    }
}

$sliders = $db->query('SELECT * FROM sliders ORDER BY sort, id')->fetchAll();
$editId = (int)($_GET['duzenle'] ?? 0);
$edit = null;
foreach ($sliders as $sl) { if ((int)$sl['id'] === $editId) { $edit = $sl; break; } }

$adminTitle = 'Ana Sayfa Görselleri (Slider)';
$adminActive = 'slider';
require __DIR__ . '/includes/admin-header.php';
?>

<?php if ($flash): ?><p class="alert alert-success"><?= e($flash) ?></p><?php endif; ?>
<?php if ($error): ?><p class="alert alert-error"><?= e($error) ?></p><?php endif; ?>

<div class="panel">
  <div class="panel-head"><h2><?= $edit ? 'Slider Düzenle' : 'Yeni Slider Ekle' ?></h2></div>
  <p class="hint">Ana sayfanın en üstündeki tam ekran görseller buradan yönetilir. Önerilen görsel boyutu: 1920×1080.</p>
  <form method="post" enctype="multipart/form-data" class="admin-form">
    <?= csrf_field() ?>
    <input type="hidden" name="action" value="<?= $edit ? 'edit' : 'add' ?>">
    <input type="hidden" name="id" value="<?= $edit ? (int)$edit['id'] : 0 ?>">
    <div class="form-grid">
      <div class="af-field af-wide">
        <label>Görsel <?= $edit ? '(boş bırakılırsa mevcut korunur)' : '*' ?></label>
        <?php if ($edit): ?><img src="../<?= e($edit['image']) ?>" alt="" class="form-preview form-preview-wide"><?php endif; ?>
        <input type="file" name="image" accept="image/jpeg,image/png,image/webp" <?= $edit ? '' : 'required' ?>>
      </div>
      <div class="af-field af-wide"><label>Başlık</label><input type="text" name="title" value="<?= e($edit['title'] ?? '') ?>" placeholder="Örn: Drive Smarter, Go Further"></div>
      <div class="af-field af-wide"><label>Alt Başlık</label><input type="text" name="subtitle" value="<?= e($edit['subtitle'] ?? '') ?>" placeholder="Kısa açıklama cümlesi"></div>
      <div class="af-field"><label>Buton Yazısı</label><input type="text" name="btn_text" value="<?= e($edit['btn_text'] ?? '') ?>" placeholder="Örn: Araçları İncele"></div>
      <div class="af-field"><label>Buton Linki</label><input type="text" name="btn_link" value="<?= e($edit['btn_link'] ?? '') ?>" placeholder="Örn: araclar.php"></div>
      <div class="af-field"><label>Sıra</label><input type="number" name="sort" value="<?= (int)($edit['sort'] ?? (count($sliders) + 1)) ?>"></div>
      <div class="af-field switch-row">
        <label class="check"><input type="checkbox" name="active" <?= $edit === null || !empty($edit['active']) ? 'checked' : '' ?>><span>Aktif</span></label>
      </div>
    </div>
    <div class="form-actions">
      <button type="submit" class="btn-admin"><?= $edit ? 'Güncelle' : 'Ekle' ?></button>
      <?php if ($edit): ?><a href="slider.php" class="btn-admin btn-secondary-admin">Vazgeç</a><?php endif; ?>
    </div>
  </form>
</div>

<div class="panel">
  <div class="panel-head"><h2>Mevcut Sliderlar (<?= count($sliders) ?>)</h2></div>
  <table class="admin-table">
    <thead><tr><th>Görsel</th><th>Başlık</th><th>Sıra</th><th>Durum</th><th>İşlem</th></tr></thead>
    <tbody>
      <?php foreach ($sliders as $sl): ?>
      <tr>
        <td><img src="../<?= e($sl['image']) ?>" alt="" class="thumb thumb-wide"></td>
        <td><strong><?= e($sl['title']) ?></strong><br><small><?= e(mb_substr($sl['subtitle'], 0, 60)) ?></small></td>
        <td><?= (int)$sl['sort'] ?></td>
        <td><span class="pill <?= $sl['active'] ? 'pill-on' : 'pill-off' ?>"><?= $sl['active'] ? 'Aktif' : 'Pasif' ?></span></td>
        <td class="actions">
          <a href="slider.php?duzenle=<?= (int)$sl['id'] ?>" class="btn-link">Düzenle</a>
          <form method="post" class="inline-form" onsubmit="return confirm('Bu slider silinsin mi?');">
            <?= csrf_field() ?>
            <input type="hidden" name="action" value="delete"><input type="hidden" name="id" value="<?= (int)$sl['id'] ?>">
            <button type="submit" class="btn-link btn-danger-link">Sil</button>
          </form>
        </td>
      </tr>
      <?php endforeach; ?>
    </tbody>
  </table>
</div>

<?php require __DIR__ . '/includes/admin-footer.php'; ?>
