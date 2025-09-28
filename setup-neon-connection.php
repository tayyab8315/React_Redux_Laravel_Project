<?php
/**
 * Neon PostgreSQL Setup Script for Laravel
 * 
 * This script helps you set up your Laravel project with Neon PostgreSQL
 */

echo "🚀 Neon PostgreSQL Setup for Laravel\n";
echo "====================================\n\n";

// Your actual Neon credentials
$neonConfig = [
    'host' => 'ep-mute-dawn-a1nes4ie-pooler.ap-southeast-1.aws.neon.tech',
    'port' => '5432',
    'database' => 'SendMail',
    'username' => 'neondb_owner',
    'password' => 'npg_vsaVzKAiYo74'
];

echo "📋 Your Neon PostgreSQL Configuration:\n";
echo "---------------------------------------\n";
echo "Host: " . $neonConfig['host'] . "\n";
echo "Port: " . $neonConfig['port'] . "\n";
echo "Database: " . $neonConfig['database'] . "\n";
echo "Username: " . $neonConfig['username'] . "\n";
echo "Password: " . str_repeat('*', strlen($neonConfig['password'])) . "\n\n";

// Test connection
echo "🔄 Testing connection to Neon PostgreSQL...\n";
try {
    $dsn = "pgsql:host={$neonConfig['host']};port={$neonConfig['port']};dbname={$neonConfig['database']};sslmode=require";
    $pdo = new PDO($dsn, $neonConfig['username'], $neonConfig['password'], [
        PDO::ATTR_ERRMODE => PDO::ERRMODE_EXCEPTION,
        PDO::ATTR_DEFAULT_FETCH_MODE => PDO::FETCH_ASSOC,
    ]);
    
    echo "✅ Connection successful!\n\n";
    
    // Get database info
    $stmt = $pdo->query("SELECT version()");
    $version = $stmt->fetchColumn();
    echo "📊 Database Information:\n";
    echo "PostgreSQL Version: " . $version . "\n";
    
    $stmt = $pdo->query("SELECT current_database()");
    $dbName = $stmt->fetchColumn();
    echo "Current Database: " . $dbName . "\n\n";
    
    echo "🎉 Your Neon PostgreSQL connection is working perfectly!\n\n";
    
    echo "📝 Next Steps:\n";
    echo "==============\n";
    echo "1. Copy the contents of 'env-demo.txt' to your '.env' file\n";
    echo "2. Or manually add these lines to your .env file:\n\n";
    
    echo "# Neon PostgreSQL Configuration\n";
    echo "DB_CONNECTION=pgsql\n";
    echo "DB_HOST=" . $neonConfig['host'] . "\n";
    echo "DB_PORT=" . $neonConfig['port'] . "\n";
    echo "DB_DATABASE=" . $neonConfig['database'] . "\n";
    echo "DB_USERNAME=" . $neonConfig['username'] . "\n";
    echo "DB_PASSWORD=" . $neonConfig['password'] . "\n";
    echo "DATABASE_URL=postgresql://" . $neonConfig['username'] . ":" . $neonConfig['password'] . "@" . $neonConfig['host'] . "/" . $neonConfig['database'] . "?sslmode=require&channel_binding=require\n\n";
    
    echo "3. Run these Laravel commands:\n";
    echo "   php artisan key:generate\n";
    echo "   php artisan migrate\n";
    echo "   php artisan serve\n\n";
    
    echo "🔧 Laravel Commands to Run:\n";
    echo "==========================\n";
    echo "php artisan key:generate\n";
    echo "php artisan migrate\n";
    echo "php artisan serve\n\n";
    
    echo "✅ Setup complete! Your Laravel app is ready to use Neon PostgreSQL! 🚀\n";
    
} catch (PDOException $e) {
    echo "❌ Connection failed: " . $e->getMessage() . "\n";
    echo "\n💡 Troubleshooting:\n";
    echo "1. Check your Neon project is active\n";
    echo "2. Verify your credentials are correct\n";
    echo "3. Ensure your IP is not blocked\n";
    echo "4. Check if your Neon project has sufficient resources\n";
}