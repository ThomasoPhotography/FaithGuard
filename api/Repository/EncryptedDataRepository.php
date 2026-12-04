<?php

namespace FaithGuard\Repository;

use FaithGuard\Security\EncryptedField;
use InvalidArgumentException;
use PDO;

final class EncryptedDataRepository
{
    private $pdo;
    private $cipher;

    public function __construct(PDO $pdo, EncryptedField $cipher)
    {
        $this->pdo = $pdo;
        $this->cipher = $cipher;
    }

    public function saveGrowthAnswer(
        int $userId,
        string $questionKey,
        string $answer,
        ?int $questionnaireAttemptId = null
    ): int {
        if ($userId < 1 || $questionKey === '' || strlen($questionKey) > 100) {
            throw new InvalidArgumentException('A valid user id and question key are required.');
        }

        $encrypted = $this->cipher->encrypt($answer);
        $statement = $this->pdo->prepare(
            'INSERT INTO growth_answers '
            . '(user_id, questionnaire_attempt_id, question_key, answer_ciphertext, answer_nonce, answer_auth_tag) '
            . 'VALUES (:user_id, :attempt_id, :question_key, :ciphertext, :nonce, :auth_tag)'
        );
        $statement->bindValue(':user_id', $userId, PDO::PARAM_INT);
        $statement->bindValue(':attempt_id', $questionnaireAttemptId, $questionnaireAttemptId === null ? PDO::PARAM_NULL : PDO::PARAM_INT);
        $statement->bindValue(':question_key', $questionKey, PDO::PARAM_STR);
        $statement->bindValue(':ciphertext', $encrypted['ciphertext'], PDO::PARAM_LOB);
        $statement->bindValue(':nonce', $encrypted['nonce'], PDO::PARAM_LOB);
        $statement->bindValue(':auth_tag', $encrypted['auth_tag'], PDO::PARAM_LOB);
        $statement->execute();

        return (int) $this->pdo->lastInsertId();
    }

    public function createNote(int $userId, string $note): int
    {
        if ($userId < 1) {
            throw new InvalidArgumentException('A valid user id is required.');
        }

        $encrypted = $this->cipher->encrypt($note);
        $statement = $this->pdo->prepare(
            'INSERT INTO notes (user_id, note_ciphertext, note_nonce, note_auth_tag) '
            . 'VALUES (:user_id, :ciphertext, :nonce, :auth_tag)'
        );
        $statement->bindValue(':user_id', $userId, PDO::PARAM_INT);
        $statement->bindValue(':ciphertext', $encrypted['ciphertext'], PDO::PARAM_LOB);
        $statement->bindValue(':nonce', $encrypted['nonce'], PDO::PARAM_LOB);
        $statement->bindValue(':auth_tag', $encrypted['auth_tag'], PDO::PARAM_LOB);
        $statement->execute();

        return (int) $this->pdo->lastInsertId();
    }

    public function updateNote(int $userId, int $noteId, string $note): bool
    {
        if ($userId < 1 || $noteId < 1) {
            throw new InvalidArgumentException('Valid user and note ids are required.');
        }

        $encrypted = $this->cipher->encrypt($note);
        $statement = $this->pdo->prepare(
            'UPDATE notes SET note_ciphertext = :ciphertext, note_nonce = :nonce, note_auth_tag = :auth_tag '
            . 'WHERE id = :note_id AND user_id = :user_id'
        );
        $statement->bindValue(':ciphertext', $encrypted['ciphertext'], PDO::PARAM_LOB);
        $statement->bindValue(':nonce', $encrypted['nonce'], PDO::PARAM_LOB);
        $statement->bindValue(':auth_tag', $encrypted['auth_tag'], PDO::PARAM_LOB);
        $statement->bindValue(':note_id', $noteId, PDO::PARAM_INT);
        $statement->bindValue(':user_id', $userId, PDO::PARAM_INT);
        $statement->execute();

        return $statement->rowCount() > 0;
    }

    public function exportForUser(int $userId): array
    {
        if ($userId < 1) {
            throw new InvalidArgumentException('A valid user id is required.');
        }

        $answersStatement = $this->pdo->prepare(
            'SELECT question_key, answer_ciphertext, answer_nonce, answer_auth_tag, created_at '
            . 'FROM growth_answers WHERE user_id = :user_id ORDER BY id'
        );
        $answersStatement->execute([':user_id' => $userId]);
        $answers = [];
        foreach ($answersStatement->fetchAll() as $row) {
            $answers[] = [
                'question_key' => $row['question_key'],
                'answer' => $this->cipher->decrypt(
                    $row['answer_ciphertext'],
                    $row['answer_nonce'],
                    $row['answer_auth_tag']
                ),
                'created_at' => $row['created_at'],
            ];
        }

        $notesStatement = $this->pdo->prepare(
            'SELECT id, note_ciphertext, note_nonce, note_auth_tag, created_at, updated_at '
            . 'FROM notes WHERE user_id = :user_id ORDER BY id'
        );
        $notesStatement->execute([':user_id' => $userId]);
        $notes = [];
        foreach ($notesStatement->fetchAll() as $row) {
            $notes[] = [
                'id' => (int) $row['id'],
                'note' => $this->cipher->decrypt(
                    $row['note_ciphertext'],
                    $row['note_nonce'],
                    $row['note_auth_tag']
                ),
                'created_at' => $row['created_at'],
                'updated_at' => $row['updated_at'],
            ];
        }

        $attemptsStatement = $this->pdo->prepare(
            'SELECT id, questionnaire_key, attempt_number, attempted_at, '
            . 'result_ciphertext, result_nonce, result_auth_tag '
            . 'FROM questionnaire_attempts WHERE user_id = :user_id '
            . 'ORDER BY attempted_at, id'
        );
        $attemptsStatement->execute([':user_id' => $userId]);
        $attempts = [];
        foreach ($attemptsStatement->fetchAll() as $row) {
            $attempts[] = [
                'id' => (int) $row['id'],
                'questionnaire_key' => $row['questionnaire_key'],
                'attempt_number' => (int) $row['attempt_number'],
                'attempted_at' => $row['attempted_at'],
                'result' => json_decode(
                    $this->cipher->decrypt(
                        $row['result_ciphertext'],
                        $row['result_nonce'],
                        $row['result_auth_tag']
                    ),
                    true,
                    512,
                    JSON_THROW_ON_ERROR
                ),
            ];
        }

        return [
            'growth_answers' => $answers,
            'notes' => $notes,
            'questionnaire_attempts' => $attempts,
        ];
    }

    public function eraseForUser(int $userId): void
    {
        if ($userId < 1) {
            throw new InvalidArgumentException('A valid user id is required.');
        }

        $this->pdo->beginTransaction();
        try {
            $answers = $this->pdo->prepare('DELETE FROM growth_answers WHERE user_id = :user_id');
            $answers->execute([':user_id' => $userId]);
            $notes = $this->pdo->prepare('DELETE FROM notes WHERE user_id = :user_id');
            $notes->execute([':user_id' => $userId]);
            $attempts = $this->pdo->prepare('DELETE FROM questionnaire_attempts WHERE user_id = :user_id');
            $attempts->execute([':user_id' => $userId]);
            $this->pdo->commit();
        } catch (\Throwable $exception) {
            if ($this->pdo->inTransaction()) {
                $this->pdo->rollBack();
            }
            throw $exception;
        }
    }
}
