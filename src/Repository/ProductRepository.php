<?php

namespace App\Repository;

use App\Database;
use PDO;

class ProductRepository
{
    private PDO $connection;

    public function __construct()
    {
        $this->connection = Database::getConnection();
    }

    public function findAll(): array
    {
        $stmt = $this->connection->query('SELECT id, name FROM products ORDER BY id');
        return $stmt->fetchAll();
    }

    public function findById(int $id): ?array
    {
        $stmt = $this->connection->prepare('SELECT id, name FROM products WHERE id = :id');
        $stmt->execute(['id' => $id]);
        $product = $stmt->fetch();

        return $product ?: null;
    }

    public function create(string $name): int
    {
        $stmt = $this->connection->prepare('INSERT INTO products (name) VALUES (:name)');
        $stmt->execute(['name' => $name]);
        return (int)$this->connection->lastInsertId();
    }

    // TODO (CRUD EXTENSION): Implement update(int $id, string $name): bool
    // TODO (CRUD EXTENSION): Implement delete(int $id): bool
}


