<?php
require __DIR__ . '/config/bootstrap.php';

$taskModel = new Task($pdo);

$list    = listFilters();
$filters = $list['filters'];
$sort    = $list['sort'];
$dir     = $list['dir'];

$tasks      = $taskModel->search($filters, $sort, $dir);
$total      = $taskModel->countAll();
$statuses   = (new Status($pdo))->all();
$priorities = (new Priority($pdo))->all();
$categories = (new Category($pdo))->all();

$sortOptions = [
    'id'         => 'Order added',
    'title'      => 'Title',
    'priority'   => 'Priority',
    'difficulty' => 'Difficulty',
    'status'     => 'Status',
    'due'        => 'Due date',
    'updated'    => 'Last change',
];

$pageTitle = 'All tasks';
require __DIR__ . '/includes/header.php';
?>
        <h2>Tasks</h2>

        <form method="get" action="index.php" class="filters no-print">
            <div class="field">
                <label for="search">Search</label>
                <input type="text" id="search" name="search" value="<?= e($filters['search']) ?>" placeholder="Title or description">
            </div>
            <div class="field">
                <label for="status">Status</label>
                <select id="status" name="status">
                    <option value="">All</option>
                    <?php foreach ($statuses as $s): ?>
                        <option value="<?= e($s['id']) ?>" <?= (string) $filters['status'] === (string) $s['id'] ? 'selected' : '' ?>>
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
                        <option value="<?= e($p['id']) ?>" <?= (string) $filters['priority'] === (string) $p['id'] ? 'selected' : '' ?>>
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
                        <option value="<?= e($c['id']) ?>" <?= (string) $filters['category'] === (string) $c['id'] ? 'selected' : '' ?>>
                            <?= e($c['label']) ?>
                        </option>
                    <?php endforeach; ?>
                </select>
            </div>
            <div class="field">
                <label for="due">Due</label>
                <select id="due" name="due">
                    <option value="">Any time</option>
                    <option value="overdue" <?= $filters['due'] === 'overdue' ? 'selected' : '' ?>>Overdue</option>
                    <option value="week" <?= $filters['due'] === 'week' ? 'selected' : '' ?>>Next 7 days</option>
                </select>
            </div>
            <div class="field">
                <label for="sort">Sort by</label>
                <select id="sort" name="sort">
                    <?php foreach ($sortOptions as $key => $label): ?>
                        <option value="<?= e($key) ?>" <?= $sort === $key ? 'selected' : '' ?>><?= e($label) ?></option>
                    <?php endforeach; ?>
                </select>
            </div>
            <div class="field">
                <label for="dir">Direction</label>
                <select id="dir" name="dir">
                    <option value="asc" <?= $dir === 'ASC' ? 'selected' : '' ?>>Ascending</option>
                    <option value="desc" <?= $dir === 'DESC' ? 'selected' : '' ?>>Descending</option>
                </select>
            </div>
            <div class="field">
                <button type="submit">Apply</button>
                <a href="index.php?reset=1" class="reset">Reset</a>
            </div>
        </form>

        <p>Showing <?= count($tasks) ?> of <?= $total ?> tasks</p>

        <p class="toolbar no-print">
            <a href="export_csv.php">Export CSV</a>
            <button type="button" data-print>Print summary</button>
        </p>

        <div class="table-wrap">
            <table>
                <thead>
                    <tr>
                        <th scope="col">Title</th>
                        <th scope="col">Description</th>
                        <th scope="col">Categories</th>
                        <th scope="col">Priority</th>
                        <th scope="col">Difficulty</th>
                        <th scope="col">Status</th>
                        <th scope="col">Due date</th>
                        <th scope="col">Last change</th>
                        <th scope="col">User</th>
                        <th scope="col" class="no-print">Actions</th>
                    </tr>
                </thead>
                <tbody>
                    <?php if (count($tasks) === 0): ?>
                        <tr>
                            <td colspan="10">No tasks match your filters</td>
                        </tr>
                    <?php endif; ?>
                    <?php foreach ($tasks as $task): ?>
                        <tr>
                            <td><?= e($task['title_']) ?></td>
                            <td><?= e($task['description']) ?></td>
                            <td><?= e($task['categories']) ?></td>
                            <td><?= e($task['priority']) ?></td>
                            <td><?= e($task['difficulty']) ?></td>
                            <td>
                                <span class="print-only"><?= e($task['status']) ?></span>
                                <form method="post" action="update_status.php" class="status-form no-print">
                                    <?= csrfField() ?>
                                    <input type="hidden" name="id_task" value="<?= (int) $task['id_task'] ?>">
                                    <select name="id_status" aria-label="Status for <?= e($task['title_']) ?>">
                                        <?php foreach ($statuses as $s): ?>
                                            <option value="<?= e($s['id']) ?>" <?= $s['label'] === $task['status'] ? 'selected' : '' ?>>
                                                <?= e($s['label']) ?>
                                            </option>
                                        <?php endforeach; ?>
                                    </select>
                                    <noscript><button type="submit">Save</button></noscript>
                                </form>
                            </td>
                            <td class="<?= $task['overdue'] ? 'overdue' : '' ?>">
                                <?= e($task['due_date']) ?><?= $task['overdue'] ? ' (overdue)' : '' ?>
                            </td>
                            <td><?= e(substr((string) $task['updated_at'], 0, 16)) ?></td>
                            <td><?= e($task['username']) ?></td>
                            <td class="no-print">
                                <a href="edit_task.php?id=<?= (int) $task['id_task'] ?>">Edit</a>
                                <a href="delete_task.php?id=<?= (int) $task['id_task'] ?>">Delete</a>
                            </td>
                        </tr>
                    <?php endforeach; ?>
                </tbody>
            </table>
        </div>
<?php require __DIR__ . '/includes/footer.php'; ?>
