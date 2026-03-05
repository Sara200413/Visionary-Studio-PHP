<?php
$host = 'localhost';
$user = 'root';
$pass = ''; 

try {
    $pdo = new PDO("mysql:host=$host", $user, $pass);
    $pdo->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);

    $pdo->exec("CREATE DATABASE IF NOT EXISTS visionary_db CHARACTER SET utf8 COLLATE utf8_general_ci");
    echo "Base de données 'visionary_db' créée ou déjà existante.<br>";
    $pdo->exec("USE visionary_db");

    $sql_users = "CREATE TABLE IF NOT EXISTS users (
        id INT AUTO_INCREMENT PRIMARY KEY,
        username VARCHAR(50) NOT NULL,
        email VARCHAR(100) NOT NULL UNIQUE,
        password VARCHAR(255) NOT NULL,
        theme_preference VARCHAR(20) DEFAULT 'soft-pink',
        created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
    )";
    $pdo->exec($sql_users);
    echo "Table 'users' créée.<br>";

    $sql_boards = "CREATE TABLE IF NOT EXISTS boards (
        id INT AUTO_INCREMENT PRIMARY KEY,
        user_id INT NOT NULL,
        title VARCHAR(100) NOT NULL,
        description TEXT,
        category VARCHAR(50),
        image_url VARCHAR(255),
        FOREIGN KEY (user_id) REFERENCES users(id) ON DELETE CASCADE
    )";
    $pdo->exec($sql_boards);
    echo " Table 'boards' créée.<br>";


} catch (PDOException $e) {
    die(" Erreur : " . $e->getMessage());
}
?>