<?php
error_reporting(E_ALL);
ini_set('display_errors', 1);

try {
    include 'components/connect.php';
    echo "Connection successful!<br>";
    
    $stmt = $conn->query("SHOW TABLES");
    $tables = $stmt->fetchAll(PDO::FETCH_COLUMN);
    
    if (empty($tables)) {
        echo "Database 'food_db' is empty. No tables found.";
    } else {
        echo "Tables found: " . implode(", ", $tables);
    }
} catch (PDOException $e) {
    echo "Connection failed: " . $e->getMessage();
}
?>
