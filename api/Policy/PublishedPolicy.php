<?php

namespace FaithGuard\Policy;

use FaithGuard\Auth\Csrf;
use FaithGuard\Database\ConnectionFactory;
use FaithGuard\Repository\PermissionRepository;
use FaithGuard\Repository\PolicyRepository;
use PDOException;
use RuntimeException;

require_once __DIR__ . '/../Auth/Csrf.php';
require_once __DIR__ . '/../Database/ConnectionFactory.php';
require_once __DIR__ . '/../Repository/PermissionRepository.php';
require_once __DIR__ . '/../Repository/PolicyRepository.php';

final class PublishedPolicy
{
    public static function find(string $slug): ?array
    {
        try {
            $pdo = ConnectionFactory::fromConfig(Csrf::configuration());
            $repository = new PolicyRepository($pdo, new PermissionRepository($pdo));

            return $repository->latestPublished($slug);
        } catch (PDOException $exception) {
            error_log('FaithGuard could not load the current published policy version.');
            throw new PolicyUnavailableException(
                'The published policy store is unavailable.',
                0,
                $exception
            );
        }
    }
}

final class PolicyUnavailableException extends RuntimeException
{
}
