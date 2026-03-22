# Render.com Environment Variables Setup

## 🗄️ Database Variables (Obavezno)

### MySQL Hosting opcije:

**1. Railway.app (Preporučeno - Besplatan MySQL)**
```
DB_HOST=your-railway-mysql-host.railway.app
DB_NAME=renoviranje
DB_USER=your-db-user
DB_PASSWORD=your-db-password
```

**2. PlanetScale (Besplatan MySQL)**
```
DATABASE_URL=mysql://user:password@host:port/database
```

**3. Aiven (Plaćeni MySQL)**
```
DB_HOST=user.mysql.aivencloud.com
DB_PORT=25060
DB_NAME=renoviranje
DB_USER=your-db-user
DB_PASSWORD=your-db-password
```

**4. Supabase (Besplatan PostgreSQL)**
```
DATABASE_URL=postgresql://user:password@host:port/database
SUPABASE_URL=your-supabase-url
SUPABASE_ANON_KEY=your-anon-key
```

## 📧 Email Variables (Obavezno)

**Gmail SMTP (za development):**
```
SMTP_HOST=smtp.gmail.com
SMTP_PORT=587
SMTP_SECURE=tls
SMTP_USERNAME=launchhweb@gmail.com
SMTP_PASSWORD=pfrikdgqwjeqvctv
```

**SendGrid (za production):**
```
SMTP_HOST=smtp.sendgrid.net
SMTP_PORT=587
SMTP_SECURE=tls
SMTP_USERNAME=apikey
SMTP_PASSWORD=SG.your-sendgrid-api-key
```

**Mailgun (za production):**
```
SMTP_HOST=smtp.mailgun.org
SMTP_PORT=587
SMTP_SECURE=tls
SMTP_USERNAME=postmaster@your-domain.com
SMTP_PASSWORD=your-mailgun-key
```

## 🔧 Kako da ih dobiješ:

### Railway.app:
1. railway.app → New Project
2. Izaberi MySQL
3. Railway će dati connection string

### PlanetScale:
1. planetscale.com → New Database
2. Izaberi MySQL
3. Connection details u dashboard-u

### Aiven:
1. aiven.io → Create Service
2. Izaberi MySQL
3. Connection details u dashboard-u

### Supabase:
1. supabase.com → New Project
2. API keys u Settings → API

## 🎯 Preporuka za Render:

**Najlakše: Railway.app**
- Besplatan MySQL
- Automatski deployment
- Sve ključeve dobijaš u dashboard-u

**Samo idi na Railway.app → New Project → Import from GitHub!**

## 📋 Kompletan Environment za Render:

```bash
# Railway (preporučeno)
DB_HOST=your-railway-host.railway.app
DB_NAME=renoviranje
DB_USER=your-db-user
DB_PASSWORD=your-db-password
SMTP_HOST=smtp.gmail.com
SMTP_PORT=587
SMTP_SECURE=tls
SMTP_USERNAME=launchhweb@gmail.com
SMTP_PASSWORD=pfrikdgqwjeqvctv
```

## 🚀 Brzi deployment:

1. **Railway.app** (preporučeno)
   - New Project → Import GitHub
   - Izaberi `Stankovic77/renoviranjedoma`
   - Railway će automatski detektovati PHP i MySQL
   - Sve environment variables će biti postavljene automatski

2. **Render.com** (alternativa)
   - New Web Service → Connect GitHub
   - Runtime: Docker ili PHP
   - Manual postavi environment variables iznad
