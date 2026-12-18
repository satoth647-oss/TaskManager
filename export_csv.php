<?php
require __DIR__ . '/config/bootstrap.php';

$list  = listFilters();
$tasks = (new Task($pdo))->search($list['filters'], $list['sort'], $list['dir']);

function csvCell($value)
{
    $text = (string) $value;
    if ($text !== '' && strpos("=+-@\t\r", $text[0]) !== false) {
        return "'" . $text;
    }
    return $text;
}

header('Content-Type: text/csv; charset=UTF-8');
header('Content-Disposition: attachment; filename="tasks_' . date('Y-m-d') . '.csv"');

$out = fopen('php://output', 'w');
fwrite($out, "\xEF\xBB\xBF");
fputcsv($out, ['Title', 'Description', 'Categories', 'Priority', 'Difficulty', 'Status', 'Due date', 'Last change', 'User'], ',', '"', '\\');

foreach ($tasks as $task) {
    fputcsv($out, [
        csvCell($task['title_']),
        csvCell($task['description']),
        csvCell($task['categories']),
        csvCell($task['priority']),
        csvCell($task['difficulty']),
        csvCell($task['status']),
        csvCell($task['due_date']),
        csvCell($task['updated_at']),
        csvCell($task['username']),
    ], ',', '"', '\\');
}

fclose($out);
