<?php

class Task
{
    private $pdo;

    private $openOnly = "s.status NOT IN ('Completed', 'Cancelled')";

    private $sortColumns = [
        'id'         => 't.id_task',
        'title'      => 't.title_',
        'priority'   => 'p.priority',
        'difficulty' => 'd.id_difficulty',
        'status'     => 's.id_status',
        'due'        => 't.due_date',
        'updated'    => 't.updated_at',
    ];

    public function __construct(PDO $pdo)
    {
        $this->pdo = $pdo;
    }

    public function find($id)
    {
        $stmt = $this->pdo->prepare('SELECT * FROM task WHERE id_task = :id');
        $stmt->execute([':id' => $id]);
        return $stmt->fetch();
    }

    public function categoryIds($id)
    {
        $stmt = $this->pdo->prepare('SELECT id_category FROM task_category WHERE id_task = :id');
        $stmt->execute([':id' => $id]);
        return array_column($stmt->fetchAll(), 'id_category');
    }

    public function countAll()
    {
        return (int) $this->pdo->query('SELECT COUNT(*) FROM task')->fetchColumn();
    }

    public function countOverdue()
    {
        $sql = "SELECT COUNT(*)
                FROM task t
                JOIN status s ON s.id_status = t.id_status
                WHERE t.due_date < CURDATE() AND {$this->openOnly}";
        return (int) $this->pdo->query($sql)->fetchColumn();
    }

    public function countUpcoming()
    {
        $sql = "SELECT COUNT(*)
                FROM task t
                JOIN status s ON s.id_status = t.id_status
                WHERE t.due_date BETWEEN CURDATE() AND DATE_ADD(CURDATE(), INTERVAL 7 DAY)
                  AND {$this->openOnly}";
        return (int) $this->pdo->query($sql)->fetchColumn();
    }

    public function search($filters, $sort, $dir)
    {
        $where = [];
        $params = [];

        $search = $filters['search'] ?? '';
        if ($search !== '') {
            $like = '%' . addcslashes($search, '%_\\') . '%';
            $where[] = '(t.title_ LIKE :search1 OR t.description LIKE :search2)';
            $params[':search1'] = $like;
            $params[':search2'] = $like;
        }
        if (ctype_digit((string) ($filters['status'] ?? ''))) {
            $where[] = 's.id_status = :status';
            $params[':status'] = $filters['status'];
        }
        if (ctype_digit((string) ($filters['priority'] ?? ''))) {
            $where[] = 'p.id_priority = :priority';
            $params[':priority'] = $filters['priority'];
        }
        if (ctype_digit((string) ($filters['category'] ?? ''))) {
            $where[] = 'EXISTS (SELECT 1 FROM task_category x WHERE x.id_task = t.id_task AND x.id_category = :category)';
            $params[':category'] = $filters['category'];
        }

        $due = $filters['due'] ?? '';
        if ($due === 'overdue') {
            $where[] = 't.due_date < CURDATE()';
            $where[] = $this->openOnly;
        } elseif ($due === 'week') {
            $where[] = 't.due_date BETWEEN CURDATE() AND DATE_ADD(CURDATE(), INTERVAL 7 DAY)';
            $where[] = $this->openOnly;
        }

        if (!array_key_exists($sort, $this->sortColumns)) {
            $sort = 'id';
        }
        $dir = $dir === 'DESC' ? 'DESC' : 'ASC';

        $sql = "SELECT t.id_task, t.title_, t.description, t.due_date, t.updated_at,
                       s.status, p.label AS priority, d.difficulty, u.username,
                       (t.due_date < CURDATE() AND {$this->openOnly}) AS overdue,
                       (SELECT GROUP_CONCAT(c.category ORDER BY c.category SEPARATOR ', ')
                        FROM task_category tc
                        JOIN category c ON c.id_category = tc.id_category
                        WHERE tc.id_task = t.id_task) AS categories
                FROM task t
                JOIN status s ON s.id_status = t.id_status
                LEFT JOIN priority p ON p.id_priority = t.id_priority
                LEFT JOIN difficulty d ON d.id_difficulty = t.id_difficulty
                LEFT JOIN user u ON u.Id_User = t.Id_User";

        if ($where) {
            $sql .= ' WHERE ' . implode(' AND ', $where);
        }

        $sql .= ' ORDER BY ' . $this->sortColumns[$sort] . ' ' . $dir . ', t.id_task ASC';

        $stmt = $this->pdo->prepare($sql);
        $stmt->execute($params);
        return $stmt->fetchAll();
    }

    public function validate($data)
    {
        $errors = [];

        if ($data['title'] === '') {
            $errors[] = 'Title is required';
        } elseif (mb_strlen($data['title']) > 100) {
            $errors[] = 'Title must be 100 characters or fewer';
        }

        if (mb_strlen($data['description']) > 255) {
            $errors[] = 'Description must be 255 characters or fewer';
        }

        if (!(new Priority($this->pdo))->exists($data['id_priority'])) {
            $errors[] = 'Please choose a priority';
        }

        if (!(new Difficulty($this->pdo))->exists($data['id_difficulty'])) {
            $errors[] = 'Please choose a difficulty';
        }

        if (!(new Status($this->pdo))->exists($data['id_status'])) {
            $errors[] = 'Please choose a status';
        }

        if (!is_array($data['categories']) || count($data['categories']) === 0) {
            $errors[] = 'Please choose at least one category';
        } else {
            $category = new Category($this->pdo);
            foreach ($data['categories'] as $categoryId) {
                if (!$category->exists($categoryId)) {
                    $errors[] = 'One of the chosen categories does not exist';
                    break;
                }
            }
        }

        if ($data['due_date'] !== '' && !validDate($data['due_date'])) {
            $errors[] = 'Due date is not a valid date';
        }

        return $errors;
    }

    public function create($data, $userId)
    {
        try {
            $this->pdo->beginTransaction();

            $stmt = $this->pdo->prepare(
                'INSERT INTO task (title_, description, id_status, Id_User, id_priority, id_difficulty, due_date)
                 VALUES (:title, :description, :status, :user, :priority, :difficulty, :due_date)'
            );
            $stmt->execute([
                ':title'       => $data['title'],
                ':description' => $data['description'] === '' ? null : $data['description'],
                ':status'      => $data['id_status'],
                ':user'        => $userId,
                ':priority'    => $data['id_priority'],
                ':difficulty'  => $data['id_difficulty'],
                ':due_date'    => $data['due_date'] === '' ? null : $data['due_date'],
            ]);

            $this->saveCategories($this->pdo->lastInsertId(), $data['categories']);

            $this->pdo->commit();
            return true;
        } catch (PDOException $e) {
            return $this->fail($e);
        }
    }

    public function update($id, $data)
    {
        try {
            $this->pdo->beginTransaction();

            $stmt = $this->pdo->prepare(
                'UPDATE task
                 SET title_ = :title, description = :description, id_status = :status,
                     id_priority = :priority, id_difficulty = :difficulty, due_date = :due_date
                 WHERE id_task = :id'
            );
            $stmt->execute([
                ':title'       => $data['title'],
                ':description' => $data['description'] === '' ? null : $data['description'],
                ':status'      => $data['id_status'],
                ':priority'    => $data['id_priority'],
                ':difficulty'  => $data['id_difficulty'],
                ':due_date'    => $data['due_date'] === '' ? null : $data['due_date'],
                ':id'          => $id,
            ]);

            $clear = $this->pdo->prepare('DELETE FROM task_category WHERE id_task = :id');
            $clear->execute([':id' => $id]);
            $this->saveCategories($id, $data['categories']);

            $this->pdo->commit();
            return true;
        } catch (PDOException $e) {
            return $this->fail($e);
        }
    }

    public function updateStatus($id, $statusId)
    {
        if (!(new Status($this->pdo))->exists($statusId) || !$this->find($id)) {
            return false;
        }

        try {
            $stmt = $this->pdo->prepare('UPDATE task SET id_status = :status WHERE id_task = :id');
            $stmt->execute([':status' => $statusId, ':id' => $id]);
            return true;
        } catch (PDOException $e) {
            return $this->fail($e);
        }
    }

    public function delete($id)
    {
        try {
            $stmt = $this->pdo->prepare('DELETE FROM task WHERE id_task = :id');
            $stmt->execute([':id' => $id]);
            return true;
        } catch (PDOException $e) {
            return $this->fail($e);
        }
    }

    private function saveCategories($taskId, $categoryIds)
    {
        $link = $this->pdo->prepare('INSERT INTO task_category (id_task, id_category) VALUES (:task, :category)');
        foreach (array_unique($categoryIds) as $categoryId) {
            $link->execute([':task' => $taskId, ':category' => $categoryId]);
        }
    }

    private function fail(PDOException $e)
    {
        error_log($e->getMessage());
        if ($this->pdo->inTransaction()) {
            $this->pdo->rollBack();
        }
        return false;
    }
}
