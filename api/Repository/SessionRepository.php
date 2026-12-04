<?php

namespace FaithGuard\Repository;

use DateTimeImmutable;
use DateTimeZone;
use InvalidArgumentException;
use PDO;

final class SessionRepository
{
    private $pdo;

    public function __construct(PDO $pdo)
    {
        $this->pdo = $pdo;
    }

    public function store(string $sessionId, int $userId, DateTimeImmutable $expiresAt): void
    {
        if ($sessionId === '' || $userId < 1 || $expiresAt <= new DateTimeImmutable('now')) {
            throw new InvalidArgumentException('A valid session, user, and future expiry are required.');
        }

        $now = new DateTimeImmutable('now', new DateTimeZone('UTC'));
        $statement = $this->pdo->prepare(
            'INSERT INTO sessions (session_id_hash, user_id, created_at, expires_at) '
            . 'VALUES (:session_hash, :user_id, :created_at, :expires_at)'
        );
        $statement->execute([
            ':session_hash' => hash('sha256', $sessionId),
            ':user_id' => $userId,
            ':created_at' => $now->format('Y-m-d H:i:s'),
            ':expires_at' => $expiresAt->setTimezone(new DateTimeZone('UTC'))->format('Y-m-d H:i:s'),
        ]);
    }

    public function findActiveUserId(string $sessionId): ?int
    {
        if ($sessionId === '') {
            return null;
        }

        $statement = $this->pdo->prepare(
            'SELECT user_id FROM sessions '
            . 'WHERE session_id_hash = :session_hash '
            . 'AND invalidated_at IS NULL AND expires_at > UTC_TIMESTAMP() '
            . 'LIMIT 1'
        );
        $statement->execute([':session_hash' => hash('sha256', $sessionId)]);
        $userId = $statement->fetchColumn();

        return $userId === false ? null : (int) $userId;
    }

    public function invalidate(string $sessionId): bool
    {
        if ($sessionId === '') {
            return false;
        }

        $statement = $this->pdo->prepare(
            'UPDATE sessions SET invalidated_at = UTC_TIMESTAMP() '
            . 'WHERE session_id_hash = :session_hash AND invalidated_at IS NULL'
        );
        $statement->execute([':session_hash' => hash('sha256', $sessionId)]);

        return $statement->rowCount() > 0;
    }
}
