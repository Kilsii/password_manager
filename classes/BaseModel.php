<?php

abstract class BaseModel
{
    /** The PDO connection — accessible to all child classes */
    protected PDO $db;

    public function __construct()
    {
        $this->db = Database::getInstance()->getConnection();
    }

    
    protected function query(string $sql, array $params = []): PDOStatement
    {
        $stmt = $this->db->prepare($sql);
        $stmt->execute($params);
        return $stmt;
    }

    /** Fetch a single row as an associative array, or null if not found. */
    protected function fetchOne(string $sql, array $params = []): ?array
    {
        $result = $this->query($sql, $params)->fetch();
        return $result ?: null;
    }

    /** Fetch all matching rows. */
    protected function fetchAll(string $sql, array $params = []): array
    {
        return $this->query($sql, $params)->fetchAll();
    }

    /** Execute a write query (INSERT, UPDATE, DELETE). Returns true if rows were affected. */
    protected function execute(string $sql, array $params = []): bool
    {
        return $this->query($sql, $params)->rowCount() > 0;
    }

    /** Returns the auto-generated ID from the last INSERT statement. */
    protected function lastInsertId(): string
    {
        return $this->db->lastInsertId();
    }
}
