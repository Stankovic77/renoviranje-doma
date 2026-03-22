# Railway Troubleshooting Guide

## 🔍 Gde naći Railway dashboard:

1. **Idi na railway.app**
2. **Login** sa GitHub nalogom
3. **Izaberi projekat**: "renoviranje-doma"

## 🚨 Mogući problemi:

### 1. Port nije podešen
- **Proveri**: Settings → General
- **Traži**: "Port" ili "Service Port"
- **Postavi**: `8080` ili `3000`

### 2. Build nije uspeo
- **Proveri**: Logs tab
- **Traži**: "build failed" ili "error"

### 3. Database konekcija
- **Proveri**: Environment Variables
- **Traži**: DB_HOST, DB_NAME, DB_USER, DB_PASSWORD

## 🔧 Rešenja:

### Port podešavanje:
```php
// U index.php dodaj:
$port = $_ENV['PORT'] ?? 8080;
$host = $_ENV['RAILWAY_PUBLIC_URL'] ?? 'http://localhost:' . $port;
```

### Default Railway portovi:
- **Web**: 8080
- **PHP**: 9000
- **MySQL**: 3306

## 🌐 URL format:

**Ispravan Railway URL:**
```
https://tvoj-projekat.railway.app
```

**Neispravni URL:**
```
https://tvoj-projekat.railway.app:port
```

## 📱 Testiranje:

```bash
# Test da li aplikacija radi
curl -I https://tvoj-projekat.railway.app

# Proveri port
netstat -tulpn | grep :8080
```

## 💡 Brzi fix:

Ako ne radi, probaj:
1. **Re-deploy** sa GitHub
2. **Proveri environment variables**
3. **Pogledaj Railway logove**

## 🚀 Hitna pomoć:

Railway ima 24/7 support:
- **Live chat**: railway.app/support
- **Documentation**: docs.railway.app
