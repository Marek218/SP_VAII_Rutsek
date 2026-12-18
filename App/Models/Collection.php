<?php

namespace App\Models;

use Framework\DB\Connection;
use PDO;
use PDOException;

class Collection
{
    public static function addGameForUser(
        int $userId,
        int $gameId,
        int $platform,
        string $ownership,
        string $status,
        int $rating,
        ?string $notes
    ): bool {
        $connection = Connection::getInstance();
        $collectionId = self::getCollectionIdForUser($userId);

        $statement = $connection->prepare(
            'INSERT INTO `collection_game` '
            . '(`collection_id`, `game_id`, `platform`, `ownership`, `status`, `rating`, `notes`) '
            . 'VALUES (?, ?, ?, ?, ?, ?, ?)'
        );

        try {
            return $statement->execute([
                $collectionId,
                $gameId,
                $platform,
                $ownership,
                $status,
                $rating,
                $notes,
            ]);
        } catch (PDOException $exception) {
            if ($exception->getCode() === '23000') {
                return false;
            }

            throw $exception;
        }
    }

    public static function getGameForUser(int $userId, int $gameId): ?array
    {
        $statement = Connection::getInstance()->prepare(
            'SELECT cg.`platform`, cg.`ownership`, cg.`status`, cg.`rating`, cg.`notes` '
            . 'FROM `collections` c '
            . 'INNER JOIN `collection_game` cg ON cg.`collection_id` = c.`id` '
            . 'WHERE c.`user_id` = ? AND cg.`game_id` = ?'
        );
        $statement->execute([$userId, $gameId]);
        $game = $statement->fetch(PDO::FETCH_ASSOC);

        return $game === false ? null : $game;
    }

    public static function updateGameForUser(
        int $userId,
        int $gameId,
        int $platform,
        string $ownership,
        string $status,
        int $rating,
        ?string $notes
    ): bool {
        $statement = Connection::getInstance()->prepare(
            'UPDATE `collection_game` SET `platform` = ?, `ownership` = ?, `status` = ?, '
            . '`rating` = ?, `notes` = ? WHERE `collection_id` = ? AND `game_id` = ?'
        );

        return $statement->execute([
            $platform,
            $ownership,
            $status,
            $rating,
            $notes,
            self::getCollectionIdForUser($userId),
            $gameId,
        ]);
    }

    public static function getGamesForUser(int $userId): array
    {
        $statement = Connection::getInstance()->prepare(
            'SELECT g.`id` AS `game_id`, g.`name`, g.`release_date`, g.`cover_image`, '
            . 'g.`description`, d.`name` AS `developer_name`, cg.`platform`, cg.`ownership`, '
            . 'cg.`status`, cg.`rating`, cg.`notes` '
            . 'FROM `collections` c '
            . 'INNER JOIN `collection_game` cg ON cg.`collection_id` = c.`id` '
            . 'INNER JOIN `games` g ON g.`id` = cg.`game_id` '
            . 'LEFT JOIN `developers` d ON d.`id` = g.`developer_id` '
            . 'WHERE c.`user_id` = ? ORDER BY cg.`id` DESC'
        );
        $statement->execute([$userId]);

        return $statement->fetchAll(PDO::FETCH_ASSOC);
    }

    private static function getCollectionIdForUser(int $userId): int
    {
        $collection = Connection::getInstance()->prepare(
            'SELECT `id` FROM `collections` WHERE `user_id` = ?'
        );
        $collection->execute([$userId]);
        $collectionId = $collection->fetchColumn();

        if ($collectionId === false) {
            throw new \RuntimeException('The logged-in user does not have a collection.');
        }

        return (int)$collectionId;
    }
}
