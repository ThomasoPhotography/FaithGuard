<?php

namespace FaithGuard\Repository;

use PDO;

final class RoomRepository
{
    private $pdo;

    public function __construct(PDO $pdo)
    {
        $this->pdo = $pdo;
    }

    public function findBySlug(string $slug): ?array
    {
        if ($slug === '' || strlen($slug) > 100) {
            return null;
        }

        $statement = $this->pdo->prepare(
            'SELECT id, slug FROM rooms WHERE slug = :slug LIMIT 1'
        );
        $statement->execute([':slug' => $slug]);
        $room = $statement->fetch();

        return is_array($room) ? $room : null;
    }

    public function listRooms(): array
    {
        $statement = $this->pdo->prepare(
            'SELECT id, slug FROM rooms ORDER BY id'
        );
        $statement->execute();

        return $statement->fetchAll();
    }
}
