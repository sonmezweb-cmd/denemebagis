<?php
require_once dirname(__DIR__) . '/config.php';

if (is_admin()) {
    header('Location: dashboard.php');
    exit;
}

$error = '';
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    if (!csrf_check()) {
        $error = 'Oturum doğrulaması başarısız. Lütfen tekrar deneyin.';
    } else {
        usleep(400000); // basit brute-force yavaşlatma
        $st = $db->prepare('SELECT * FROM admins WHERE username = ?');
        $st->execute([trim((string)($_POST['username'] ?? ''))]);
        $admin = $st->fetch();
        if ($admin && password_verify((string)($_POST['password'] ?? ''), $admin['pass_hash'])) {
            session_regenerate_id(true);
            $_SESSION['admin_id'] = (int)$admin['id'];
            $_SESSION['admin_user'] = $admin['username'];
            header('Location: dashboard.php');
            exit;
        }
        $error = 'Kullanıcı adı veya şifre hatalı.';
    }
}
?>
<!DOCTYPE html>
<html lang="tr">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<title>Yönetim Paneli Girişi | WizeGo</title>
<meta name="robots" content="noindex, nofollow">
<link rel="icon" type="image/svg+xml" href="../assets/img/favicon.svg">
<link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700&family=Sora:wght@700;800&display=swap" rel="stylesheet">
<link rel="stylesheet" href="../assets/css/admin.css">
</head>
<body class="login-body">
<div class="login-box">
  <div class="login-logo">WIZE<span>GO</span> <small>YÖNETİM PANELİ</small></div>
  <?php if ($error): ?><p class="alert alert-error"><?= e($error) ?></p><?php endif; ?>
  <form method="post">
    <?= csrf_field() ?>
    <label for="u">Kullanıcı Adı</label>
    <input type="text" id="u" name="username" required autofocus autocomplete="username">
    <label for="p">Şifre</label>
    <input type="password" id="p" name="password" required autocomplete="current-password">
    <button type="submit" class="btn-admin btn-block">Giriş Yap</button>
  </form>
  <a class="login-back" href="../index.php">← Siteye dön</a>
</div>
</body>
</html>
