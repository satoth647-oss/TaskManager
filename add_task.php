<?php
require __DIR__ . '/config/bootstrap.php';

$taskModel    = new Task($pdo);
$priorities   = (new Priority($pdo))->all();
$difficulties = (new Difficulty($pdo))->all();
$categories   = (new Category($pdo))->all();
$statuses     = (new Status($pdo))->all();

$errors = [];
$old = [
    'title'         => '',
    'description'   => '',
    'id_priority'   => '',
    'id_difficulty' => '',
    'id_status'     => '1',
    'due_date'      => '',
    'categories'    => [],
];

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $old = taskFormData();

    if (!Session::checkToken($_POST['token'] ?? '')) {
        $errors[] = 'Your session expired, please send the form again';
    } else {
        $errors = $taskModel->validate($old);

        if (count($errors) === 0) {
            if ($taskModel->create($old, Session::userId())) {
                Session::flash('success', 'Task added');
                redirect('index.php');
            }
            $errors[] = 'Could not save the task, please try again';
        }
    }
}

$pageTitle   = 'Add task';
$formAction  = 'add_task.php';
$submitLabel = 'Save task';
$taskId      = null;
require __DIR__ . '/includes/header.php';
?>
        <h2>Add a task</h2>

        <?php if ($errors): ?>
            <ul class="errors" role="alert">
                <?php foreach ($errors as $error): ?>
                    <li><?= e($error) ?></li>
                <?php endforeach; ?>
            </ul>
        <?php endif; ?>

        <?php require __DIR__ . '/includes/task_form.php'; ?>
<?php require __DIR__ . '/includes/footer.php'; ?>
