<?php

namespace FaithGuard\Repository;

use InvalidArgumentException;
use PDO;

final class PermissionRepository
{
    private $pdo;

    public function __construct(PDO $pdo)
    {
        $this->pdo = $pdo;
    }

    public function hasPermission(int $userId, string $permissionKey): bool
    {
        if ($userId < 1 || $permissionKey === '' || strlen($permissionKey) > 100) {
            throw new InvalidArgumentException('A valid user id and permission key are required.');
        }

        $statement = $this->pdo->prepare(
            'SELECT EXISTS (
                SELECT 1
                FROM user_roles ur
                JOIN role_permissions rp ON rp.role_id = ur.role_id
                JOIN permissions p ON p.id = rp.permission_id
                WHERE ur.user_id = :user_id
                  AND p.permission_key = :permission_key
            )'
        );
        $statement->execute([
            ':user_id' => $userId,
            ':permission_key' => $permissionKey,
        ]);

        return (bool) $statement->fetchColumn();
    }
}
