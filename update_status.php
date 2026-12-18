<?php
require __DIR__ . '/config/bootstrap.php';

if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    redirect('index.php');
}

if (!Session::checkToken($_POST['token'] ?? '')) {
    Session::flash('errors', 'Your session expired, please try again');
    redirect('index.php');
}

$taskId   = postText('id_task');
$statusId = postText('id_status');

if (ctype_digit($taskId) && ctype_digit($statusId) && (new Task($pdo))->updateStatus($taskId, $statusId)) {
    Session::flash('success', 'Status updated');
} else {
    Session::flash('errors', 'Something went wrong, please try again');
}

redirect('index.php');
