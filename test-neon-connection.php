<?php
/**
 * Neon PostgreSQL Connection Test Script
 * 
 * This script demonstrates how to connect to Neon PostgreSQL database
 * and perform basic database operations.
 */

// Database configuration (Your actual Neon credentials)
$config = [
    'host' => 'ep-mute-dawn-a1nes4ie-pooler.ap-southeast-1.aws.neon.tech',
    'port' => '5432',
    'database' => 'SendMail',
    'username' => 'neondb_owner',
    'password' => 'npg_vsaVzKAiYo74',
    'sslmode' => 'require'
];

// Connection string
$dsn = "pgsql:host={$config['host']};port={$config['port']};dbname={$config['database']};sslmode={$config['sslmode']}";

try {
    echo "🔄 Attempting to connect to Neon PostgreSQL...\n";
    
    // Create PDO connection
    $pdo = new PDO($dsn, $config['username'], $config['password'], [
        PDO::ATTR_ERRMODE => PDO::ERRMODE_EXCEPTION,
        PDO::ATTR_DEFAULT_FETCH_MODE => PDO::FETCH_ASSOC,
    ]);
    
    echo "✅ Successfully connected to Neon PostgreSQL!\n\n";
    
    // Test 1: Check connection
    echo "📊 Connection Test Results:\n";
    echo "----------------------------------------\n";
    
    // Get database version
    $stmt = $pdo->query("SELECT version()");
    $version = $stmt->fetchColumn();
    echo "Database Version: " . $version . "\n";
    
    // Get current database name
    $stmt = $pdo->query("SELECT current_database()");
    $dbName = $stmt->fetchColumn();
    echo "Current Database: " . $dbName . "\n";
    
    // Get current user
    $stmt = $pdo->query("SELECT current_user");
    $user = $stmt->fetchColumn();
    echo "Current User: " . $user . "\n";
    
    // Test 2: Create a demo table
    echo "\n🔧 Creating demo table...\n";
    $pdo->exec("
        CREATE TABLE IF NOT EXISTS demo_users (
            id SERIAL PRIMARY KEY,
            name VARCHAR(100) NOT NULL,
            email VARCHAR(100) UNIQUE NOT NULL,
            created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
        )
    ");
    echo "✅ Demo table 'demo_users' created successfully!\n";
    
    // Test 3: Insert sample data
    echo "\n📝 Inserting sample data...\n";
    $sampleUsers = [
        ['John Doe', 'john@example.com'],
        ['Jane Smith', 'jane@example.com'],
        ['Bob Johnson', 'bob@example.com']
    ];
    
    $insertStmt = $pdo->prepare("INSERT INTO demo_users (name, email) VALUES (?, ?) ON CONFLICT (email) DO NOTHING");
    foreach ($sampleUsers as $user) {
        $insertStmt->execute($user);
    }
    echo "✅ Sample data inserted successfully!\n";
    
    // Test 4: Query data
    echo "\n🔍 Querying data...\n";
    $stmt = $pdo->query("SELECT * FROM demo_users ORDER BY created_at DESC");
    $users = $stmt->fetchAll();
    
    echo "Found " . count($users) . " users:\n";
    foreach ($users as $user) {
        echo "- ID: {$user['id']}, Name: {$user['name']}, Email: {$user['email']}, Created: {$user['created_at']}\n";
    }
    
    // Test 5: Test Laravel-style operations
    echo "\n🚀 Testing Laravel-style operations...\n";
    
    // Simulate Laravel Eloquent operations
    $stmt = $pdo->query("SELECT COUNT(*) as total FROM demo_users");
    $total = $stmt->fetchColumn();
    echo "Total users in database: " . $total . "\n";
    
    $stmt = $pdo->query("SELECT * FROM demo_users WHERE name LIKE '%John%'");
    $johnUsers = $stmt->fetchAll();
    echo "Users with 'John' in name: " . count($johnUsers) . "\n";
    
    // Test 6: Performance test
    echo "\n⚡ Performance test...\n";
    $startTime = microtime(true);
    
    for ($i = 0; $i < 100; $i++) {
        $stmt = $pdo->query("SELECT 1");
        $stmt->fetch();
    }
    
    $endTime = microtime(true);
    $executionTime = ($endTime - $startTime) * 1000; // Convert to milliseconds
    
    echo "Executed 100 simple queries in: " . number_format($executionTime, 2) . "ms\n";
    echo "Average query time: " . number_format($executionTime / 100, 2) . "ms\n";
    
    // Test 7: Clean up (optional)
    echo "\n🧹 Cleaning up demo data...\n";
    $pdo->exec("DROP TABLE IF EXISTS demo_users");
    echo "✅ Demo table dropped successfully!\n";
    
    echo "\n🎉 All tests completed successfully!\n";
    echo "Your Neon PostgreSQL connection is working perfectly! 🚀\n";
    
} catch (PDOException $e) {
    echo "❌ Connection failed: " . $e->getMessage() . "\n";
    echo "\n💡 Troubleshooting tips:\n";
    echo "1. Check your Neon credentials in the script\n";
    echo "2. Ensure your Neon project is active\n";
    echo "3. Verify your IP is not blocked (if using IP restrictions)\n";
    echo "4. Check if your Neon project has sufficient resources\n";
    echo "5. Try using the connection string from Neon Console\n";
} catch (Exception $e) {
    echo "❌ An error occurred: " . $e->getMessage() . "\n";
}