<?php
require_once __DIR__ . '/config.php';
$s = settings($db);

$sent = false; $error = '';
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    if (!csrf_check()) {
        $error = 'Oturum doğrulaması başarısız. Lütfen tekrar deneyin.';
    } else {
        $name  = trim((string)($_POST['name'] ?? ''));
        $phone = trim((string)($_POST['phone'] ?? ''));
        $email = trim((string)($_POST['email'] ?? ''));
        $msg   = trim((string)($_POST['message'] ?? ''));
        if ($name === '' || $phone === '' || $msg === '') {
            $error = 'Lütfen ad, telefon ve mesaj alanlarını doldurun.';
        } else {
            $db->prepare('INSERT INTO messages (name, phone, email, subject, message) VALUES (?,?,?,?,?)')
               ->execute([$name, $phone, $email, 'İletişim Formu', $msg]);
            $sent = true;
        }
    }
}

$pageTitle = 'İletişim';
$pageDesc  = 'WizeGo Rent A Car iletişim: 0530 472 43 69 — İçmeler Mah. Vema Yaşam Yeri C Blok No: 385, Tuzla / İstanbul.';
$activePage = 'iletisim';
require __DIR__ . '/includes/header.php';
?>

<section class="page-hero">
  <div class="container">
    <h1 data-reveal>İletişim</h1>
    <p data-reveal data-reveal-delay="100">Sorularınız için bize her kanaldan ulaşabilirsiniz.</p>
  </div>
</section>

<section class="section">
  <div class="container contact-grid">
    <div class="contact-cards" data-reveal>
      <div class="contact-card">
        <h3>Telefon & WhatsApp</h3>
        <p><a href="tel:<?= e($s['phone_link']) ?>"><?= e($s['phone']) ?></a></p>
        <a href="<?= e(wa_link($db, 'Merhaba, bilgi almak istiyorum.')) ?>" target="_blank" rel="noopener" class="btn btn-primary btn-sm">WhatsApp'tan Yaz</a>
      </div>
      <div class="contact-card">
        <h3>Adres</h3>
        <p><?= e($s['address']) ?></p>
        <p class="muted"><?= e($s['work_hours']) ?></p>
      </div>
      <div class="contact-card">
        <h3>E-posta & Sosyal</h3>
        <p><a href="mailto:<?= e($s['email']) ?>"><?= e($s['email']) ?></a></p>
        <p><a href="<?= e($s['instagram']) ?>" target="_blank" rel="noopener">Instagram'da takip edin</a></p>
      </div>
    </div>

    <div data-reveal data-reveal-delay="150">
      <?php if ($sent): ?>
        <p class="form-success">Mesajınız alındı. En kısa sürede size döneceğiz. Teşekkürler!</p>
      <?php else: ?>
        <?php if ($error): ?><p class="form-error"><?= e($error) ?></p><?php endif; ?>
        <form method="post" class="contact-form">
          <?= csrf_field() ?>
          <div class="form-row">
            <div class="qb-field"><label for="iName">Ad Soyad *</label><input type="text" id="iName" name="name" required></div>
            <div class="qb-field"><label for="iPhone">Telefon *</label><input type="tel" id="iPhone" name="phone" required></div>
          </div>
          <div class="qb-field"><label for="iEmail">E-posta</label><input type="email" id="iEmail" name="email"></div>
          <div class="qb-field"><label for="iMsg">Mesajınız *</label><textarea id="iMsg" name="message" rows="5" required></textarea></div>
          <button type="submit" class="btn btn-primary btn-lg">Mesaj Gönder</button>
        </form>
      <?php endif; ?>
    </div>
  </div>
</section>

<section class="map-section" data-reveal>
  <iframe src="<?= e($s['map_embed']) ?>" width="100%" height="420" style="border:0" loading="lazy" referrerpolicy="no-referrer-when-downgrade" title="Konum haritası"></iframe>
</section>

<?php require __DIR__ . '/includes/footer.php'; ?>
