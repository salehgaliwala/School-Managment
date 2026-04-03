<?php
try {
    $dsn = "mysql:host=127.0.0.1;port=3306";
    $username = "root";
    $password = "";
    $pdo = new PDO($dsn, $username, $password);
    echo "Connected successfully to MySQL.\n";
    $pdo->exec("CREATE DATABASE IF NOT EXISTS school_management_db");
    echo "Database 'school_management_db' ensured.\n";
} catch (PDOException $e) {
    echo "Connection failed: " . $e->getMessage() . "\n";
}
