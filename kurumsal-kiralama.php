<?php
require_once __DIR__ . '/config.php';
$s = settings($db);

$sent = false; $error = '';
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    if (!csrf_check()) {
        $error = 'Oturum doğrulaması başarısız. Lütfen tekrar deneyin.';
    } else {
        $name    = trim((string)($_POST['name'] ?? ''));
        $phone   = trim((string)($_POST['phone'] ?? ''));
        $email   = trim((string)($_POST['email'] ?? ''));
        $company = trim((string)($_POST['company'] ?? ''));
        $msg     = trim((string)($_POST['message'] ?? ''));
        if ($name === '' || $phone === '' || $msg === '') {
            $error = 'Lütfen ad, telefon ve mesaj alanlarını doldurun.';
        } else {
            $db->prepare('INSERT INTO messages (name, phone, email, subject, message) VALUES (?,?,?,?,?)')
               ->execute([$name, $phone, $email, 'Kurumsal Teklif: ' . $company, $msg]);
            $sent = true;
        }
    }
}

$pageTitle = 'Kurumsal Kiralama';
$pageDesc  = 'Şirketlere özel filo kiralama: aylık/yıllık kiralama, bakım ve sigorta dahil, ikame araç garantili kurumsal çözümler.';
$activePage = 'kiralama';
require __DIR__ . '/includes/header.php';
?>

<section class="page-hero">
  <div class="container">
    <h1 data-reveal>Kurumsal Kiralama</h1>
    <p data-reveal data-reveal-delay="100">Filonuzu biz yönetelim, siz işinize odaklanın.</p>
  </div>
</section>

<section class="section">
  <div class="container about-grid">
    <div data-reveal>
      <span class="section-kicker">Nasıl Çalışırız?</span>
      <h2>Şirketiniz İçin Uçtan Uca Filo Yönetimi</h2>
      <p class="lead"><?= nl2br(e($s['corporate_text'])) ?></p>
    </div>
    <div class="about-side" data-reveal data-reveal-delay="150">
      <div class="about-card">
        <h3>Kurumsal Avantajlar</h3>
        <ul>
          <li>Tek sözleşme, çoklu araç yönetimi</li>
          <li>Periyodik bakım & lastik takibi</li>
          <li>Kasko + trafik sigortası dahil</li>
          <li>İkame araç garantisi</li>
          <li>Kurumsal faturalandırma</li>
          <li>Esnek süre: aylık / yıllık</li>
        </ul>
      </div>
    </div>
  </div>
</section>

<section class="section section-gray">
  <div class="container">
    <div class="section-head" data-reveal>
      <span class="section-kicker">Süreç</span>
      <h2>Kurumsal İş Birliği Adımları</h2>
    </div>
    <div class="steps-grid">
      <div class="step" data-reveal><span class="step-num">01</span><h3>İhtiyaç Analizi</h3><p>Araç sayısı, sınıf ve kullanım süresi ihtiyacınızı birlikte belirleriz.</p></div>
      <div class="step" data-reveal data-reveal-delay="100"><span class="step-num">02</span><h3>Özel Teklif</h3><p>24 saat içinde şirketinize özel filo teklifi hazırlarız.</p></div>
      <div class="step" data-reveal data-reveal-delay="200"><span class="step-num">03</span><h3>Sözleşme & Teslim</h3><p>Tek sözleşme imzalanır, araçlar adresinize teslim edilir.</p></div>
      <div class="step" data-reveal data-reveal-delay="300"><span class="step-num">04</span><h3>Sürekli Destek</h3><p>Bakım, sigorta ve ikame süreçlerini biz yönetiriz.</p></div>
    </div>
  </div>
</section>

<section class="section" id="teklif">
  <div class="container form-narrow">
    <div class="section-head" data-reveal>
      <span class="section-kicker">Teklif Alın</span>
      <h2>Şirketiniz İçin Teklif İsteyin</h2>
      <p>Formu doldurun, 24 saat içinde size dönelim.</p>
    </div>
    <?php if ($sent): ?>
      <p class="form-success" data-reveal>Talebiniz alındı. En kısa sürede sizinle iletişime geçeceğiz. Teşekkürler!</p>
    <?php else: ?>
      <?php if ($error): ?><p class="form-error"><?= e($error) ?></p><?php endif; ?>
      <form method="post" class="contact-form" data-reveal>
        <?= csrf_field() ?>
        <div class="form-row">
          <div class="qb-field"><label for="cName">Ad Soyad *</label><input type="text" id="cName" name="name" required></div>
          <div class="qb-field"><label for="cCompany">Firma Adı</label><input type="text" id="cCompany" name="company"></div>
        </div>
        <div class="form-row">
          <div class="qb-field"><label for="cPhone">Telefon *</label><input type="tel" id="cPhone" name="phone" required></div>
          <div class="qb-field"><label for="cEmail">E-posta</label><input type="email" id="cEmail" name="email"></div>
        </div>
        <div class="qb-field"><label for="cMsg">İhtiyacınız *</label><textarea id="cMsg" name="message" rows="5" placeholder="Örn: 5 adet orta sınıf araca 12 ay süreyle ihtiyacımız var." required></textarea></div>
        <button type="submit" class="btn btn-primary btn-lg">Teklif İste</button>
      </form>
    <?php endif; ?>
  </div>
</section>

<?php require __DIR__ . '/includes/footer.php'; ?>
