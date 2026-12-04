<?php

namespace FaithGuard\Repository;

use InvalidArgumentException;
use PDO;
use RuntimeException;
use Throwable;

final class PolicyRepository
{
    private $pdo;
    private $permissions;

    public function __construct(PDO $pdo, PermissionRepository $permissions)
    {
        $this->pdo = $pdo;
        $this->permissions = $permissions;
    }

    public function publish(int $publisherId, string $slug, string $title, string $body, ?string $effectiveAt = null): int
    {
        if (
            $publisherId < 1
            || $slug === ''
            || strlen($slug) > 100
            || $title === ''
            || strlen($title) > 200
            || $body === ''
        ) {
            throw new InvalidArgumentException('Valid policy publishing details are required.');
        }
        if (!$this->permissions->hasPermission($publisherId, 'policy.publish')) {
            throw new RuntimeException('The policy.publish permission is required.');
        }

        $effective = $effectiveAt === null ? null : $this->validateEffectiveAt($effectiveAt);
        $this->pdo->beginTransaction();
        try {
            $latest = $this->pdo->prepare(
                'SELECT version FROM policies '
                . 'WHERE slug = :slug ORDER BY version DESC LIMIT 1 FOR UPDATE'
            );
            $latest->execute([':slug' => $slug]);
            $previousVersion = $latest->fetchColumn();
            $version = $previousVersion === false ? 1 : (int) $previousVersion + 1;

            $statement = $this->pdo->prepare(
                'INSERT INTO policies '
                . '(slug, version, status, effective_at, title, body, created_by) '
                . 'VALUES (:slug, :version, :status, :effective_at, :title, :body, :created_by)'
            );
            $statement->bindValue(':slug', $slug, PDO::PARAM_STR);
            $statement->bindValue(':version', $version, PDO::PARAM_INT);
            $statement->bindValue(':status', 'published', PDO::PARAM_STR);
            $statement->bindValue(':effective_at', $effective, $effective === null ? PDO::PARAM_NULL : PDO::PARAM_STR);
            $statement->bindValue(':title', $title, PDO::PARAM_STR);
            $statement->bindValue(':body', $body, PDO::PARAM_STR);
            $statement->bindValue(':created_by', $publisherId, PDO::PARAM_INT);
            $statement->execute();
            $policyId = (int) $this->pdo->lastInsertId();
            $this->pdo->commit();

            return $policyId;
        } catch (Throwable $exception) {
            if ($this->pdo->inTransaction()) {
                $this->pdo->rollBack();
            }
            throw $exception;
        }
    }

    public function latestPublished(string $slug): ?array
    {
        if ($slug === '' || strlen($slug) > 100) {
            throw new InvalidArgumentException('A valid policy slug is required.');
        }

        $statement = $this->pdo->prepare(
            'SELECT id, slug, version, status, effective_at, title, body, created_by, created_at '
            . 'FROM policies '
            . 'WHERE slug = :slug AND status = :status '
            . 'AND (effective_at IS NULL OR effective_at <= UTC_TIMESTAMP()) '
            . 'ORDER BY version DESC LIMIT 1'
        );
        $statement->execute([':slug' => $slug, ':status' => 'published']);
        $policy = $statement->fetch();

        return $policy === false ? null : $policy;
    }

    private function validateEffectiveAt(string $effectiveAt): string
    {
        $date = \DateTimeImmutable::createFromFormat('Y-m-d H:i:s', $effectiveAt, new \DateTimeZone('UTC'));
        $errors = \DateTimeImmutable::getLastErrors();
        if ($date === false || ($errors !== false && ($errors['warning_count'] > 0 || $errors['error_count'] > 0))) {
            throw new InvalidArgumentException('Effective time must use Y-m-d H:i:s in UTC.');
        }

        return $date->format('Y-m-d H:i:s');
    }
}
