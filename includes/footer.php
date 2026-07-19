<?php $s = settings($db); ?>
</main>

<section class="cta-band" data-reveal>
  <div class="container cta-band-inner">
    <div>
      <h2>Aracınız birkaç dakika içinde hazır.</h2>
      <p>Hemen arayın ya da WhatsApp'tan yazın; size en uygun aracı birlikte seçelim.</p>
    </div>
    <div class="cta-band-actions">
      <a href="tel:<?= e($s['phone_link']) ?>" class="btn btn-light"><?= e($s['phone']) ?></a>
      <a href="<?= e(wa_link($db, 'Merhaba, araç kiralamak istiyorum.')) ?>" target="_blank" rel="noopener" class="btn btn-dark">WhatsApp'tan Yaz</a>
    </div>
  </div>
</section>

<footer class="site-footer">
  <div class="container footer-grid">
    <div class="footer-col">
      <a href="index.php" class="logo footer-logo">
        <span class="logo-mark">W<span class="logo-g">G</span></span>
        <span class="logo-text">WIZE<span class="logo-go">GO</span><small>RENT A CAR</small></span>
      </a>
      <p class="footer-slogan"><?= e($s['slogan']) ?></p>
      <p><?= e(mb_substr($s['about'], 0, 160)) ?>…</p>
    </div>
    <div class="footer-col">
      <h4>Hızlı Erişim</h4>
      <ul>
        <li><a href="araclar.php">Araçlarımız</a></li>
        <li><a href="kurumsal.php">Biz Kimiz?</a></li>
        <li><a href="kurumsal-kiralama.php">Kurumsal Kiralama</a></li>
        <li><a href="nasil-calisir.php">Nasıl Çalışır?</a></li>
        <li><a href="iletisim.php">İletişim</a></li>
      </ul>
    </div>
    <div class="footer-col">
      <h4>İletişim</h4>
      <ul class="footer-contact">
        <li><a href="tel:<?= e($s['phone_link']) ?>"><?= e($s['phone']) ?></a></li>
        <li><a href="mailto:<?= e($s['email']) ?>"><?= e($s['email']) ?></a></li>
        <li><?= e($s['address']) ?></li>
        <li><?= e($s['work_hours']) ?></li>
      </ul>
    </div>
    <div class="footer-col">
      <h4>Bizi Takip Edin</h4>
      <div class="footer-social">
        <a href="<?= e($s['instagram']) ?>" target="_blank" rel="noopener" aria-label="Instagram">Instagram</a>
        <a href="<?= e(wa_link($db)) ?>" target="_blank" rel="noopener" aria-label="WhatsApp">WhatsApp</a>
      </div>
    </div>
  </div>
  <div class="footer-bottom">
    <div class="container">
      <p>© <?= date('Y') ?> <?= e($s['site_name']) ?> — Tüm hakları saklıdır.</p>
    </div>
  </div>
</footer>

<button class="back-to-top" id="backToTop" aria-label="Yukarı çık">↑</button>
<script src="assets/js/main.js"></script>
</body>
</html>
