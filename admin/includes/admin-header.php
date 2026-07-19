<?php
/** Admin ortak üst şablon — require_admin() çağrılmış olmalı. */
$adminTitle = $adminTitle ?? 'Panel';
$adminActive = $adminActive ?? '';
$menu = [
    'dashboard'  => ['dashboard.php', '📊', 'Genel Bakış'],
    'araclar'    => ['araclar.php', '🚗', 'Araçlar'],
    'ozellikler' => ['ozellikler.php', '✅', 'Araç Özellikleri'],
    'slider'     => ['slider.php', '🖼️', 'Ana Sayfa Görselleri'],
    'icerik'     => ['icerik.php', '📝', 'İçerik & Ayarlar'],
    'mesajlar'   => ['mesajlar.php', '✉️', 'Mesajlar'],
];
$unread = (int)$db->query('SELECT COUNT(*) FROM messages WHERE is_read = 0')->fetchColumn();
?>
<!DOCTYPE html>
<html lang="tr">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<title><?= e($adminTitle) ?> | WizeGo Yönetim</title>
<meta name="robots" content="noindex, nofollow">
<link rel="icon" type="image/svg+xml" href="../assets/img/favicon.svg">
<link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700&family=Sora:wght@700;800&display=swap" rel="stylesheet">
<link rel="stylesheet" href="../assets/css/admin.css">
</head>
<body>
<div class="admin-layout">
  <aside class="admin-sidebar">
    <div class="admin-logo">WIZE<span>GO</span><small>YÖNETİM</small></div>
    <nav>
      <?php foreach ($menu as $key => [$href, $icon, $label]): ?>
        <a href="<?= e($href) ?>" class="<?= $adminActive === $key ? 'active' : '' ?>">
          <span><?= $icon ?></span> <?= e($label) ?>
          <?php if ($key === 'mesajlar' && $unread > 0): ?><em class="badge"><?= $unread ?></em><?php endif; ?>
        </a>
      <?php endforeach; ?>
    </nav>
    <div class="admin-sidebar-foot">
      <a href="../index.php" target="_blank">🌐 Siteyi Görüntüle</a>
      <a href="cikis.php">🚪 Çıkış Yap</a>
    </div>
  </aside>
  <main class="admin-main">
    <header class="admin-topbar">
      <h1><?= e($adminTitle) ?></h1>
      <span class="admin-user">👤 <?= e($_SESSION['admin_user'] ?? 'admin') ?></span>
    </header>
