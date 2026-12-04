<?php

namespace FaithGuard\Database;

use InvalidArgumentException;
use PDO;

final class ConnectionFactory
{
    public static function fromConfig(array $config): PDO
    {
        if (array_key_exists('db', $config)) {
            if (!is_array($config['db'])) {
                throw new InvalidArgumentException('Database configuration is incomplete.');
            }

            $database = $config['db'];
            foreach (['host', 'port', 'name', 'user', 'password', 'charset'] as $requiredKey) {
                if (!array_key_exists($requiredKey, $database)) {
                    throw new InvalidArgumentException('Database configuration is incomplete.');
                }
            }
            foreach (['host', 'name', 'user', 'password', 'charset'] as $stringKey) {
                if (!is_string($database[$stringKey])) {
                    throw new InvalidArgumentException('Database configuration is incomplete.');
                }
            }
            if (!is_int($database['port']) && !(is_string($database['port']) && ctype_digit($database['port']))) {
                throw new InvalidArgumentException('Database configuration is incomplete.');
            }
            if (preg_match('/\A[A-Za-z0-9_]+\z/', $database['charset']) !== 1) {
                throw new InvalidArgumentException('Database configuration is incomplete.');
            }

            $dsn = sprintf(
                'mysql:host=%s;port=%d;dbname=%s;charset=%s',
                $database['host'],
                (int) $database['port'],
                $database['name'],
                $database['charset']
            );
            $username = $database['user'];
            $password = $database['password'];
        } else {
            foreach (['dsn', 'username', 'password'] as $requiredKey) {
                if (!array_key_exists($requiredKey, $config) || !is_string($config[$requiredKey])) {
                    throw new InvalidArgumentException('Database configuration is incomplete.');
                }
            }
            $dsn = $config['dsn'];
            $username = $config['username'];
            $password = $config['password'];
        }

        return new PDO(
            $dsn,
            $username,
            $password,
            [
                PDO::ATTR_ERRMODE => PDO::ERRMODE_EXCEPTION,
                PDO::ATTR_DEFAULT_FETCH_MODE => PDO::FETCH_ASSOC,
                PDO::ATTR_EMULATE_PREPARES => false,
            ]
        );
    }
}
