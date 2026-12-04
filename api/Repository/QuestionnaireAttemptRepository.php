<?php

namespace FaithGuard\Repository;

use DateTimeImmutable;
use DateTimeZone;
use FaithGuard\Security\EncryptedField;
use InvalidArgumentException;
use PDO;
use RuntimeException;
use Throwable;

final class QuestionnaireAttemptRepository
{
    private $pdo;
    private $cipher;

    public function __construct(PDO $pdo, EncryptedField $cipher)
    {
        $this->pdo = $pdo;
        $this->cipher = $cipher;
    }

    public function recordAttempt(int $userId, string $questionnaireKey, int $score): int
    {
        if ($userId < 1 || $questionnaireKey === '' || strlen($questionnaireKey) > 100 || $score < 0 || $score > 5) {
            throw new InvalidArgumentException('A valid user, questionnaire, and score from 0 to 5 are required.');
        }

        $this->pdo->beginTransaction();
        try {
            $user = $this->pdo->prepare('SELECT id FROM users WHERE id = :user_id FOR UPDATE');
            $user->execute([':user_id' => $userId]);
            if ($user->fetchColumn() === false) {
                throw new InvalidArgumentException('The user does not exist.');
            }

            $latest = $this->pdo->prepare(
                'SELECT attempt_number, attempted_at, result_ciphertext, result_nonce, result_auth_tag '
                . 'FROM questionnaire_attempts '
                . 'WHERE user_id = :user_id AND questionnaire_key = :questionnaire_key '
                . 'ORDER BY attempt_number DESC LIMIT 1 FOR UPDATE'
            );
            $latest->execute([
                ':user_id' => $userId,
                ':questionnaire_key' => $questionnaireKey,
            ]);
            $previous = $latest->fetch();
            $attemptNumber = 1;

            if ($previous !== false) {
                $previousResult = json_decode(
                    $this->cipher->decrypt(
                        $previous['result_ciphertext'],
                        $previous['result_nonce'],
                        $previous['result_auth_tag']
                    ),
                    true,
                    512,
                    JSON_THROW_ON_ERROR
                );

                if (!empty($previousResult['passed'])) {
                    throw new RuntimeException('A passed questionnaire cannot be retaken.');
                }
                if ((int) $previous['attempt_number'] >= 2) {
                    throw new RuntimeException('The permitted retake has already been used.');
                }

                $lastAttempt = new DateTimeImmutable($previous['attempted_at'], new DateTimeZone('UTC'));
                $now = new DateTimeImmutable('now', new DateTimeZone('UTC'));
                if ($now < $lastAttempt->modify('+24 hours')) {
                    throw new RuntimeException('A retake is available 24 hours after the failed attempt.');
                }
                $attemptNumber = 2;
            }

            $result = $this->cipher->encrypt(json_encode([
                'score' => $score,
                'passed' => $score >= 4,
            ], JSON_THROW_ON_ERROR));
            $statement = $this->pdo->prepare(
                'INSERT INTO questionnaire_attempts '
                . '(user_id, questionnaire_key, attempt_number, attempted_at, result_ciphertext, result_nonce, result_auth_tag) '
                . 'VALUES (:user_id, :questionnaire_key, :attempt_number, UTC_TIMESTAMP(), :ciphertext, :nonce, :auth_tag)'
            );
            $statement->bindValue(':user_id', $userId, PDO::PARAM_INT);
            $statement->bindValue(':questionnaire_key', $questionnaireKey, PDO::PARAM_STR);
            $statement->bindValue(':attempt_number', $attemptNumber, PDO::PARAM_INT);
            $statement->bindValue(':ciphertext', $result['ciphertext'], PDO::PARAM_LOB);
            $statement->bindValue(':nonce', $result['nonce'], PDO::PARAM_LOB);
            $statement->bindValue(':auth_tag', $result['auth_tag'], PDO::PARAM_LOB);
            $statement->execute();
            $attemptId = (int) $this->pdo->lastInsertId();
            $this->pdo->commit();

            return $attemptId;
        } catch (Throwable $exception) {
            if ($this->pdo->inTransaction()) {
                $this->pdo->rollBack();
            }
            throw $exception;
        }
    }
}
