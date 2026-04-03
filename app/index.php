<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Task Scheduler</title>
    <link rel="stylesheet" href="style.css">
</head>
<body>
<?php 
require 'db.php';

if (!isset($pdo) || !($pdo instanceof PDO)) {
    die('Database connection failed.');
}

$pdo -> exec("CREATE TABLE IF NOT EXISTS tasks(
        id INT AUTO_INCREMENT PRIMARY KEY,
        title VARCHAR(255)
)");

$tasks = $pdo->query("SELECT * FROM tasks")->fetchAll(PDO::FETCH_ASSOC);
?>

<h1>Task Scheduler</h1>

<form action="add_task.php" method='POST'>
    <input name="title" placeholder="New Task">
    <button>Ajouter</button>
</form>

<ul>
    <?php foreach ($tasks as $task) :?>
        <li>
            <?= $task['title']?>
            <a href="delete_task.php?id=<?=$task['id'] ?>">Supprimer</a>
        </li>
<?php endforeach; ?>
</ul>
</body>
</html>






