<?php
$config = require_once __DIR__ . '/../config/db_config.php';
require_once __DIR__ . '/../database/Database.php';
require_once __DIR__ . '/../modules/User.php';

$db = new Database($config, 'db_notes');
$pdo = $db->connect();
$userModel = new User($pdo);

if ($_SERVER['REQUEST_METHOD'] === "POST") {
    $fullname = $_POST['fullname'];
    $email = $_POST['email'];
    $birthdate = $_POST['birthdate'];
    $address = $_POST['address'];
    if ($userModel->create($fullname, $email, $birthdate, $address)) {
        echo "<p>Registraion successfully! <a href='login.php'>Login</a> </p>";
    } else {
        echo "<p>Registration error!</p>";
    }
}
?>

<h2>Regist an Account</h2>
<form method="post">
    Fullname: <input type="text" name="fullname" required><br>
    Email: <input type="email" name="email" require><br>
    Birthdate: <input type="date" name="birthdate"><br>
    Address: <input type="text" name="address"><br>
    <button type="submit">Regist</button>
</form>