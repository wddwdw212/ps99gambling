# 🚀 RENDER DEPLOYMENT REHBERİ

## PSXGems Gambling Website - Render'a Deploy Etme

---

## 📋 ÖN HAZIRLIK

### 1. Gereksinimler
- ✅ Render.com hesabı (ücretsiz)
- ✅ GitHub/GitLab hesabı
- ✅ MySQL veritabanı (Render MySQL veya harici)

### 2. Projeyi GitHub'a Yükle
```bash
git init
git add .
git commit -m "Initial commit"
git remote add origin https://github.com/kullaniciadi/psxgems.git
git push -u origin main
```

---

## 🔧 RENDER'DA WEB SERVICE OLUŞTURMA

### Adım 1: New Web Service
1. Render Dashboard'a git: https://dashboard.render.com
2. **"New +"** → **"Web Service"** seç
3. GitHub repository'nizi bağlayın

### Adım 2: Temel Ayarlar
```yaml
Name: psxgems-app (veya istediğiniz isim)
Region: Frankfurt (Avrupa) veya Oregon (ABD)
Branch: main
Root Directory: PSXGems-Gambling-Website-main
Runtime: Node
Build Command: npm install
Start Command: node socket.js
```

### Adım 3: Pricing
- **Free** veya **Starter** ($7/month) planı seçin
- Free plan 15 dakika sonra uyur (tavsiye edilmez)
- Starter plan 7/24 aktif kalır (önerilir)

---

## 🔐 ENVIRONMENT VARIABLES AYARLAMA

Render Dashboard → **Environment** sekmesine git ve şu değişkenleri ekle:

### Zorunlu Değişkenler:

```bash
# Port (Render otomatik ayarlar, ama ekleyelim)
PORT=10000

# Domain'ler (Deploy edildikten sonra Render'ın verdiği URL'i gir)
APP_URL=https://psxgems-app.onrender.com
WEBSOCKET_URL=https://psxgems-app.onrender.com

# Secret Key (MUTLAKA DEĞİŞTİR!)
SECRET_KEY=<buraya-guclu-random-string-olustur>

# Veritabanı
DB_HOST=<mysql-host>
DB_USER=psxgems_user
DB_PASSWORD=<guclu-sifre>
DB_NAME=psxgems_gambling

# Discord
DISCORD_WEBHOOK_URL=https://discord.com/api/webhooks/1297874518874001488/GCy3TlYVj3OgOak0uR5-_GJK0OO-VZ9uiSmZel_g5di9XTd3YfICByoQDar7XoJ6IeQE
DISCORD_INVITE_URL=https://discord.gg/jXjNKqhJwK
```

### Secret Key Oluşturma:
```bash
# Terminal'de çalıştır:
node -e "console.log(require('crypto').randomBytes(32).toString('hex'))"
```

---

## 💾 VERİTABANI KURULUMU

### Seçenek 1: Render MySQL (Ücretli - $7/month)
1. Render Dashboard → **"New +"** → **"MySQL"**
2. İsim ver: `psxgems-db`
3. Deploy Et
4. Connection String'i kopyala
5. Environment Variables'a ekle

### Seçenek 2: PlanetScale (Ücretsiz)
1. https://planetscale.com → Sign Up
2. New Database oluştur: `psxgems`
3. Connection String al
4. Render Environment Variables'a ekle:
   ```
   DB_HOST=aws.connect.psdb.cloud
   DB_USER=<planetscale-user>
   DB_PASSWORD=<planetscale-password>
   DB_NAME=psxgems
   ```

### Seçenek 3: Harici MySQL (Kendi sunucunuz)
```
DB_HOST=<your-server-ip>
DB_USER=psxgems_user
DB_PASSWORD=<your-password>
DB_NAME=psxgems_gambling
```

---

## 📦 VERITABANI TABLOLARINI IMPORT ETME

### SQL Dosyanızı İmport Edin:

#### PlanetScale için:
```bash
# PlanetScale CLI
pscale connect psxgems main
mysql -h 127.0.0.1 -P 3306 -u root < database.sql
```

#### Render MySQL için:
```bash
# Render Shell'den
mysql -h <host> -u <user> -p<password> <database> < database.sql
```

#### phpMyAdmin üzerinden:
1. phpMyAdmin'e giriş yap
2. Import → SQL dosyasını seç
3. Go

---

## 🎯 DEPLOY SONRASI AYARLAR

### 1. Domain URL'ini Güncelle
Deploy edildikten sonra Render size bir URL verecek:
```
https://psxgems-app.onrender.com
```

Bu URL'i Environment Variables'da güncelle:
```bash
APP_URL=https://psxgems-app.onrender.com
WEBSOCKET_URL=https://psxgems-app.onrender.com
```

### 2. Custom Domain Ekleme (Opsiyonel)
1. Render Dashboard → Settings → Custom Domains
2. Domain ekle: `psxgems.com`
3. DNS kayıtlarını güncelle:
   ```
   CNAME www psxgems-app.onrender.com
   ```

### 3. SSL/HTTPS
- ✅ Render otomatik **SSL sertifikası** sağlar
- ✅ Let's Encrypt kullanır
- ✅ Manuel ayar gerekmez!

---

## 🔍 TEST ETME

### 1. Sağlık Kontrolü
```bash
curl https://psxgems-app.onrender.com
```

### 2. WebSocket Testi
```bash
curl https://psxgems-app.onrender.com/ip
```

### 3. Logs Kontrolü
Render Dashboard → **Logs** sekmesi
```
🚀 Server is running on port 10000
📡 App URL: https://psxgems-app.onrender.com
🔐 Secret Key: CHANGE_THIS...
```

---

## 🐛 SORUN GİDERME

### "Application failed to respond" Hatası
**Çözüm:** `socket.js` dosyasında port ve host doğru mu kontrol et:
```javascript
server.listen(PORT, '0.0.0.0', () => { ... });
```

### "Database connection failed"
**Çözüm:** Environment Variables'daki DB bilgilerini kontrol et:
```bash
# Render Shell'den test et:
echo $DB_HOST
echo $DB_USER
```

### "WebSocket connection failed"
**Çözüm:** 
1. CORS ayarları kontrol et (`socket.js`)
2. `APP_URL` doğru mu kontrol et
3. Client tarafında WebSocket URL'i güncelle

### "Secret Key mismatch"
**Çözüm:** 
- `socket.js` ve `socket_handler.php` aynı SECRET_KEY kullanmalı
- Environment Variable olarak set edilmeli

---

## 📊 PERFORMANS OPTİMİZASYONU

### 1. Render Instance Ayarları
- **Free Plan:** 15 dakika inactivity sonra uyur
- **Starter Plan:** 7/24 aktif, 0.5 GB RAM
- **Standard Plan:** 7/24 aktif, 2 GB RAM (önerilir)

### 2. Database Connection Pooling
Zaten `database.php` içinde singleton pattern var ✅

### 3. Caching
Roblox API cache sistemi zaten aktif ✅

---

## ✅ DEPLOYMENT CHECKLIST

Deploy etmeden önce kontrol et:

- [ ] GitHub'a push edildi
- [ ] `package.json` mevcut
- [ ] `socket.js` düzenlendi (HTTP, environment variables)
- [ ] Environment Variables Render'da ayarlandı
- [ ] SECRET_KEY değiştirildi
- [ ] Veritabanı oluşturuldu
- [ ] Tablolar import edildi
- [ ] Discord Webhook URL güncellendi
- [ ] Custom domain ayarlandı (opsiyonel)

---

## 🎉 DEPLOY TAMAMLANDI!

Siteniz artık yayında: **https://psxgems-app.onrender.com**

### Sonraki Adımlar:
1. ✅ SSL otomatik aktif
2. ✅ 7/24 çalışıyor
3. ✅ Cache sistemi aktif
4. ✅ Offline mode hazır
5. ✅ Discord webhook'ları çalışıyor

---

## 📞 DESTEK

Sorun yaşarsanız:
1. Render Logs'u kontrol edin
2. Environment Variables'ı doğrulayın
3. Database bağlantısını test edin
4. Discord webhook'larını test edin

---

**Render ile kolay deploy! 🚀**

