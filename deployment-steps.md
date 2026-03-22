# Online Deployment - Korak po Korak

## 🚀 Najlakše Rešenje: Render.com

### 1. Priprema GitHub repozitorijuma
```bash
# 1. Inicijalizuj git repo (ako već nemaš)
git init
git add .
git commit -m "Initial commit - RenoviranjeDoma.rs"

# 2. Kreiraj GitHub repo
# Idi na github.com → New repository
# Repo name: renoviranje-doma

# 3. Push na GitHub
git remote add origin https://github.com/tvo-username/renoviranje-doma.git
git branch -M main
git push -u origin main
```

### 2. Deployment na Render.com
```bash
# 1. Idi na render.com
# 2. Kreiraj nalog (ili login)

# 3. New → Web Service
# Name: renoviranje-doma
# Region: EU (najbliže)
# Branch: main

# 4. Runtime: PHP
# Build Command: npm install
# Start Command: php -S 0.0.0.0:$PORT -t .

# 5. Connect GitHub repo
# Izaberi renoviranje-doma repo

# 6. Environment Variables
DB_HOST=your-mysql-host
DB_NAME=renoviranje
DB_USER=your-db-user
DB_PASSWORD=your-db-password

SMTP_USERNAME=launchhweb@gmail.com
SMTP_PASSWORD=pfrikdgqwjeqvctv
```

### 3. Ažuriraj backend za bazu
```php
// U db.php zameni sa:
$host = $_ENV['DB_HOST'] ?? 'localhost';
$user = $_ENV['DB_USER'] ?? 'root';
$pass = $_ENV['DB_PASSWORD'] ?? '';
$dbname = $_ENV['DB_NAME'] ?? 'renoviranje';
```

### 4. Testiranje
- Posle deploy-a, dobićeš URL: https://renoviranje-doma.onrender.com
- Testiraj registraciju, login, kalkulator
- Proveri da li email radi (trebaće se podesiti za production)

## ⚡ Brza opcija: Railway.app

### Railway deployment:
1. railway.app → New Project
2. Import from GitHub
3. Izaberi renoviranje-doma repo
4. Railway će automatski detektovati PHP
5. Postavi environment variables

## 🔧 Production podešavanja

### Email za production:
- Koristi SendGrid ili Mailgun umesto Gmail SMTP
- Bolji deliverability za emailove

### Database:
- Railway nudi MySQL besplatno
- Render nudi PostgreSQL besplatno

## 📱 Testiranje funkcionalnosti

Nakon deployment-a testiraj:
1. ✅ Registracija novog korisnika
2. ✅ Email verifikacija
3. ✅ Login/Logout
4. ✅ Kalkulator (besplatan i PRO)
5. ✅ Responsive dizajn na mobilnom
6. ✅ Live counter korisnika

## 🌐 URL koji ćeš dobiti:
- Render: https://renoviranje-doma.onrender.com
- Railway: https://renoviranje-doma.up.railway.app
- Vercel: https://renoviranje-doma.vercel.app (sa Supabase)
