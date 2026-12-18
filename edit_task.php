<?php
require __DIR__ . '/config/bootstrap.php';

$taskModel = new Task($pdo);

$taskId = $_GET['id'] ?? $_POST['id_task'] ?? '';
$task = is_string($taskId) && ctype_digit($taskId) ? $taskModel->find($taskId) : false;
if (!$task) {
    Session::flash('errors', 'That task does not exist');
    redirect('index.php');
}

$priorities   = (new Priority($pdo))->all();
$difficulties = (new Difficulty($pdo))->all();
$categories   = (new Category($pdo))->all();
$statuses     = (new Status($pdo))->all();

$errors = [];
$old = [
    'title'         => $task['title_'],
    'description'   => $task['description'] ?? '',
    'id_priority'   => $task['id_priority'],
    'id_difficulty' => $task['id_difficulty'],
    'id_status'     => $task['id_status'],
    'due_date'      => $task['due_date'] ?? '',
    'categories'    => $taskModel->categoryIds($taskId),
];

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $old = taskFormData();

    if (!Session::checkToken($_POST['token'] ?? '')) {
        $errors[] = 'Your session expired, please send the form again';
    } else {
        $errors = $taskModel->validate($old);

        if (count($errors) === 0) {
            if ($taskModel->update($taskId, $old)) {
                Session::flash('success', 'Task updated');
                redirect('index.php');
            }
            $errors[] = 'Could not save the changes, please try again';
        }
    }
}

$pageTitle   = 'Edit task';
$formAction  = 'edit_task.php';
$submitLabel = 'Save changes';
require __DIR__ . '/includes/header.php';
?>
        <h2>Edit task</h2>

        <?php if ($errors): ?>
            <ul class="errors" role="alert">
                <?php foreach ($errors as $error): ?>
                    <li><?= e($error) ?></li>
                <?php endforeach; ?>
            </ul>
        <?php endif; ?>

        <?php require __DIR__ . '/includes/task_form.php'; ?>
<?php require __DIR__ . '/includes/footer.php'; ?>
