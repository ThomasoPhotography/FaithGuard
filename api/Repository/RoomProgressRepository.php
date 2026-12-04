<?php

namespace FaithGuard\Repository;

use InvalidArgumentException;
use PDO;

final class RoomProgressRepository
{
    private $pdo;

    public function __construct(PDO $pdo)
    {
        $this->pdo = $pdo;
    }

    public function markLessonCompleted(int $userId, int $roomId, string $lessonKey): void
    {
        $this->assertProgressInput($userId, $roomId);
        if ($lessonKey === '' || strlen($lessonKey) > 100) {
            throw new InvalidArgumentException('A valid lesson key is required.');
        }

        $statement = $this->pdo->prepare(
            'INSERT INTO lesson_completions (user_id, room_id, lesson_key) '
            . 'VALUES (:user_id, :room_id, :lesson_key) '
            . 'ON DUPLICATE KEY UPDATE completed_at = completed_at'
        );
        $statement->execute([
            ':user_id' => $userId,
            ':room_id' => $roomId,
            ':lesson_key' => $lessonKey,
        ]);

        $progress = $this->pdo->prepare(
            "INSERT INTO room_progress (user_id, room_id, status) "
            . "VALUES (:user_id, :room_id, 'in_progress') "
            . 'ON DUPLICATE KEY UPDATE user_id = VALUES(user_id)'
        );
        $progress->execute([':user_id' => $userId, ':room_id' => $roomId]);
    }

    public function markRoomCompleted(int $userId, int $roomId): void
    {
        $this->assertProgressInput($userId, $roomId);

        $statement = $this->pdo->prepare(
            "INSERT INTO room_progress (user_id, room_id, status, completed_at) "
            . "VALUES (:user_id, :room_id, 'completed', UTC_TIMESTAMP()) "
            . "ON DUPLICATE KEY UPDATE status = 'completed', completed_at = UTC_TIMESTAMP()"
        );
        $statement->execute([':user_id' => $userId, ':room_id' => $roomId]);
    }

    public function forUser(int $userId): array
    {
        if ($userId < 1) {
            throw new InvalidArgumentException('A valid user id is required.');
        }

        $statement = $this->pdo->prepare(
            'SELECT room_id, status, started_at, completed_at '
            . 'FROM room_progress WHERE user_id = :user_id ORDER BY room_id'
        );
        $statement->execute([':user_id' => $userId]);

        return $statement->fetchAll();
    }

    public function completedLessonsForUser(int $userId, int $roomId): array
    {
        $this->assertProgressInput($userId, $roomId);

        $statement = $this->pdo->prepare(
            'SELECT lesson_key, completed_at FROM lesson_completions '
            . 'WHERE user_id = :user_id AND room_id = :room_id ORDER BY completed_at'
        );
        $statement->execute([':user_id' => $userId, ':room_id' => $roomId]);

        return $statement->fetchAll();
    }

    private function assertProgressInput(int $userId, int $roomId): void
    {
        if ($userId < 1 || $roomId < 1 || $roomId > 8) {
            throw new InvalidArgumentException('A valid user id and room number from 1 to 8 are required.');
        }
    }
}
