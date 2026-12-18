<?php
$nav = [
    'index.php'     => 'All tasks',
    'add_task.php'  => 'Add task',
    'dashboard.php' => 'Dashboard',
];
$current = basename($_SERVER['SCRIPT_NAME']);
$messages = Session::takeFlash();
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title><?= e($pageTitle) ?> | Task Manager</title>
    <link rel="stylesheet" href="css/style.css">
</head>
<body>
    <a class="skip" href="#content">Skip to content</a>
    <header class="no-print">
        <h1>Task Manager</h1>
        <nav aria-label="Main">
            <?php foreach ($nav as $file => $label): ?>
                <a href="<?= $file ?>"<?= $current === $file ? ' aria-current="page"' : '' ?>><?= e($label) ?></a>
            <?php endforeach; ?>
        </nav>
    </header>
    <main id="content">
        <?php foreach ($messages as $message): ?>
            <p class="<?= e($message['type']) ?>" role="status"><?= e($message['message']) ?></p>
        <?php endforeach; ?>
