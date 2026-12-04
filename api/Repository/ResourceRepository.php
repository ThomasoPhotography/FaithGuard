<?php

namespace FaithGuard\Repository;

use PDO;

final class ResourceRepository
{
    private $pdo;

    public function __construct(PDO $pdo)
    {
        $this->pdo = $pdo;
    }

    public function listResources(string $query = '', string $category = ''): array
    {
        $conditions = [];
        $parameters = [];

        if ($query !== '') {
            $conditions[] = 'LOWER(CONCAT_WS(\' \', title, category, summary, body)) LIKE :query ESCAPE \'!\'';
            $escapedQuery = strtr(strtolower($query), ['!' => '!!', '%' => '!%', '_' => '!_']);
            $parameters[':query'] = '%' . $escapedQuery . '%';
        }

        if ($category !== '') {
            $conditions[] = 'category = :category';
            $parameters[':category'] = $category;
        }

        $sql = 'SELECT id, slug, title, category, summary, body FROM resources';
        if ($conditions !== []) {
            $sql .= ' WHERE ' . implode(' AND ', $conditions);
        }
        $sql .= ' ORDER BY category, title';

        $statement = $this->pdo->prepare($sql);
        $statement->execute($parameters);

        return $statement->fetchAll();
    }

    public function categories(): array
    {
        $statement = $this->pdo->prepare(
            'SELECT DISTINCT category FROM resources ORDER BY category'
        );
        $statement->execute();

        return array_map(
            static function (array $row): string {
                return (string) $row['category'];
            },
            $statement->fetchAll()
        );
    }

    public function findBySlug(string $slug): ?array
    {
        if ($slug === '' || strlen($slug) > 100) {
            return null;
        }

        $statement = $this->pdo->prepare(
            'SELECT id, slug, title, category, summary, body FROM resources WHERE slug = :slug LIMIT 1'
        );
        $statement->execute([':slug' => $slug]);
        $resource = $statement->fetch();

        return is_array($resource) ? $resource : null;
    }
}
