<?php
session_start();
if (!isset($_SESSION['user'])) {
    header("Location: login.php");
    exit;
}
$config = require_once __DIR__ . '/../config/db_config.php';
require_once __DIR__ . '/../database/Database.php';
require_once __DIR__ . '/../modules/Note.php';

$user = $_SESSION['user'];

$db = new Database($config, 'db_notes');
$pdo = $db->connect();
$noteModel = new Note($pdo);

if (isset($_POST['add'])) {
    $noteModel->create($user['id'], $_POST['title'], $_POST['content']);
}

if (isset($_POST['update'])) {
    $noteModel->update($_POST['id'], $_POST['title'], $_POST['content']);
}

if (isset($_GET['delete'])) {
    $noteModel->delete($_GET['delete']);
    header("Location: note.php");
    exit;
}

$keyword = $_GET['search'] ?? '';
$notes = $noteModel->getAllByUser($user['id'], $keyword);
?>
<h2>Hello, <?= htmlspecialchars($user['fullname']) ?>!</h2>
<a href="logout.php">Logout</a>
<form action="" method="get">
    <input type="text" name="search" placeholder="Search by Title..." value="<?= htmlspecialchars($keyword) ?>">
    <button type="submit">Search</button>
</form>

<h3>Add Note</h3>
<form action="" method="post">
    <input type="text" name="title" placeholder="Title" required><br>
    <textarea name="content" placeholder="Content"></textarea><br>
    <button type="submit" name="add">Add</button>
</form>

<h3>Note List</h3>
<table border="1" cellpadding="5">
    <tr>
        <th>
            ID
        </th>
        <th>
            Title
        </th>
        <th>
            Content
        </th>
        <th>
            Action
        </th>
    </tr>
    <?php foreach ($notes as $n): ?>
        <tr>
            <td>
                <?= $n['id'] ?>
            </td>
            <td>
                <?= htmlspecialchars($n['title']) ?>
            </td>
            <td>
                <?= nl2br(htmlspecialchars($n['content'])) ?>
            </td>
            <td>
                <a href="?delete=<?= $n['id'] ?>" onclick="return confirm('Delete this note?')">Delete</a>
            </td>
        </tr>
    <?php endforeach; ?>
</table>