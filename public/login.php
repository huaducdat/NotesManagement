<?php
session_start();
$config = require_once __DIR__ . '/../config/db_config.php';
require_once __DIR__ . '/../database/Database.php';
require_once __DIR__ . '/../modules/User.php';


$db = new Database($config, 'db_notes');
$pdo = $db->connect();
$userModel = new User($pdo);

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $email = $_POST['email'];
    $user = $userModel->getByEmail($email);

    if ($user) {
        $_SESSION['user'] = $user;
        header("Location: note.php");
        exit;
    } else {
        echo "<p>Email is not exists!</p>";
    }
}
?>
<h2>Login</h2>
<form action="" method="post">
    Email: <input type="email" name="email" required><br>
    <button type="submit">Login</button>
</form>
<p><a href="signup.php">Do not have an account? Subcribe once.</a></p>
