# ✅ RENDER DEPLOYMENT CHECKLIST

## 🚀 PSXGems Gambling Website - Deploy Rehberi

---

## 📋 ÖN HAZIRLIK (5 dakika)

### ✅ 1. Secret Key Hazır
- **SECRET_KEY:** `6deaf7c96aba1e60cb78c7135357f7cc73823055e0b30f60d3794a9fadaec6ce`
- ✅ Otomatik oluşturuldu, güvenli!

### ✅ 2. Database Schema Hazır
- **Dosya:** `database_schema.sql`
- ✅ Tüm tablolar, indexler, trigger'lar hazır
- ✅ Örnek veriler dahil

### ✅ 3. Environment Variables Hazır
- **Dosya:** `RENDER_ENVIRONMENT_VARIABLES.json`
- ✅ Tüm değişkenler listelenmiş
- ✅ Açıklamaları dahil

---

## 🎯 DEPLOYMENT ADIMLARI

### Adım 1: GitHub'a Push (2 dakika)
```bash
git add .
git commit -m "Render deployment ready - Secret key generated"
git push origin main
```

### Adım 2: Render'da Web Service Oluştur (3 dakika)
1. **Render Dashboard:** https://dashboard.render.com
2. **New +** → **Web Service**
3. **GitHub repository** seç
4. **Ayarlar:**
   ```
   Name: psxgems-app
   Region: Frankfurt (Avrupa) veya Oregon (ABD)
   Branch: main
   Root Directory: PSXGems-Gambling-Website-main
   Runtime: Node
   Build Command: npm install
   Start Command: node socket.js
   ```

### Adım 3: Environment Variables Ekle (5 dakika)
Render Dashboard → **Environment** → **Add Variables**

**Zorunlu Değişkenler:**
```bash
NODE_ENV=production
PORT=10000
SECRET_KEY=6deaf7c96aba1e60cb78c7135357f7cc73823055e0b30f60d3794a9fadaec6ce
APP_URL=https://psxgems-app.onrender.com
WEBSOCKET_URL=https://psxgems-app.onrender.com
DB_HOST=localhost
DB_USER=psxgems_user
DB_PASSWORD=PSXGems2024!Strong
DB_NAME=psxgems_gambling
DISCORD_WEBHOOK_URL=https://discord.com/api/webhooks/1297874518874001488/GCy3TlYVj3OgOak0uR5-_GJK0OO-VZ9uiSmZel_g5di9XTd3YfICByoQDar7XoJ6IeQE
DISCORD_INVITE_URL=https://discord.gg/jXjNKqhJwK
ROBLOX_API_TIMEOUT=3
ROBLOX_API_CACHE_TIME=3600
```

### Adım 4: Deploy Et! (3-5 dakika)
- **Deploy** butonuna bas
- **Logs** sekmesini izle
- Başarılı olursa URL alacaksınız: `https://psxgems-app.onrender.com`

### Adım 5: URL'leri Güncelle (1 dakika)
Deploy sonrası aldığınız URL'i environment variables'da güncelleyin:
```bash
APP_URL=https://gerçek-url.onrender.com
WEBSOCKET_URL=https://gerçek-url.onrender.com
```

---

## 💾 VERİTABANI KURULUMU

### Seçenek 1: PlanetScale (Ücretsiz - Önerilen)
1. **PlanetScale:** https://planetscale.com → Sign Up
2. **New Database:** `psxgems`
3. **Connection String** al
4. **Environment Variables'da güncelle:**
   ```bash
   DB_HOST=aws.connect.psdb.cloud
   DB_USER=<planetscale-user>
   DB_PASSWORD=<planetscale-password>
   DB_NAME=psxgems
   ```
5. **SQL Import:** PlanetScale CLI ile `database_schema.sql` import et

### Seçenek 2: Render MySQL ($7/month)
1. **Render Dashboard** → **New +** → **MySQL**
2. **Name:** `psxgems-db`
3. **Deploy Et**
4. **Connection String** al
5. **Environment Variables'da güncelle**
6. **SQL Import:** Render Shell ile `database_schema.sql` import et

### Seçenek 3: Kendi MySQL
1. Kendi MySQL sunucunuzu kullanın
2. **Environment Variables'da güncelle:**
   ```bash
   DB_HOST=<your-server-ip>
   DB_USER=psxgems_user
   DB_PASSWORD=<your-password>
   DB_NAME=psxgems_gambling
   ```

---

## 🔍 TEST ETME

### 1. Site Testi
```bash
curl https://your-app.onrender.com
```

### 2. WebSocket Testi
```bash
curl https://your-app.onrender.com/ip
```

### 3. Logs Kontrolü
Render Dashboard → **Logs** sekmesi:
```
🚀 Server is running on port 10000
📡 App URL: https://your-app.onrender.com
🔐 Secret Key: 6deaf7c96aba1e60cb78c7135357f7cc73823055e0b30f60d3794a9fadaec6ce
```

### 4. Database Testi
- Site açılıyor mu?
- Kullanıcı kaydı çalışıyor mu?
- Oyun oluşturma çalışıyor mu?

---

## ⚠️ SORUN GİDERME

### "Application failed to respond"
**Çözüm:** 
- Logs'u kontrol et
- Environment variables doğru mu?
- Port ayarları kontrol et

### "Database connection failed"
**Çözüm:**
- DB_HOST, DB_USER, DB_PASSWORD doğru mu?
- Veritabanı import edildi mi?
- Network bağlantısı var mı?

### "WebSocket connection failed"
**Çözüm:**
- APP_URL doğru mu?
- CORS ayarları kontrol et
- Client tarafında WebSocket URL'i güncelle

### "Secret Key mismatch"
**Çözüm:**
- SECRET_KEY aynı mı? (socket.js ve socket_handler.php)
- Environment variable doğru set edilmiş mi?

---

## 📊 DEPLOYMENT DURUMU

| Adım | Durum | Süre |
|------|-------|------|
| ✅ Secret Key | Hazır | - |
| ✅ Database Schema | Hazır | - |
| ✅ Environment Variables | Hazır | - |
| 🟡 GitHub Push | Yapılacak | 2 dk |
| 🟡 Render Deploy | Yapılacak | 5 dk |
| 🟡 Database Setup | Yapılacak | 10 dk |
| 🟡 Test | Yapılacak | 5 dk |

**Toplam Tahmini Süre: 20-25 dakika** ⏱️

---

## 🎉 BAŞARILI DEPLOYMENT

Deploy başarılı olduğunda:

✅ **Site URL:** `https://your-app.onrender.com`  
✅ **SSL:** Otomatik aktif  
✅ **WebSocket:** Çalışıyor  
✅ **Database:** Bağlı  
✅ **Discord:** Webhook'lar aktif  
✅ **Cache:** Roblox API cache sistemi aktif  

---

## 📞 DESTEK

Sorun yaşarsanız:

1. **Render Logs** → Hata mesajlarını kontrol et
2. **Environment Variables** → Doğru ayarlanmış mı?
3. **Database Connection** → Bağlantı test et
4. **Network** → Firewall/proxy ayarları

---

## 🚀 HAZIR!

**Tüm dosyalar hazır, sadece deploy et!**

- ✅ Secret Key: Hazır
- ✅ Database Schema: Hazır  
- ✅ Environment Variables: Hazır
- ✅ Deployment Guide: Hazır

**20 dakika sonra siteniz yayında! 🎉**
