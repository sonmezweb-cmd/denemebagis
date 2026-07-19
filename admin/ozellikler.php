<?php
require_once dirname(__DIR__) . '/config.php';
require_admin();

$flash = ''; $error = '';
if ($_SERVER['REQUEST_METHOD'] === 'POST' && csrf_check()) {
    $action = $_POST['action'] ?? '';
    if ($action === 'add') {
        $name = trim((string)($_POST['name'] ?? ''));
        if ($name === '') {
            $error = 'Özellik adı boş olamaz.';
        } else {
            try {
                $db->prepare('INSERT INTO features (name) VALUES (?)')->execute([$name]);
                $flash = '“' . $name . '” özelliği eklendi.';
            } catch (PDOException $e) {
                $error = 'Bu özellik zaten mevcut.';
            }
        }
    } elseif ($action === 'delete') {
        $id = (int)($_POST['id'] ?? 0);
        $db->prepare('DELETE FROM features WHERE id = ?')->execute([$id]);
        $flash = 'Özellik silindi.';
    }
}

$features = $db->query('SELECT f.*, (SELECT COUNT(*) FROM vehicle_features vf WHERE vf.feature_id = f.id) AS used FROM features f ORDER BY f.name')->fetchAll();

$adminTitle = 'Araç Özellikleri';
$adminActive = 'ozellikler';
require __DIR__ . '/includes/admin-header.php';
?>

<?php if ($flash): ?><p class="alert alert-success"><?= e($flash) ?></p><?php endif; ?>
<?php if ($error): ?><p class="alert alert-error"><?= e($error) ?></p><?php endif; ?>

<div class="panel">
  <div class="panel-head"><h2>Yeni Özellik Ekle</h2></div>
  <p class="hint">Buraya eklediğiniz özellikler, araç ekleme/düzenleme formunda checkbox olarak listelenir.</p>
  <form method="post" class="inline-add-form">
    <?= csrf_field() ?>
    <input type="hidden" name="action" value="add">
    <input type="text" name="name" placeholder="Örn: Panoramik Cam Tavan" required>
    <button type="submit" class="btn-admin">Ekle</button>
  </form>
</div>

<div class="panel">
  <div class="panel-head"><h2>Özellik Havuzu (<?= count($features) ?>)</h2></div>
  <table class="admin-table">
    <thead><tr><th>Özellik</th><th>Kullanan Araç</th><th>İşlem</th></tr></thead>
    <tbody>
      <?php foreach ($features as $f): ?>
      <tr>
        <td><?= e($f['name']) ?></td>
        <td><?= (int)$f['used'] ?> araç</td>
        <td>
          <form method="post" class="inline-form" onsubmit="return confirm('<?= e($f['name']) ?> özelliği silinsin mi? Bu özellik <?= (int)$f['used'] ?> araçtan da kaldırılır.');">
            <?= csrf_field() ?>
            <input type="hidden" name="action" value="delete"><input type="hidden" name="id" value="<?= (int)$f['id'] ?>">
            <button type="submit" class="btn-link btn-danger-link">Sil</button>
          </form>
        </td>
      </tr>
      <?php endforeach; ?>
    </tbody>
  </table>
</div>

<?php require __DIR__ . '/includes/admin-footer.php'; ?>
