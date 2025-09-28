<?php
/**
 * Test both pooled and direct Neon connections
 */

echo "🔄 Testing Neon PostgreSQL Connections...\n";
echo "=========================================\n\n";

// Your credentials
$username = 'neondb_owner';
$password = 'npg_vsaVzKAiYo74';
$database = 'SendMail';

// Connection configurations to test
$connections = [
    'Pooled Connection' => [
        'host' => 'ep-mute-dawn-a1nes4ie-pooler.ap-southeast-1.aws.neon.tech',
        'port' => '5432'
    ],
    'Direct Connection' => [
        'host' => 'ep-mute-dawn-a1nes4ie.ap-southeast-1.aws.neon.tech',
        'port' => '5432'
    ]
];

foreach ($connections as $connectionName => $config) {
    echo "🔄 Testing $connectionName...\n";
    echo "Host: {$config['host']}\n";
    echo "Port: {$config['port']}\n";
    
    try {
        $dsn = "pgsql:host={$config['host']};port={$config['port']};dbname=$database;sslmode=require";
        $pdo = new PDO($dsn, $username, $password, [
            PDO::ATTR_ERRMODE => PDO::ERRMODE_EXCEPTION,
            PDO::ATTR_DEFAULT_FETCH_MODE => PDO::FETCH_ASSOC,
            PDO::ATTR_TIMEOUT => 10, // 10 second timeout
        ]);
        
        echo "✅ $connectionName: SUCCESS!\n";
        
        // Test basic query
        $stmt = $pdo->query("SELECT current_database(), current_user, version()");
        $result = $stmt->fetch();
        echo "   Database: {$result['current_database']}\n";
        echo "   User: {$result['current_user']}\n";
        echo "   Version: " . substr($result['version'], 0, 50) . "...\n";
        
        echo "🎉 $connectionName is working perfectly!\n\n";
        
    } catch (PDOException $e) {
        echo "❌ $connectionName: FAILED\n";
        echo "   Error: " . $e->getMessage() . "\n\n";
    }
}

echo "📝 Summary:\n";
echo "===========\n";
echo "If both connections fail, the issue might be:\n";
echo "1. Network/firewall blocking the connection\n";
echo "2. Neon project is inactive or suspended\n";
echo "3. IP address is blocked\n";
echo "4. Credentials are incorrect\n\n";

echo "🔧 Next Steps:\n";
echo "1. Check your Neon console at https://console.neon.tech\n";
echo "2. Verify your project is active\n";
echo "3. Try connecting from the Neon console SQL editor\n";
echo "4. Check if your IP is blocked in Neon settings\n";