<?php
/**
 * WizeGo Rent A Car — çekirdek yapılandırma
 * PDO SQLite bağlantısı, ilk çalıştırmada şema kurulumu ve örnek veri.
 * MySQL'e geçmek için sadece $dsn satırını değiştirmeniz yeterlidir.
 */

declare(strict_types=1);

session_start();

define('BASE_PATH', __DIR__);
define('UPLOAD_DIR', BASE_PATH . '/uploads');
define('UPLOAD_URL', 'uploads');
define('DATA_DIR', BASE_PATH . '/data');

error_reporting(E_ALL);
ini_set('display_errors', '0');

if (!is_dir(DATA_DIR)) { mkdir(DATA_DIR, 0775, true); }
if (!is_dir(UPLOAD_DIR)) { mkdir(UPLOAD_DIR, 0775, true); }

$dbFile = DATA_DIR . '/wizego.sqlite';
$firstRun = !file_exists($dbFile);

try {
    $dsn = 'sqlite:' . $dbFile;
    $db = new PDO($dsn, null, null, [
        PDO::ATTR_ERRMODE => PDO::ERRMODE_EXCEPTION,
        PDO::ATTR_DEFAULT_FETCH_MODE => PDO::FETCH_ASSOC,
    ]);
    $db->exec('PRAGMA foreign_keys = ON');
} catch (PDOException $e) {
    http_response_code(500);
    exit('Veritabanı bağlantısı kurulamadı.');
}

/* ---------- Şema ---------- */
$db->exec("
CREATE TABLE IF NOT EXISTS settings (
    key   TEXT PRIMARY KEY,
    value TEXT NOT NULL DEFAULT ''
);
CREATE TABLE IF NOT EXISTS admins (
    id INTEGER PRIMARY KEY AUTOINCREMENT,
    username  TEXT UNIQUE NOT NULL,
    pass_hash TEXT NOT NULL
);
CREATE TABLE IF NOT EXISTS vehicles (
    id INTEGER PRIMARY KEY AUTOINCREMENT,
    name        TEXT NOT NULL,
    category    TEXT NOT NULL DEFAULT 'Ekonomik',
    fuel        TEXT NOT NULL DEFAULT 'Benzin',
    gearbox     TEXT NOT NULL DEFAULT 'Manuel',
    year        INTEGER NOT NULL DEFAULT 2023,
    seats       INTEGER NOT NULL DEFAULT 5,
    luggage     INTEGER NOT NULL DEFAULT 2,
    price_daily REAL NOT NULL DEFAULT 0,
    image       TEXT NOT NULL DEFAULT '',
    description TEXT NOT NULL DEFAULT '',
    featured    INTEGER NOT NULL DEFAULT 0,
    active      INTEGER NOT NULL DEFAULT 1,
    created_at  TEXT NOT NULL DEFAULT (datetime('now'))
);
CREATE TABLE IF NOT EXISTS features (
    id INTEGER PRIMARY KEY AUTOINCREMENT,
    name TEXT UNIQUE NOT NULL
);
CREATE TABLE IF NOT EXISTS vehicle_features (
    vehicle_id INTEGER NOT NULL REFERENCES vehicles(id) ON DELETE CASCADE,
    feature_id INTEGER NOT NULL REFERENCES features(id) ON DELETE CASCADE,
    PRIMARY KEY (vehicle_id, feature_id)
);
CREATE TABLE IF NOT EXISTS sliders (
    id INTEGER PRIMARY KEY AUTOINCREMENT,
    image    TEXT NOT NULL DEFAULT '',
    title    TEXT NOT NULL DEFAULT '',
    subtitle TEXT NOT NULL DEFAULT '',
    btn_text TEXT NOT NULL DEFAULT '',
    btn_link TEXT NOT NULL DEFAULT '',
    sort     INTEGER NOT NULL DEFAULT 0,
    active   INTEGER NOT NULL DEFAULT 1
);
CREATE TABLE IF NOT EXISTS messages (
    id INTEGER PRIMARY KEY AUTOINCREMENT,
    name    TEXT NOT NULL,
    phone   TEXT NOT NULL DEFAULT '',
    email   TEXT NOT NULL DEFAULT '',
    subject TEXT NOT NULL DEFAULT '',
    message TEXT NOT NULL,
    is_read INTEGER NOT NULL DEFAULT 0,
    created_at TEXT NOT NULL DEFAULT (datetime('now'))
);
");

/* ---------- İlk kurulum: örnek veri ---------- */
if ($firstRun) {
    $db->prepare('INSERT INTO admins (username, pass_hash) VALUES (?, ?)')
       ->execute(['admin', password_hash('wizego2024', PASSWORD_DEFAULT)]);

    $defaults = [
        'site_name'      => 'WizeGo Rent A Car',
        'slogan'         => 'Drive Smarter, Go Further.',
        'phone'          => '0530 472 43 69',
        'phone_link'     => '+905304724369',
        'whatsapp'       => '905304724369',
        'instagram'      => 'https://www.instagram.com/wizegorentacar',
        'email'          => 'info@wizego.com',
        'address'        => 'İçmeler Mah. Vema Yaşam Yeri C Blok No: 385, Tuzla / İstanbul',
        'work_hours'     => 'Her gün 09:00 – 21:00',
        'about'          => "WizeGo Rent A Car, İstanbul Tuzla merkezli, bireysel ve kurumsal araç kiralama alanında hizmet veren genç ve dinamik bir markadır. Bakımlı ve sigortalı filomuz, şeffaf fiyat politikamız ve 7/24 destek anlayışımızla; araç kiralamayı karmaşık bir süreç olmaktan çıkarıp dakikalar içinde tamamlanan, güven veren bir deneyime dönüştürüyoruz.\n\nMüşterilerimizin yolculuğunun her kilometresinde yanında olmayı işimizin merkezine koyuyoruz. İster günlük şehir içi bir kiralama, ister aylık kurumsal filo çözümü olsun; her teslimatta aynı özeni, aynı temizliği ve aynı güler yüzü bulursunuz.",
        'mission'        => "Bireysel ve kurumsal müşterilerimize; güvenli, bakımlı ve konforlu araçları, şeffaf fiyatlarla ve zahmetsiz bir kiralama deneyimiyle sunmak. Teslimattan iadeye kadar her adımda ulaşılabilir olmak ve her yolculuğu sorunsuz kılmak.",
        'vision'         => "İstanbul ve çevresinde araç kiralamada akla gelen ilk marka olmak; teknolojiyi ve müşteri odaklı hizmet anlayışını birleştirerek Türkiye genelinde güvenilir, yenilikçi ve sürdürülebilir bir kiralama ağı kurmak.",
        'corporate_text' => "Şirketlerin araç ihtiyacını tek elden yönetiyoruz. Aylık ve yıllık kiralamalarda özel filo fiyatlandırması, tek sözleşme ile çoklu araç yönetimi, periyodik bakım ve lastik takibi, ikame araç garantisi ve kurumsal faturalandırma sunuyoruz. Personel taşımacılığından yönetici araçlarına kadar filonuzu biz yönetelim, siz işinize odaklanın.",
        'stat_customers' => '1500',
        'stat_vehicles'  => '35',
        'stat_years'     => '10',
        'stat_partners'  => '40',
        'map_embed'      => 'https://www.google.com/maps?q=İçmeler+Mahallesi+Tuzla+İstanbul&output=embed',
    ];
    $ins = $db->prepare('INSERT INTO settings (key, value) VALUES (?, ?)');
    foreach ($defaults as $k => $v) { $ins->execute([$k, $v]); }

    $featureNames = ['Klima', 'Bluetooth', 'Geri Görüş Kamerası', 'Park Sensörü',
        'Hız Sabitleyici', 'Sunroof', 'Deri Döşeme', 'Navigasyon', 'ABS',
        'Şerit Takip Sistemi', 'Yokuş Kalkış Desteği', 'Apple CarPlay / Android Auto',
        'Isıtmalı Koltuk', 'Anahtarsız Çalıştırma', 'LED Far'];
    $insF = $db->prepare('INSERT INTO features (name) VALUES (?)');
    foreach ($featureNames as $f) { $insF->execute([$f]); }

    $vehicles = [
        ['Renault Clio',    'Ekonomik',    'Benzin', 'Manuel',   2023, 5, 2, 1450, 'assets/img/car-clio.svg',    'Şehir içi kullanım için ideal, düşük yakıt tüketimli ve çevik. Günlük işleriniz ve kısa yolculuklar için en ekonomik tercih.', 1, [1,2,9,4]],
        ['Fiat Egea',       'Ekonomik',    'Dizel',  'Manuel',   2023, 5, 3, 1550, 'assets/img/car-egea.svg',    'Geniş bagajı ve dizel ekonomisiyle uzun yolların vazgeçilmezi. Aile yolculukları için konforlu ve güvenli.', 1, [1,2,3,4,9]],
        ['Toyota Corolla',  'Orta Sınıf',  'Hibrit', 'Otomatik', 2024, 5, 3, 2250, 'assets/img/car-corolla.svg', 'Hibrit motoruyla hem çevreci hem ekonomik. Otomatik vites konforu ve Toyota güvenilirliği bir arada.', 1, [1,2,3,4,5,8,12,9]],
        ['Volkswagen Passat','Üst Sınıf',  'Dizel',  'Otomatik', 2023, 5, 4, 3250, 'assets/img/car-passat.svg',  'Prestijli iş toplantılarınız ve VIP transferleriniz için üst sınıf konfor. Geniş iç hacim ve güçlü sürüş.', 1, [1,2,3,4,5,7,8,10,13,9]],
        ['Renault Megane',  'Orta Sınıf',  'Benzin', 'Otomatik', 2024, 5, 3, 2050, 'assets/img/car-megane.svg',  'Modern tasarımı ve dolu donanımıyla konforlu bir sürüş deneyimi. Şehir içi ve şehirler arası dengeli seçim.', 0, [1,2,3,4,12,9]],
        ['Mercedes Vito',   'Minivan',     'Dizel',  'Otomatik', 2023, 8, 6, 4750, 'assets/img/car-vito.svg',    '8+1 koltuğuyla kalabalık aileler, ekipler ve VIP transferler için. Kurumsal personel taşımacılığında da tercih edilir.', 0, [1,2,3,4,5,7,8,9]],
    ];
    $insV = $db->prepare('INSERT INTO vehicles (name, category, fuel, gearbox, year, seats, luggage, price_daily, image, description, featured) VALUES (?,?,?,?,?,?,?,?,?,?,?)');
    $insVF = $db->prepare('INSERT INTO vehicle_features (vehicle_id, feature_id) VALUES (?, ?)');
    foreach ($vehicles as $v) {
        $feats = array_pop($v);
        $insV->execute($v);
        $vid = (int)$db->lastInsertId();
        foreach ($feats as $fid) { $insVF->execute([$vid, $fid]); }
    }

    $sliders = [
        ['assets/img/hero-1.svg', 'Drive Smarter, Go Further', 'Bakımlı ve sigortalı filomuzla İstanbul’un her noktasında yanınızdayız. Aracınız dakikalar içinde hazır.', 'Araçları İncele', 'araclar.php', 1],
        ['assets/img/hero-2.svg', 'Kurumsal Filo Çözümleri', 'Şirketinizin araç ihtiyacını tek sözleşmeyle yönetin. Bakım, sigorta ve ikame araç bizden.', 'Kurumsal Kiralama', 'kurumsal-kiralama.php', 2],
        ['assets/img/hero-3.svg', '7/24 WhatsApp Destek', 'Rezervasyondan iadeye kadar tek mesaj uzağınızdayız. Hemen yazın, aracınızı ayırtalım.', 'Hemen İletişime Geç', 'iletisim.php', 3],
    ];
    $insS = $db->prepare('INSERT INTO sliders (image, title, subtitle, btn_text, btn_link, sort) VALUES (?,?,?,?,?,?)');
    foreach ($sliders as $s) { $insS->execute($s); }
}

require_once BASE_PATH . '/includes/functions.php';
