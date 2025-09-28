<?php
/**
 * Laravel Neon PostgreSQL Connection Test
 * 
 * This script tests the Laravel database connection to Neon PostgreSQL
 * using the same configuration that Laravel would use.
 */

// Simulate Laravel environment loading
require_once 'vendor/autoload.php';

// Load environment variables (simulate .env loading)
$envFile = '.env';
if (file_exists($envFile)) {
    $lines = file($envFile, FILE_IGNORE_NEW_LINES | FILE_SKIP_EMPTY_LINES);
    foreach ($lines as $line) {
        if (strpos($line, '=') !== false && strpos($line, '#') !== 0) {
            list($key, $value) = explode('=', $line, 2);
            $_ENV[trim($key)] = trim($value);
        }
    }
}

// Set your actual Neon credentials
$_ENV['DB_CONNECTION'] = 'pgsql';
$_ENV['DB_HOST'] = 'ep-mute-dawn-a1nes4ie-pooler.ap-southeast-1.aws.neon.tech';
$_ENV['DB_PORT'] = '5432';
$_ENV['DB_DATABASE'] = 'SendMail';
$_ENV['DB_USERNAME'] = 'neondb_owner';
$_ENV['DB_PASSWORD'] = 'npg_vsaVzKAiYo74';

echo "🚀 Laravel Neon PostgreSQL Connection Test\n";
echo "==========================================\n\n";

try {
    // Test 1: Direct PDO Connection (Laravel style)
    echo "🔄 Testing direct PDO connection...\n";
    
    $dsn = "pgsql:host={$_ENV['DB_HOST']};port={$_ENV['DB_PORT']};dbname={$_ENV['DB_DATABASE']};sslmode=require";
    $pdo = new PDO($dsn, $_ENV['DB_USERNAME'], $_ENV['DB_PASSWORD'], [
        PDO::ATTR_ERRMODE => PDO::ERRMODE_EXCEPTION,
        PDO::ATTR_DEFAULT_FETCH_MODE => PDO::FETCH_ASSOC,
    ]);
    
    echo "✅ PDO connection successful!\n\n";
    
    // Test 2: Database Information
    echo "📊 Database Information:\n";
    echo "------------------------\n";
    
    $stmt = $pdo->query("SELECT version()");
    $version = $stmt->fetchColumn();
    echo "PostgreSQL Version: " . $version . "\n";
    
    $stmt = $pdo->query("SELECT current_database()");
    $dbName = $stmt->fetchColumn();
    echo "Current Database: " . $dbName . "\n";
    
    $stmt = $pdo->query("SELECT current_user");
    $user = $stmt->fetchColumn();
    echo "Current User: " . $user . "\n";
    
    $stmt = $pdo->query("SELECT inet_server_addr()");
    $serverIp = $stmt->fetchColumn();
    echo "Server IP: " . ($serverIp ?: 'Not available') . "\n";
    
    // Test 3: Check if Laravel tables exist
    echo "\n🔍 Checking Laravel tables...\n";
    echo "------------------------------\n";
    
    $stmt = $pdo->query("
        SELECT table_name 
        FROM information_schema.tables 
        WHERE table_schema = 'public' 
        AND table_name IN ('migrations', 'users', 'password_reset_tokens', 'failed_jobs', 'personal_access_tokens')
        ORDER BY table_name
    ");
    $tables = $stmt->fetchAll(PDO::FETCH_COLUMN);
    
    if (empty($tables)) {
        echo "ℹ️  No Laravel tables found. This is normal for a fresh database.\n";
        echo "   Run 'php artisan migrate' to create Laravel tables.\n";
    } else {
        echo "✅ Found Laravel tables:\n";
        foreach ($tables as $table) {
            echo "   - " . $table . "\n";
        }
    }
    
    // Test 4: Test Laravel-style operations
    echo "\n🚀 Testing Laravel-style operations...\n";
    echo "------------------------------------\n";
    
    // Create a test table (Laravel style)
    $pdo->exec("
        CREATE TABLE IF NOT EXISTS connection_test (
            id SERIAL PRIMARY KEY,
            test_name VARCHAR(100) NOT NULL,
            created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
        )
    ");
    echo "✅ Test table created successfully!\n";
    
    // Insert test data
    $stmt = $pdo->prepare("INSERT INTO connection_test (test_name) VALUES (?)");
    $stmt->execute(['Laravel Neon Connection Test']);
    echo "✅ Test data inserted successfully!\n";
    
    // Query test data
    $stmt = $pdo->query("SELECT * FROM connection_test ORDER BY created_at DESC LIMIT 1");
    $testRecord = $stmt->fetch();
    echo "✅ Test data retrieved: " . $testRecord['test_name'] . "\n";
    
    // Test 5: Performance test
    echo "\n⚡ Performance test...\n";
    echo "--------------------\n";
    
    $startTime = microtime(true);
    for ($i = 0; $i < 50; $i++) {
        $stmt = $pdo->query("SELECT 1");
        $stmt->fetch();
    }
    $endTime = microtime(true);
    $executionTime = ($endTime - $startTime) * 1000;
    
    echo "Executed 50 queries in: " . number_format($executionTime, 2) . "ms\n";
    echo "Average query time: " . number_format($executionTime / 50, 2) . "ms\n";
    
    // Test 6: Clean up
    echo "\n🧹 Cleaning up...\n";
    $pdo->exec("DROP TABLE IF EXISTS connection_test");
    echo "✅ Test table dropped successfully!\n";
    
    echo "\n🎉 Laravel Neon Connection Test Completed Successfully!\n";
    echo "====================================================\n";
    echo "✅ Your Laravel application can now connect to Neon PostgreSQL!\n";
    echo "✅ Database: " . $_ENV['DB_DATABASE'] . "\n";
    echo "✅ Host: " . $_ENV['DB_HOST'] . "\n";
    echo "✅ User: " . $_ENV['DB_USERNAME'] . "\n";
    echo "\n🚀 Next steps:\n";
    echo "1. Copy the contents of 'env-demo.txt' to your '.env' file\n";
    echo "2. Run 'php artisan migrate' to create Laravel tables\n";
    echo "3. Run 'php artisan serve' to start your Laravel application\n";
    
} catch (PDOException $e) {
    echo "❌ Connection failed: " . $e->getMessage() . "\n";
    echo "\n💡 Troubleshooting:\n";
    echo "1. Check your Neon project is active\n";
    echo "2. Verify your credentials are correct\n";
    echo "3. Ensure your IP is not blocked\n";
    echo "4. Check if your Neon project has sufficient resources\n";
} catch (Exception $e) {
    echo "❌ An error occurred: " . $e->getMessage() . "\n";
}