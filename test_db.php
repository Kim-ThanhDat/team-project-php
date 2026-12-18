<?php
$config = require __DIR__ . '/config/config.local.php';
$db = $config['db'];

try {
    $dsn = "mysql:host={$db['host']};port={$db['port']};dbname={$db['database']};charset={$db['charset']}";
    $pdo = new PDO($dsn, $db['username'], $db['password']);
    $pdo->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);
    echo "KET NOI THANH CONG\n";

    $rows = $pdo->query("SHOW TABLES")->fetchAll(PDO::FETCH_COLUMN);
    echo "Cac bang: " . implode(', ', $rows) . "\n";
} catch (Exception $e) {
    echo "LOI: " . $e->getMessage() . "\n";
}
