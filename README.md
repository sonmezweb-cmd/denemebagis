# WizeGo Rent A Car — Kurumsal Web Sitesi

Lacivert + turuncu marka kimliğiyle, PHP 8 + PDO (SQLite) üzerinde çalışan,
admin panelli kurumsal rent a car sitesi. Ayrıntılı şartname için `PROMPT.md`
dosyasına bakın.

## Özellikler

**Ön yüz**
- Tam ekran hero slider (görseller admin panelinden yönetilir)
- WhatsApp'a yönlendiren hızlı rezervasyon şeridi
- Filtreli araç listesi + checkbox özellikli araç detay sayfaları
- Kurumsal (Biz Kimiz / Misyon / Vizyon), Kurumsal Kiralama (teklif formlu),
  Nasıl Çalışır (SSS'li) ve İletişim (form + harita) sayfaları
- Scroll-reveal animasyonları, sayaç animasyonu, sticky header
- Sağda sabit WhatsApp / Telefon / Instagram aksiyon çubuğu (tüm sayfalarda)

**Admin paneli (`/admin`)**
- Araç ekle/düzenle/sil — görsel yükleme, donanım özellikleri **checkbox** ile
- Özellik havuzu yönetimi (checkbox listesine yeni özellik ekleme)
- Ana sayfa slider görsellerini değiştirme/sıralama
- Vizyon, misyon, biz kimiz, kurumsal metinler, iletişim bilgileri ve
  istatistik sayaçlarını düzenleme
- İletişim + teklif formu mesajları gelen kutusu
- Şifre değiştirme

## Kurulum

1. Dosyaları PHP 8+ (pdo_sqlite etkin) çalışan bir hosta yükleyin.
2. `data/` ve `uploads/` klasörlerine yazma izni verin (chmod 775).
3. Siteyi ilk açışınızda veritabanı otomatik kurulur ve örnek verilerle dolar.

Yerelde denemek için: `php -S localhost:8000` çalıştırıp
`http://localhost:8000` adresini açın.

## Admin girişi

- Adres: `/admin`
- Kullanıcı adı: `admin`
- Şifre: `wizego2024`

> **Önemli:** İlk girişten sonra *İçerik & Ayarlar → Şifre Değiştir*
> bölümünden şifrenizi mutlaka değiştirin.

## İletişim bilgileri (varsayılan)

- Telefon / WhatsApp: 0530 472 43 69
- Adres: İçmeler Mah. Vema Yaşam Yeri C Blok No: 385, Tuzla / İstanbul

Tüm bu bilgiler admin panelindeki *İçerik & Ayarlar* sayfasından değiştirilebilir.

## Görseller hakkında

`assets/img/` altındaki araç ve hero görselleri SVG yer tutuculardır.
Gerçek araç fotoğraflarınızı admin panelinden (Araçlar ve Ana Sayfa
Görselleri sayfaları) yükleyerek değiştirebilirsiniz.
