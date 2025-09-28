# 🔧 Neon PostgreSQL Connection Troubleshooting Guide

## 🚨 Current Issue: Connection Timeout

You're experiencing a connection timeout error when trying to connect to Neon PostgreSQL. Here are the steps to diagnose and fix this issue.

## 🔍 Diagnosis Steps

### 1. Check Neon Project Status
1. Go to [Neon Console](https://console.neon.tech)
2. Verify your project is **active** and not suspended
3. Check if you have sufficient credits/resources

### 2. Verify Your Connection Details
Your current credentials:
- **Host**: `ep-mute-dawn-a1nes4ie-pooler.ap-southeast-1.aws.neon.tech`
- **Database**: `SendMail`
- **Username**: `neondb_owner`
- **Password**: `npg_vsaVzKAiYo74`
- **Region**: `ap-southeast-1` (Asia Pacific - Singapore)

### 3. Test Different Connection Types

#### Option A: Direct Connection (Non-Pooled)
Try connecting without the `-pooler` in the hostname:
```
Host: ep-mute-dawn-a1nes4ie.ap-southeast-1.aws.neon.tech
Port: 5432
```

#### Option B: Pooled Connection
Your current setup uses pooled connection:
```
Host: ep-mute-dawn-a1nes4ie-pooler.ap-southeast-1.aws.neon.tech
Port: 5432
```

## 🛠️ Troubleshooting Commands

### 1. Test Network Connectivity
```bash
# Test if you can reach the host
ping ep-mute-dawn-a1nes4ie-pooler.ap-southeast-1.aws.neon.tech

# Test if port 5432 is accessible
telnet ep-mute-dawn-a1nes4ie-pooler.ap-southeast-1.aws.neon.tech 5432
```

### 2. Test with psql (if installed)
```bash
psql "postgresql://neondb_owner:npg_vsaVzKAiYo74@ep-mute-dawn-a1nes4ie-pooler.ap-southeast-1.aws.neon.tech/SendMail?sslmode=require"
```

### 3. Test with PHP Scripts
```bash
# Test simple connection
php simple-neon-test.php

# Test both connection types
php test-both-connections.php
```

## 🔧 Common Solutions

### Solution 1: Use Direct Connection
If pooled connection fails, try direct connection:

```env
# In your .env file
DB_HOST=ep-mute-dawn-a1nes4ie.ap-southeast-1.aws.neon.tech
DB_PORT=5432
DB_DATABASE=SendMail
DB_USERNAME=neondb_owner
DB_PASSWORD=npg_vsaVzKAiYo74
```

### Solution 2: Check IP Restrictions
1. Go to Neon Console → Settings → IP Restrictions
2. Make sure your IP is not blocked
3. If you're behind a corporate firewall, add your IP to allowed list

### Solution 3: Verify Project Status
1. Check if your Neon project is active
2. Verify you have sufficient credits
3. Check if the project is in the correct region

### Solution 4: Network/Firewall Issues
- Check if your firewall is blocking outbound connections on port 5432
- Try from a different network (mobile hotspot)
- Check if your ISP is blocking the connection

## 🧪 Test Scripts Available

### 1. Simple Connection Test
```bash
php simple-neon-test.php
```
Tests basic connection with your credentials.

### 2. Both Connection Types Test
```bash
php test-both-connections.php
```
Tests both pooled and direct connections.

### 3. Laravel-Specific Test
```bash
php test-laravel-neon.php
```
Tests connection in Laravel context.

## 📊 Expected Results

### ✅ Successful Connection
```
✅ Connection successful!
PostgreSQL Version: PostgreSQL 15.x...
Current Database: SendMail
Current User: neondb_owner
```

### ❌ Failed Connection
```
❌ Connection failed: SQLSTATE[08006] [7] could not connect to server
```

## 🚀 Next Steps After Successful Connection

1. **Update your .env file** with working credentials
2. **Generate Laravel key**: `php artisan key:generate`
3. **Run migrations**: `php artisan migrate`
4. **Start Laravel**: `php artisan serve`

## 🔗 Useful Links

- [Neon Console](https://console.neon.tech)
- [Neon Documentation](https://neon.tech/docs)
- [PostgreSQL Connection Troubleshooting](https://www.postgresql.org/docs/current/client-authentication.html)

## 📞 Support Options

1. **Neon Discord**: [Join Neon Discord](https://discord.gg/neon)
2. **Neon Support**: Check your Neon console for support options
3. **Community Forums**: Laravel and PostgreSQL communities

---

**Remember**: Connection timeouts are usually network-related. Try the direct connection first, then check your network settings.