<?php
require __DIR__ . '/config/bootstrap.php';

$taskModel = new Task($pdo);

$taskId = $_GET['id'] ?? $_POST['id_task'] ?? '';
$task = is_string($taskId) && ctype_digit($taskId) ? $taskModel->find($taskId) : false;
if (!$task) {
    Session::flash('errors', 'That task does not exist');
    redirect('index.php');
}

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    if (!Session::checkToken($_POST['token'] ?? '')) {
        Session::flash('errors', 'Your session expired, please try again');
    } elseif ($taskModel->delete($taskId)) {
        Session::flash('success', 'Task deleted');
    } else {
        Session::flash('errors', 'Something went wrong, please try again');
    }
    redirect('index.php');
}

$pageTitle = 'Delete task';
require __DIR__ . '/includes/header.php';
?>
        <h2>Delete task</h2>
        <form method="post" action="delete_task.php">
            <?= csrfField() ?>
            <p>Are you sure you want to delete <strong><?= e($task['title_']) ?></strong>? This cannot be undone</p>
            <input type="hidden" name="id_task" value="<?= (int) $taskId ?>">
            <button type="submit">Yes, delete</button>
            <a href="index.php" class="reset">Cancel</a>
        </form>
<?php require __DIR__ . '/includes/footer.php'; ?>
