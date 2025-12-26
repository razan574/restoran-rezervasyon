# Mavera Bistro – Online Rezervasyon (PHP + MSSQL)

Bu proje, örnek **hastane randevu** uygulamasının aynı mantığını **restoran rezervasyon** senaryosuna uyarlayan tek sayfalık (landing + form) bir demo uygulamadır.

## Kurulum

1) **SQL Server** üzerinde `veritabani_mssql.sql` dosyasını çalıştır:
- `restoran_rezervasyon` veritabanı
- `rezervasyonlar` tablosu

2) `config.php` dosyasını kendi bilgisayarındaki SQL Server bilgilerine göre düzenle.

3) Projeyi PHP çalıştıran bir ortama koy:
- XAMPP/WAMP/IIS + PHP
- veya VS Code + PHP Server eklentisi

4) Tarayıcıdan `index.php` aç.

## Özellikler
- Telefon + şube + tarih + saat için **tekrarlı rezervasyon engeli**
- Şube/tarih/saat bazlı **kapasite kontrolü** (demo: slot başına 20)
- Basit istemci doğrulamaları (telefon/kisi sayısı/tarih aralığı)

İstersen bir sonraki adım olarak şunları da ekleyebiliriz:
- Admin paneli (rezervasyon listeleme/silme)
- İptal/erteleme (rezervasyon kodu ile)
- E-posta/SMS bildirimi
