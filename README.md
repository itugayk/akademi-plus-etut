# Akademi Plus Etüt Merkezi

LGS / YKS hazırlık, birebir ve grup dersleri sunan dinamik **etüt merkezi** web sitesi ve yönetim paneli.

> **Slogan:** Hedefine bir adım daha yakın 🎯

Laravel 12 · Filament 3 · Livewire 3 · Tailwind CSS 4 · Alpine.js ile geliştirilmiştir.

---

## ✨ Özellikler

### Public site
- **Ana Sayfa** — Hero, programlar, "neden biz", animasyonlu başarı sayaçları, eğitmenler, öğrenci/veli yorumları, deneme sınavı takvimi, blog önizleme, CTA
- **Programlar** — LGS / YKS / Birebir / Grup; kademe bazlı listeleme + detay (dersler, süre, gün-saat, kontenjan, fiyat)
- **Eğitmenler** — branş ve deneyim bilgileriyle kadro
- **Başarılarımız** — başarı rakamları + yorumlar
- **Blog** — sınav rehberi / motivasyon / veli köşesi (kategori, kapak görseli, JSON-LD)
- **Ön Kayıt / Başvuru** — Livewire destekli, anlık doğrulamalı başvuru formu
- **İletişim** — iletişim bilgileri, deneme sınavı takvimi, harita
- SEO: `EducationalOrganization`, `Course`, `BlogPosting` JSON-LD yapıları

### Yönetim Paneli (`/admin`)
- Program, Eğitmen, Deneme Sınavı CRUD
- Başvuru yönetimi (durum takibi + yeni başvuru rozet sayacı)
- Duyuru, Blog, Yorum, Başarı Rakamı CRUD
- Dashboard istatistik widget'ı (indigo + turuncu marka teması)

## 🎨 Marka
- Palet: indigo `#4f46e5` + turuncu `#fb923c`
- Tipografi: başlıklar **Sora**, gövde **Inter**

---

## 🚀 Yerel Kurulum

```bash
composer install
npm install
cp .env.example .env
php artisan key:generate
php artisan migrate --seed   # sqlite (varsayılan)
npm run build
php artisan serve
```

- Site: http://localhost:8000
- Panel: http://localhost:8000/admin
- Giriş: **admin@akademiplus.com** / **password**

---

## 🐳 Docker ile Çalıştırma

```bash
docker compose up -d --build
```

App `http://localhost:8080` üzerinde, MySQL ise `mysql` servisi olarak ayağa kalkar.
İlk açılışta migration + seed otomatik çalışır (`SEED_ON_DEPLOY=true`).

## ☁️ Coolify Deploy

1. Bu repoyu Coolify'da yeni bir kaynak olarak ekleyin (Dockerfile veya docker-compose).
2. Ortam değişkenleri:
   - `APP_KEY` (`php artisan key:generate --show` ile üretin)
   - `APP_URL=https://etut.demo.dijifa.com`, `APP_ENV=production`, `APP_DEBUG=false`
   - `DB_*` değerleri (MySQL servisi)
3. Domain olarak `etut.demo.dijifa.com` tanımlayın, port `80`.

---

## 🧪 Test

```bash
php artisan test
```

Admin giriş bilgileri (seed): **admin@akademiplus.com** / **password**
