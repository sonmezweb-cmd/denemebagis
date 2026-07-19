# WizeGo Rent A Car — Profesyonel Web Sitesi Geliştirme Promptu

> Bu doküman, sitenin sıfırdan yazılması (veya yeniden ürettirilmesi) için hazırlanmış
> eksiksiz teknik ve tasarımsal şartnamedir. Bu repodaki kod, birebir bu prompt
> uygulanarak üretilmiştir.

---

## PROMPT

Aşağıdaki şartnameye göre, **PHP 8 + PDO (SQLite)** ile, framework kullanmadan,
paylaşımlı hosting'e FTP ile atılıp doğrudan çalışacak **kurumsal bir rent a car
web sitesi** geliştir.

### 1. Marka Kimliği

- **Marka:** WizeGo Rent A Car — Slogan: *"Drive Smarter, Go Further."*
- **Renk paleti (logodan):**
  - Lacivert (ana zemin): `#0B1220` / `#111C30` / `#1B2A4A`
  - Turuncu (vurgu/CTA): `#F28C1B` → `#E8760A` degrade
  - Beyaz / açık gri metin: `#F5F7FA` / `#9AA7BC`
- **Tipografi:** Google Fonts — başlıklar için geniş, güçlü bir sans (Sora/Manrope),
  gövde için Inter. Başlıklarda hafif letter-spacing, uppercase etiketler.
- **Genel his:** Premium, koyu zeminli, "cool ve zengin" duran; bol boşluklu,
  turuncu vurguların az ama etkili kullanıldığı otomotiv estetiği.

### 2. İletişim Bilgileri (sitede sabit)

- Telefon / WhatsApp: **0530 472 43 69** (`tel:+905304724369`, `https://wa.me/905304724369`)
- Adres: **İçmeler Mah. Vema Yaşam Yeri C Blok No: 385, Tuzla / İstanbul**
- Instagram: admin panelinden yönetilebilir link.

### 3. Ön Yüz (Public) Sayfaları

1. **Ana Sayfa (`index.php`)**
   - Tam ekran **hero slider** (görseller admin panelinden yönetilir): başlık,
     alt başlık, CTA butonları, otomatik geçiş + nokta navigasyonu, hafif
     Ken-Burns/parallax hissi.
   - Hero altında **hızlı rezervasyon şeridi** (alış yeri, tarih, araç tipi →
     WhatsApp'a hazır mesajla yönlendirir).
   - **Öne çıkan araçlar** grid'i (admin "öne çıkar" işaretiyle).
   - **Neden WizeGo** bölümü (4 ikon kart) + **sayaç animasyonlu istatistikler**
     (mutlu müşteri, araç, yıl, kurumsal partner).
   - **Kurumsal kiralama** tanıtım bandı + **Nasıl çalışır** 4 adım.
   - Alt CTA bandı ve zengin footer (iletişim, hızlı linkler, çalışma saatleri).
2. **Araçlarımız (`araclar.php`)** — kategori/vites/yakıt filtreli araç listesi;
   kartlarda fiyat, temel özellikler, "WhatsApp ile Kirala" butonu.
3. **Araç Detay (`arac-detay.php?id=`)** — büyük görsel, tüm teknik bilgiler,
   **checkbox ile eklenen donanım özellikleri** listesi, kiralama koşulları,
   WhatsApp/telefon CTA.
4. **Kurumsal (`kurumsal.php`)** — **Biz Kimiz**, **Misyonumuz**, **Vizyonumuz**
   (metinler admin panelinden düzenlenir), değerler bölümü.
5. **Kurumsal Kiralama (`kurumsal-kiralama.php`)** — şirketlere/filolara yönelik
   çalışma modeli, avantajlar, süreç adımları, teklif isteme formu.
6. **Nasıl Çalışır (`nasil-calisir.php`)** — 4 adımlı süreç, gerekli evraklar,
   kiralama şartları, SSS (akordeon).
7. **İletişim (`iletisim.php`)** — form (veritabanına kaydedilir), harita embed,
   adres/telefon kartları.

### 4. Etkileşim & "Cool" Detaylar (vanilla JS, kütüphanesiz)

- **Scroll-reveal animasyonları:** IntersectionObserver ile `[data-reveal]`
  öğeleri fade-up/fade-left/scale ile ve kademeli gecikmeyle görünür.
- Scroll'da küçülen/şeffaflaşan **sticky header**, mobilde tam ekran menü.
- **Sayaç animasyonu**, hero'da yumuşak parallax, kartlarda hover lift + turuncu
  glow, görsellerde zoom-on-hover.
- **Sağda sabit dikey aksiyon çubuğu:** WhatsApp, Telefon, Instagram butonları
  (yuvarlak, renkli, hover'da etiket açılan, hafif "pulse" animasyonlu) — tüm
  sayfalarda görünür.
- Sayfa başına dön butonu, yumuşak scroll.

### 5. Admin Paneli (`/admin`)

- **Giriş:** oturum (session) tabanlı, `password_hash` ile; brute-force için
  küçük gecikme. Varsayılan: `admin / wizego2024` (ilk girişte değiştirilmeli).
- **Dashboard:** araç/mesaj/slider sayıları, son mesajlar.
- **Araç Yönetimi:** ekleme/düzenleme/silme; ad, kategori, yakıt, vites, yıl,
  koltuk, bagaj, günlük fiyat, açıklama, görsel yükleme (jpg/png/webp,
  boyut + MIME doğrulama), "öne çıkan" ve "aktif" anahtarları ve **donanım
  özellikleri CHECKBOX listesi** (çoktan seçmeli).
- **Özellik Yönetimi:** checkbox havuzuna yeni özellik ekleme/silme
  (Klima, Bluetooth, Geri Görüş Kamerası, ...).
- **Slider / Ana Sayfa Görselleri:** görsel yükle, başlık/alt başlık/buton yazısı,
  sıralama, aktif/pasif — ana sayfa hero'su tamamen buradan değişir.
- **Kurumsal İçerik:** Biz Kimiz / Misyon / Vizyon / kurumsal kiralama metinleri,
  telefon, WhatsApp, Instagram, adres, çalışma saatleri, istatistik sayıları.
- **Mesajlar:** iletişim + teklif formlarından gelen kayıtlar, okundu işaretleme,
  silme.

### 6. Teknik Şartlar

- PHP 8+, PDO **SQLite** (tek dosya, `data/` altında; MySQL'e geçiş için sadece
  DSN değişir). İlk çalıştırmada şema otomatik kurulur ve örnek verilerle
  (6 araç, özellik havuzu, slider, ayarlar) tohumlanır.
- Güvenlik: prepared statements, `htmlspecialchars` çıktı kaçışı (`e()` helper),
  CSRF token'lı formlar, upload doğrulama, admin dizini oturum korumalı,
  `data/` ve `uploads/` için `.htaccess` koruması.
- SEO: sayfa başına title/description, semantic HTML5, Open Graph, `sitemap.xml`,
  `robots.txt`, temiz Türkçe içerik.
- Tamamen **responsive** (mobil öncelikli); görseller `loading="lazy"`.
- Harici JS kütüphanesi yok; tek `style.css` + tek `main.js`.

### 7. Teslim Yapısı

```
/config.php            → ayar + PDO + otomatik şema/seed
/includes/             → functions, header, footer
/index.php, araclar.php, arac-detay.php, kurumsal.php,
 kurumsal-kiralama.php, nasil-calisir.php, iletisim.php
/admin/                → login, dashboard, araclar, arac-form, ozellikler,
                         slider, icerik, mesajlar, cikis
/assets/css/style.css, /assets/js/main.js, /assets/img/
/uploads/              → admin yüklemeleri
/data/                 → SQLite veritabanı
```
