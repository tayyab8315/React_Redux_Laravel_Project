<?php
/**
 * Simple Neon PostgreSQL Connection Test
 * Using your actual credentials
 */

echo "🔄 Testing Neon PostgreSQL Connection...\n";
echo "========================================\n\n";

// Your actual Neon credentials
$host = 'ep-mute-dawn-a1nes4ie-pooler.ap-southeast-1.aws.neon.tech';
$port = '5432';
$database = 'SendMail';
$username = 'neondb_owner';
$password = 'npg_vsaVzKAiYo74';

echo "📋 Connection Details:\n";
echo "Host: $host\n";
echo "Port: $port\n";
echo "Database: $database\n";
echo "Username: $username\n";
echo "Password: " . str_repeat('*', strlen($password)) . "\n\n";

try {
    echo "🔄 Attempting connection...\n";
    
    // Create connection string
    $dsn = "pgsql:host=$host;port=$port;dbname=$database;sslmode=require";
    
    // Create PDO connection
    $pdo = new PDO($dsn, $username, $password, [
        PDO::ATTR_ERRMODE => PDO::ERRMODE_EXCEPTION,
        PDO::ATTR_DEFAULT_FETCH_MODE => PDO::FETCH_ASSOC,
        PDO::ATTR_TIMEOUT => 30, // 30 second timeout
    ]);
    
    echo "✅ Connection successful!\n\n";
    
    // Test basic query
    echo "🔍 Testing basic query...\n";
    $stmt = $pdo->query("SELECT version()");
    $version = $stmt->fetchColumn();
    echo "PostgreSQL Version: $version\n\n";
    
    // Test database info
    $stmt = $pdo->query("SELECT current_database()");
    $dbName = $stmt->fetchColumn();
    echo "Current Database: $dbName\n";
    
    $stmt = $pdo->query("SELECT current_user");
    $user = $stmt->fetchColumn();
    echo "Current User: $user\n\n";
    
    echo "🎉 Neon PostgreSQL connection is working perfectly!\n";
    echo "Your Laravel app can now connect to Neon PostgreSQL! 🚀\n";
    
} catch (PDOException $e) {
    echo "❌ Connection failed: " . $e->getMessage() . "\n\n";
    
    echo "🔍 Detailed Error Information:\n";
    echo "Error Code: " . $e->getCode() . "\n";
    echo "Error Message: " . $e->getMessage() . "\n\n";
    
    echo "💡 Troubleshooting Steps:\n";
    echo "1. Check if your Neon project is active in the console\n";
    echo "2. Verify your credentials are correct\n";
    echo "3. Check if your IP is blocked (try from Neon console)\n";
    echo "4. Ensure your Neon project has sufficient resources\n";
    echo "5. Try using a direct connection instead of pooled\n";
    echo "6. Check your network/firewall settings\n\n";
    
    echo "🔧 Alternative Connection String:\n";
    echo "Try this direct connection string (without pooler):\n";
    echo "postgresql://$username:$password@ep-mute-dawn-a1nes4ie.ap-southeast-1.aws.neon.tech/$database?sslmode=require\n\n";
    
    echo "🌐 Network Test:\n";
    echo "Try pinging the host: ping ep-mute-dawn-a1nes4ie-pooler.ap-southeast-1.aws.neon.tech\n";
    echo "Or test with telnet: telnet ep-mute-dawn-a1nes4ie-pooler.ap-southeast-1.aws.neon.tech 5432\n";
    
} catch (Exception $e) {
    echo "❌ Unexpected error: " . $e->getMessage() . "\n";
}