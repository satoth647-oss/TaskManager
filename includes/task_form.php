<form method="post" action="<?= e($formAction) ?>">
    <?= csrfField() ?>
    <?php if (!empty($taskId)): ?>
        <input type="hidden" name="id_task" value="<?= (int) $taskId ?>">
    <?php endif; ?>

    <label for="title">Title *</label>
    <input type="text" id="title" name="title" maxlength="100" value="<?= e($old['title']) ?>" required>

    <label for="description">Description</label>
    <textarea id="description" name="description" rows="3" maxlength="255"><?= e($old['description']) ?></textarea>

    <label for="id_priority">Priority *</label>
    <select id="id_priority" name="id_priority" required>
        <option value="">Choose</option>
        <?php foreach ($priorities as $p): ?>
            <option value="<?= e($p['id']) ?>" <?= (string) $old['id_priority'] === (string) $p['id'] ? 'selected' : '' ?>>
                <?= e($p['label']) ?>
            </option>
        <?php endforeach; ?>
    </select>

    <label for="id_difficulty">Difficulty *</label>
    <select id="id_difficulty" name="id_difficulty" required>
        <option value="">Choose</option>
        <?php foreach ($difficulties as $d): ?>
            <option value="<?= e($d['id']) ?>" <?= (string) $old['id_difficulty'] === (string) $d['id'] ? 'selected' : '' ?>>
                <?= e($d['label']) ?>
            </option>
        <?php endforeach; ?>
    </select>

    <label for="id_status">Status *</label>
    <select id="id_status" name="id_status" required>
        <?php foreach ($statuses as $s): ?>
            <option value="<?= e($s['id']) ?>" <?= (string) $old['id_status'] === (string) $s['id'] ? 'selected' : '' ?>>
                <?= e($s['label']) ?>
            </option>
        <?php endforeach; ?>
    </select>

    <label for="due_date">Due date</label>
    <input type="date" id="due_date" name="due_date" value="<?= e($old['due_date']) ?>">

    <fieldset>
        <legend>Categories * (pick one or more)</legend>
        <?php foreach ($categories as $c): ?>
            <label class="check">
                <input type="checkbox" name="categories[]" value="<?= e($c['id']) ?>"
                    <?= in_array((string) $c['id'], array_map('strval', $old['categories']), true) ? 'checked' : '' ?>>
                <?= e($c['label']) ?>
            </label>
        <?php endforeach; ?>
    </fieldset>

    <button type="submit"><?= e($submitLabel) ?></button>
    <a href="index.php" class="reset">Cancel</a>
</form>
