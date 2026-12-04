<?php

namespace FaithGuard\Repository;

use InvalidArgumentException;
use PDO;

final class UserRepository
{
    private $pdo;

    private const BOOKS_BY_TESTAMENT = [
        'Old Testament' => [
            'Genesis', 'Exodus', 'Leviticus', 'Numbers', 'Deuteronomy',
            'Joshua', 'Judges', 'Ruth', '1 Samuel', '2 Samuel', '1 Kings', '2 Kings',
            '1 Chronicles', '2 Chronicles', 'Ezra', 'Nehemiah', 'Tobit', 'Judith',
            'Esther', '1 Maccabees', '2 Maccabees', 'Job', 'Psalms', 'Proverbs',
            'Ecclesiastes', 'Song of Songs', 'Wisdom', 'Sirach', 'Isaiah', 'Jeremiah',
            'Lamentations', 'Baruch', 'Ezekiel', 'Daniel', 'Hosea', 'Joel', 'Amos',
            'Obadiah', 'Jonah', 'Micah', 'Nahum', 'Habakkuk', 'Zephaniah', 'Haggai',
            'Zechariah', 'Malachi',
        ],
        'New Testament' => [
            'Matthew', 'Mark', 'Luke', 'John', 'Acts', 'Romans', '1 Corinthians',
            '2 Corinthians', 'Galatians', 'Ephesians', 'Philippians', 'Colossians',
            '1 Thessalonians', '2 Thessalonians', '1 Timothy', '2 Timothy', 'Titus',
            'Philemon', 'Hebrews', 'James', '1 Peter', '2 Peter', '1 John', '2 John',
            '3 John', 'Jude', 'Revelation',
        ],
    ];

    public function __construct(PDO $pdo)
    {
        $this->pdo = $pdo;
    }

    public static function booksByTestament(): array
    {
        return self::BOOKS_BY_TESTAMENT;
    }

    public static function isPreferredBookAllowed(string $book): bool
    {
        foreach (self::BOOKS_BY_TESTAMENT as $books) {
            if (in_array($book, $books, true)) {
                return true;
            }
        }

        return false;
    }

    public function create(string $email, string $passwordHash, string $preferredBook): int
    {
        if (
            filter_var($email, FILTER_VALIDATE_EMAIL) === false
            || strlen($email) > 254
            || $passwordHash === ''
            || strlen($passwordHash) > 255
            || !self::isPreferredBookAllowed($preferredBook)
        ) {
            throw new InvalidArgumentException('Valid account details are required.');
        }

        $statement = $this->pdo->prepare(
            'INSERT INTO users (email, password_hash, preferred_book) '
            . 'VALUES (:email, :password_hash, :preferred_book)'
        );
        $statement->execute([
            ':email' => $email,
            ':password_hash' => $passwordHash,
            ':preferred_book' => $preferredBook,
        ]);

        return (int) $this->pdo->lastInsertId();
    }

    public function findByEmail(string $email): ?array
    {
        $statement = $this->pdo->prepare(
            'SELECT id, email, password_hash, preferred_book, is_active '
            . 'FROM users WHERE email = :email LIMIT 1'
        );
        $statement->execute([':email' => $email]);
        $user = $statement->fetch();

        if ($user === false) {
            return null;
        }

        $user['id'] = (int) $user['id'];
        $user['is_active'] = (bool) $user['is_active'];

        return $user;
    }

    public function isActiveById(int $userId): bool
    {
        if ($userId < 1) {
            return false;
        }

        $statement = $this->pdo->prepare(
            'SELECT is_active FROM users WHERE id = :user_id LIMIT 1'
        );
        $statement->execute([':user_id' => $userId]);
        $isActive = $statement->fetchColumn();

        return $isActive !== false && (bool) $isActive;
    }

    public function updatePreferredBook(int $userId, string $preferredBook): bool
    {
        if ($userId < 1 || !self::isPreferredBookAllowed($preferredBook)) {
            throw new InvalidArgumentException('A valid user id and canonical preferred book are required.');
        }

        $statement = $this->pdo->prepare(
            'UPDATE users SET preferred_book = :preferred_book WHERE id = :user_id'
        );
        $statement->execute([
            ':preferred_book' => $preferredBook,
            ':user_id' => $userId,
        ]);

        return $statement->rowCount() > 0;
    }
}
