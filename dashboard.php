<?php
require __DIR__ . '/config/bootstrap.php';

$saved = Session::filters(['date_from', 'date_to', 'status', 'priority', 'category'], 'dashboard');

$dateFrom  = $saved['date_from'] ?? '';
$dateTo    = $saved['date_to'] ?? '';
$statusF   = $saved['status'] ?? '';
$priorityF = $saved['priority'] ?? '';
$categoryF = $saved['category'] ?? '';

$where = [];
$params = [];

if ($dateFrom !== '' && validDate($dateFrom)) {
    $where[] = 't.due_date >= :date_from';
    $params[':date_from'] = $dateFrom;
} else {
    $dateFrom = '';
}
if ($dateTo !== '' && validDate($dateTo)) {
    $where[] = 't.due_date <= :date_to';
    $params[':date_to'] = $dateTo;
} else {
    $dateTo = '';
}
if (ctype_digit($statusF)) {
    $where[] = 's.id_status = :status';
    $params[':status'] = $statusF;
}
if (ctype_digit($priorityF)) {
    $where[] = 'p.id_priority = :priority';
    $params[':priority'] = $priorityF;
}
if (ctype_digit($categoryF)) {
    $where[] = 'EXISTS (SELECT 1 FROM task_category x WHERE x.id_task = t.id_task AND x.id_category = :category)';
    $params[':category'] = $categoryF;
}

$base = 'FROM task t
         JOIN status s ON s.id_status = t.id_status
         LEFT JOIN priority p ON p.id_priority = t.id_priority';
$filter = $where ? ' WHERE ' . implode(' AND ', $where) : '';

function run($pdo, $sql, $params)
{
    $stmt = $pdo->prepare($sql);
    $stmt->execute($params);
    return $stmt->fetchAll();
}

$taskModel  = new Task($pdo);
$statuses   = (new Status($pdo))->all();
$priorities = (new Priority($pdo))->all();
$categories = (new Category($pdo))->all();

$statusRows   = run($pdo, "SELECT s.status AS name, COUNT(*) AS n $base $filter GROUP BY s.id_status", $params);
$statusCounts = array_column($statusRows, 'n', 'name');
$statusLabels = array_column($statuses, 'label');
$statusData   = [];
foreach ($statusLabels as $label) {
    $statusData[] = (int) ($statusCounts[$label] ?? 0);
}

$priorityRows   = run($pdo, "SELECT p.label AS name, COUNT(*) AS n $base $filter GROUP BY p.id_priority", $params);
$priorityCounts = array_column($priorityRows, 'n', 'name');
$priorityLabels = array_column($priorities, 'label');
$priorityData   = [];
foreach ($priorityLabels as $label) {
    $priorityData[] = (int) ($priorityCounts[$label] ?? 0);
}

$categoryRows = run(
    $pdo,
    "SELECT c.category AS name, COUNT(*) AS n $base
     JOIN task_category tc ON tc.id_task = t.id_task
     JOIN category c ON c.id_category = tc.id_category
     $filter GROUP BY c.id_category ORDER BY c.category",
    $params
);
$categoryLabels = array_column($categoryRows, 'name');
$categoryData   = array_map('intval', array_column($categoryRows, 'n'));

$monthRows = run(
    $pdo,
    "SELECT DATE_FORMAT(t.due_date, '%Y-%m') AS period,
            COUNT(*) AS total,
            SUM(s.status = 'Completed') AS done
     $base $filter" . ($where ? ' AND' : ' WHERE') . " t.due_date IS NOT NULL
     GROUP BY period ORDER BY period",
    $params
);
$monthLabels = array_column($monthRows, 'period');
$monthTotal  = array_map('intval', array_column($monthRows, 'total'));
$monthDone   = array_map('intval', array_column($monthRows, 'done'));

$total     = array_sum($statusData);
$completed = (int) ($statusCounts['Completed'] ?? 0);
$rate      = $total > 0 ? round($completed / $total * 100) : 0;

$overdue  = $taskModel->countOverdue();
$upcoming = $taskModel->countUpcoming();

$pageTitle = 'Dashboard';
require __DIR__ . '/includes/header.php';
?>
        <h2>Dashboard</h2>

        <form method="get" action="dashboard.php" class="filters no-print">
            <div class="field">
                <label for="date_from">Due from</label>
                <input type="date" id="date_from" name="date_from" value="<?= e($dateFrom) ?>">
            </div>
            <div class="field">
                <label for="date_to">Due to</label>
                <input type="date" id="date_to" name="date_to" value="<?= e($dateTo) ?>">
            </div>
            <div class="field">
                <label for="status">Status</label>
                <select id="status" name="status">
                    <option value="">All</option>
                    <?php foreach ($statuses as $s): ?>
                        <option value="<?= e($s['id']) ?>" <?= (string) $statusF === (string) $s['id'] ? 'selected' : '' ?>>
                            <?= e($s['label']) ?>
                        </option>
                    <?php endforeach; ?>
                </select>
            </div>
            <div class="field">
                <label for="priority">Priority</label>
                <select id="priority" name="priority">
                    <option value="">All</option>
                    <?php foreach ($priorities as $p): ?>
                        <option value="<?= e($p['id']) ?>" <?= (string) $priorityF === (string) $p['id'] ? 'selected' : '' ?>>
                            <?= e($p['label']) ?>
                        </option>
                    <?php endforeach; ?>
                </select>
            </div>
            <div class="field">
                <label for="category">Category</label>
                <select id="category" name="category">
                    <option value="">All</option>
                    <?php foreach ($categories as $c): ?>
                        <option value="<?= e($c['id']) ?>" <?= (string) $categoryF === (string) $c['id'] ? 'selected' : '' ?>>
                            <?= e($c['label']) ?>
                        </option>
                    <?php endforeach; ?>
                </select>
            </div>
            <div class="field">
                <button type="submit">Apply</button>
                <a href="dashboard.php?reset=1" class="reset">Reset</a>
            </div>
        </form>

        <p class="toolbar no-print">
            <button type="button" data-print>Print summary</button>
        </p>

        <div class="cards">
            <div class="card">
                <span class="number"><?= $total ?></span>
                <span>Total tasks</span>
            </div>
            <?php foreach ($statusLabels as $i => $label): ?>
                <div class="card">
                    <span class="number"><?= $statusData[$i] ?></span>
                    <span><?= e($label) ?></span>
                </div>
            <?php endforeach; ?>
            <div class="card">
                <span class="number"><?= $rate ?>%</span>
                <span>Completion rate</span>
            </div>
            <a class="card link" href="index.php?reset=1&amp;due=overdue">
                <span class="number"><?= $overdue ?></span>
                <span>Overdue</span>
            </a>
            <a class="card link" href="index.php?reset=1&amp;due=week">
                <span class="number"><?= $upcoming ?></span>
                <span>Due in 7 days</span>
            </a>
        </div>

        <?php if ($total === 0): ?>
            <p>No tasks match these filters</p>
        <?php else: ?>
            <div class="charts">
                <div class="chart-box">
                    <h3>Tasks by status</h3>
                    <canvas id="statusChart" role="img" aria-label="Tasks by status"></canvas>
                </div>
                <div class="chart-box">
                    <h3>Tasks by priority</h3>
                    <canvas id="priorityChart" role="img" aria-label="Tasks by priority"></canvas>
                </div>
                <div class="chart-box">
                    <h3>Tasks by category</h3>
                    <canvas id="categoryChart" role="img" aria-label="Tasks by category"></canvas>
                </div>
                <div class="chart-box">
                    <h3>Tasks per month (by due date)</h3>
                    <canvas id="monthChart" role="img" aria-label="Tasks and completed tasks per month"></canvas>
                </div>
            </div>
            <p class="note">The category chart can add up to more than the number of tasks because a task can belong to several categories. Overdue and due in 7 days only count tasks that are not completed or cancelled</p>

            <script>
                const dashboardData = {
                    statusLabels: <?= json_encode($statusLabels, JSON_HEX_TAG | JSON_HEX_AMP) ?>,
                    statusData: <?= json_encode($statusData) ?>,
                    priorityLabels: <?= json_encode($priorityLabels, JSON_HEX_TAG | JSON_HEX_AMP) ?>,
                    priorityData: <?= json_encode($priorityData) ?>,
                    categoryLabels: <?= json_encode($categoryLabels, JSON_HEX_TAG | JSON_HEX_AMP) ?>,
                    categoryData: <?= json_encode($categoryData) ?>,
                    monthLabels: <?= json_encode($monthLabels, JSON_HEX_TAG | JSON_HEX_AMP) ?>,
                    monthTotal: <?= json_encode($monthTotal) ?>,
                    monthDone: <?= json_encode($monthDone) ?>
                };
            </script>
            <?php $pageScripts = ['https://cdn.jsdelivr.net/npm/chart.js@4.4.1/dist/chart.umd.min.js', 'js/dashboard.js']; ?>
        <?php endif; ?>
<?php require __DIR__ . '/includes/footer.php'; ?>
