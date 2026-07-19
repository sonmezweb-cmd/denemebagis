<?php
require_once dirname(__DIR__) . '/config.php';
require_admin();

$flash = '';
if ($_SERVER['REQUEST_METHOD'] === 'POST' && csrf_check()) {
    $id = (int)($_POST['id'] ?? 0);
    if (($_POST['action'] ?? '') === 'read' && $id) {
        $db->prepare('UPDATE messages SET is_read = 1 WHERE id = ?')->execute([$id]);
    } elseif (($_POST['action'] ?? '') === 'delete' && $id) {
        $db->prepare('DELETE FROM messages WHERE id = ?')->execute([$id]);
        $flash = 'Mesaj silindi.';
    }
}

$messages = $db->query('SELECT * FROM messages ORDER BY id DESC')->fetchAll();

$adminTitle = 'Mesajlar';
$adminActive = 'mesajlar';
require __DIR__ . '/includes/admin-header.php';
?>

<?php if ($flash): ?><p class="alert alert-success"><?= e($flash) ?></p><?php endif; ?>

<div class="panel">
  <div class="panel-head"><h2>Gelen Mesajlar (<?= count($messages) ?>)</h2></div>
  <?php if (!$messages): ?>
    <p class="empty">Henüz mesaj yok. İletişim ve kurumsal teklif formlarından gelen mesajlar burada listelenir.</p>
  <?php else: ?>
    <div class="message-list">
      <?php foreach ($messages as $m): ?>
      <article class="message-card <?= $m['is_read'] ? '' : 'is-unread' ?>" id="msg-<?= (int)$m['id'] ?>">
        <header>
          <div>
            <strong><?= e($m['name']) ?></strong>
            <?php if (!$m['is_read']): ?><span class="pill pill-star">Yeni</span><?php endif; ?>
            <small><?= e($m['subject']) ?> — <?= e($m['created_at']) ?></small>
          </div>
          <div class="message-actions">
            <?php if ($m['phone']): ?><a class="btn-link" href="tel:<?= e($m['phone']) ?>"><?= e($m['phone']) ?></a><?php endif; ?>
            <?php if ($m['email']): ?><a class="btn-link" href="mailto:<?= e($m['email']) ?>"><?= e($m['email']) ?></a><?php endif; ?>
          </div>
        </header>
        <p><?= nl2br(e($m['message'])) ?></p>
        <footer>
          <?php if (!$m['is_read']): ?>
          <form method="post" class="inline-form"><?= csrf_field() ?>
            <input type="hidden" name="action" value="read"><input type="hidden" name="id" value="<?= (int)$m['id'] ?>">
            <button type="submit" class="btn-link">Okundu işaretle</button>
          </form>
          <?php endif; ?>
          <form method="post" class="inline-form" onsubmit="return confirm('Mesaj silinsin mi?');"><?= csrf_field() ?>
            <input type="hidden" name="action" value="delete"><input type="hidden" name="id" value="<?= (int)$m['id'] ?>">
            <button type="submit" class="btn-link btn-danger-link">Sil</button>
          </form>
        </footer>
      </article>
      <?php endforeach; ?>
    </div>
  <?php endif; ?>
</div>

<?php require __DIR__ . '/includes/admin-footer.php'; ?>
