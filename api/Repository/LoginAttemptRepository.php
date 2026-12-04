<?php

namespace FaithGuard\Repository;

use DateTimeImmutable;
use DateTimeZone;
use InvalidArgumentException;
use PDO;

final class LoginAttemptRepository
{
    private $pdo;

    public function __construct(PDO $pdo)
    {
        $this->pdo = $pdo;
    }

    public function countRecentFailures(string $identifierHash, DateTimeImmutable $since): int
    {
        $this->validateIdentifierHash($identifierHash);

        $statement = $this->pdo->prepare(
            'SELECT COUNT(*) FROM login_attempts '
            . 'WHERE identifier_hash = :identifier_hash AND attempted_at >= :since'
        );
        $statement->execute([
            ':identifier_hash' => $identifierHash,
            ':since' => $since->setTimezone(new DateTimeZone('UTC'))->format('Y-m-d H:i:s'),
        ]);

        return (int) $statement->fetchColumn();
    }

    public function recordFailure(string $identifierHash): void
    {
        $this->validateIdentifierHash($identifierHash);

        $statement = $this->pdo->prepare(
            'INSERT INTO login_attempts (identifier_hash, attempted_at) '
            . 'VALUES (:identifier_hash, UTC_TIMESTAMP())'
        );
        $statement->execute([':identifier_hash' => $identifierHash]);
    }

    public function clearFailures(string $identifierHash): void
    {
        $this->validateIdentifierHash($identifierHash);

        $statement = $this->pdo->prepare(
            'DELETE FROM login_attempts WHERE identifier_hash = :identifier_hash'
        );
        $statement->execute([':identifier_hash' => $identifierHash]);
    }

    public function cleanupStaleRecords(DateTimeImmutable $before, int $limit = 500): int
    {
        if ($limit < 1 || $limit > 1000) {
            throw new InvalidArgumentException('Cleanup limit must be between 1 and 1000.');
        }

        $statement = $this->pdo->prepare(
            'DELETE FROM login_attempts WHERE attempted_at < :before '
            . 'ORDER BY attempted_at ASC LIMIT :limit'
        );
        $statement->bindValue(
            ':before',
            $before->setTimezone(new DateTimeZone('UTC'))->format('Y-m-d H:i:s'),
            PDO::PARAM_STR
        );
        $statement->bindValue(':limit', $limit, PDO::PARAM_INT);
        $statement->execute();

        return $statement->rowCount();
    }

    private function validateIdentifierHash(string $identifierHash): void
    {
        if (!preg_match('/\A[a-f0-9]{64}\z/D', $identifierHash)) {
            throw new InvalidArgumentException('A lowercase 64-character identifier hash is required.');
        }
    }
}
