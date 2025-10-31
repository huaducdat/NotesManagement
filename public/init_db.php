<?php
$config = require_once __DIR__ . '/../config/db_config.php';
require_once __DIR__ . '/../database/Database.php';

if (isset($_POST['init'])) {
    $db = new Database($config, null);
    $pdo = $db->connect(false);
    $pdo->exec("DROP DATABASE IF EXISTS db_notes");
    $pdo->exec("CREATE DATABASE db_notes CHARACTER SET utf8mb4 COLLATE utf8mb4_general_ci");
    $pdo->exec("USE db_notes");

    $pdo->exec("CREATE TABLE user (
    id INT AUTO_INCREMENT PRIMARY KEY,
    fullname VARCHAR(100) NOT NULL,
    email VARCHAR(100) UNIQUE NOT NULL,
    birthdate DATE,
    address VARCHAR(255)
    )
    ");
    $pdo->exec(
        "CREATE TABLE note(
        id INT AUTO_INCREMENT PRIMARY KEY,
        user_id INT NOT NULL,
        title VARCHAR(200) NOT NULL,
        content TEXT,
        created_at DATETIME,
        updated_at DATETIME,
        FOREIGN KEY (user_id) REFERENCES user(id)
        )
        "
    );
    echo "<h3>✓ Database db_notes and 2 tables were established successfully!</h3>";
}
?>
<form method="post">
    <button type="submit" name="init">Establish Database</button>
</form>