# 🚀 Neon PostgreSQL Setup Guide for Laravel

This guide will help you connect your Laravel project to Neon PostgreSQL cloud database.

## 📋 Prerequisites

- PHP 8.1 or higher
- Composer installed
- A Neon account (free tier available)
- Laravel project set up

## 🔧 Step 1: Create Neon Account and Project

1. **Sign up for Neon**: Visit [neon.tech](https://neon.tech) and create a free account
2. **Create a new project**: 
   - Click "New Project"
   - Choose a project name (e.g., "sendmail-app")
   - Select a region closest to your users
   - Click "Create Project"

## 🔗 Step 2: Get Your Connection Details

1. **Access your project dashboard** in Neon Console
2. **Click the "Connect" button** on your project dashboard
3. **Copy the connection string** - it will look like this:
   ```
   postgresql://username:password@ep-cool-darkness-123456.us-east-2.aws.neon.tech/neondb?sslmode=require&channel_binding=require
   ```

## ⚙️ Step 3: Configure Laravel Environment

### Option A: Using Connection String (Recommended)

Update your `.env` file with the Neon connection string:

```env
# Neon PostgreSQL Configuration
DB_CONNECTION=pgsql
DATABASE_URL=postgresql://username:password@ep-cool-darkness-123456.us-east-2.aws.neon.tech/neondb?sslmode=require&channel_binding=require
```

### Option B: Using Individual Parameters

```env
# Neon PostgreSQL Configuration
DB_CONNECTION=pgsql
DB_HOST=ep-cool-darkness-123456.us-east-2.aws.neon.tech
DB_PORT=5432
DB_DATABASE=neondb
DB_USERNAME=neondb_owner
DB_PASSWORD=your_actual_password_here
```

## 🧪 Step 4: Test Your Connection

### Method 1: Using Laravel Artisan

```bash
php artisan migrate:status
```

### Method 2: Using the Test Script

1. **Update the test script** with your actual Neon credentials:
   ```bash
   # Edit test-neon-connection.php
   # Replace the connection details with your actual Neon credentials
   ```

2. **Run the test script**:
   ```bash
   php test-neon-connection.php
   ```

### Method 3: Using Laravel Tinker

```bash
php artisan tinker
```

Then in Tinker:
```php
DB::connection()->getPdo();
// Should return a PDO object if connection is successful
```

## 🚀 Step 5: Run Migrations

Once your connection is working, run your Laravel migrations:

```bash
php artisan migrate
```

## 🔧 Step 6: Optional - Seed Your Database

If you have seeders set up:

```bash
php artisan db:seed
```

## 🛠️ Advanced Configuration

### Connection Pooling

Neon provides connection pooling for better performance. Use the pooled connection string:

```env
# For high-traffic applications, use pooled connection
DATABASE_URL=postgresql://username:password@ep-cool-darkness-123456-pooler.us-east-2.aws.neon.tech/neondb?sslmode=require&channel_binding=require
```

### SSL Configuration

Neon requires SSL connections. The connection string already includes `sslmode=require`, but you can also configure it in your `config/database.php`:

```php
'pgsql' => [
    'driver' => 'pgsql',
    'url' => env('DATABASE_URL'),
    'host' => env('DB_HOST', '127.0.0.1'),
    'port' => env('DB_PORT', '5432'),
    'database' => env('DB_DATABASE', 'forge'),
    'username' => env('DB_USERNAME', 'forge'),
    'password' => env('DB_PASSWORD', ''),
    'charset' => 'utf8',
    'prefix' => '',
    'prefix_indexes' => true,
    'schema' => 'public',
    'sslmode' => env('DB_SSLMODE', 'require'),
],
```

## 🔍 Troubleshooting

### Common Issues and Solutions

1. **Connection Refused**
   - Check your Neon project is active
   - Verify your credentials are correct
   - Ensure your IP is not blocked

2. **SSL/TLS Errors**
   - Make sure `sslmode=require` is in your connection string
   - Check if your PHP has OpenSSL extension enabled

3. **Authentication Failed**
   - Double-check your username and password
   - Ensure you're using the correct database name

4. **Timeout Issues**
   - Check your network connection
   - Verify your Neon project has sufficient resources

### Debug Commands

```bash
# Check PHP extensions
php -m | grep pdo
php -m | grep pgsql

# Test connection with psql (if installed)
psql "postgresql://username:password@ep-cool-darkness-123456.us-east-2.aws.neon.tech/neondb?sslmode=require"

# Check Laravel database configuration
php artisan config:show database
```

## 📊 Monitoring and Performance

### Neon Console Features

1. **Dashboard**: Monitor your database performance
2. **Query Analytics**: View slow queries and optimization suggestions
3. **Connection Monitoring**: Track active connections
4. **Resource Usage**: Monitor CPU, memory, and storage

### Laravel-Specific Monitoring

```php
// Add to your routes/web.php for testing
Route::get('/db-test', function () {
    try {
        $pdo = DB::connection()->getPdo();
        $version = DB::select('SELECT version()')[0]->version;
        return response()->json([
            'status' => 'connected',
            'version' => $version,
            'connection' => 'Neon PostgreSQL'
        ]);
    } catch (Exception $e) {
        return response()->json([
            'status' => 'error',
            'message' => $e->getMessage()
        ]);
    }
});
```

## 🎯 Best Practices

1. **Use Environment Variables**: Never hardcode credentials
2. **Connection Pooling**: Use pooled connections for production
3. **SSL/TLS**: Always use encrypted connections
4. **Monitoring**: Set up proper monitoring and alerting
5. **Backups**: Neon handles backups automatically, but consider additional backup strategies
6. **Scaling**: Monitor your usage and scale as needed

## 🔗 Useful Links

- [Neon Documentation](https://neon.tech/docs)
- [Laravel Database Configuration](https://laravel.com/docs/database)
- [PostgreSQL Documentation](https://www.postgresql.org/docs/)
- [Neon Console](https://console.neon.tech)

## 🆘 Support

- **Neon Support**: [Neon Discord](https://discord.gg/neon)
- **Laravel Community**: [Laravel Discord](https://discord.gg/laravel)
- **Documentation**: Check the links above for detailed guides

---

**Happy coding with Neon PostgreSQL! 🚀**