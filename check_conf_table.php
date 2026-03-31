<?php
try {
    $pdo = new PDO('mysql:host=127.0.0.1;dbname=xinyue_search;charset=utf8mb4', 'root', 'Xinyue@2026!db');
    $pdo->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);
    
    // Get table structure
    $stmt = $pdo->prepare("DESCRIBE qf_conf");
    $stmt->execute();
    $columns = $stmt->fetchAll(PDO::FETCH_ASSOC);
    echo "Table structure:\n";
    print_r($columns);
    
    // Get current cookie info
    $stmt = $pdo->prepare("SELECT * FROM qf_conf WHERE name LIKE '%cookie%' LIMIT 5");
    $stmt->execute();
    $rows = $stmt->fetchAll(PDO::FETCH_ASSOC);
    echo "\nCurrent cookie rows:\n";
    print_r($rows);
    
} catch (PDOException $e) {
    echo "Error: " . $e->getMessage() . "\n";
}
