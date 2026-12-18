<?php

abstract class Lookup
{
    protected $pdo;
    protected $table;
    protected $idColumn;
    protected $labelColumn;
    protected $orderBy;

    public function __construct(PDO $pdo)
    {
        $this->pdo = $pdo;
    }

    public function all()
    {
        $sql = "SELECT {$this->idColumn} AS id, {$this->labelColumn} AS label
                FROM {$this->table}
                ORDER BY {$this->orderBy}";
        return $this->pdo->query($sql)->fetchAll();
    }

    public function exists($id)
    {
        if (!is_scalar($id) || !ctype_digit((string) $id)) {
            return false;
        }

        $stmt = $this->pdo->prepare("SELECT COUNT(*) FROM {$this->table} WHERE {$this->idColumn} = :id");
        $stmt->execute([':id' => $id]);
        return $stmt->fetchColumn() > 0;
    }
}
