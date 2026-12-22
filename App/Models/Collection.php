<?php

namespace App\Models;

use Exception;
use Framework\Core\Model;

class Collection extends Model
{
    protected ?int $id = null;
    protected ?int $user_id = null;

    public function getId(): ?int
    {
        return $this->id;
    }

    public function getUserId(): ?int
    {
        return $this->user_id;
    }

    public function setUserId(int $userId): void
    {
        $this->user_id = $userId;
    }

    /**
     * @throws Exception
     */
    private static function findForUser(int $userId): ?self
    {
        $collections = self::getAll('`user_id` = ?', [$userId], limit: 1);
        return $collections[0] ?? null;
    }

    /**
     * @throws Exception
     * Collection must exist for the user, otherwise an exception is thrown
     */
    public static function requireForUser(int $userId): self
    {
        $collection = self::findForUser($userId);
        if ($collection === null) {
            throw new Exception('The logged-in user does not have a collection.');
        }

        return $collection;
    }

    /**
     * @return CollectionGame[]
     * @throws Exception
     */
    public static function getGamesForUser(int $userId): array
    {
        $collection = self::findForUser($userId);
        return $collection?->getAllGames() ?? [];
    }

    /**
     * @return CollectionGame[]
     * @throws Exception
     */
    public function getAllGames(): array
    {
        $games = $this->getAllRelated(CollectionGame::class, 'collection_id');
        usort(
            $games,
            static fn(CollectionGame $left, CollectionGame $right): int =>
                ($right->getId() ?? 0) <=> ($left->getId() ?? 0)
        );

        return $games;
    }

    /**
     * @throws Exception
     * return CollectionGame|null
     */
    public static function getCollectionGameForUser(int $userId, int $gameId): ?CollectionGame
    {
        $collection = self::findForUser($userId);
        return $collection?->getCollectionGame($gameId);
    }

    /**
     * @throws Exception
     * find the collection game for the given game ID, or return null if it doesn't exist
     */
    public function getCollectionGame(int $gameId): ?CollectionGame
    {
        $games = $this->getAllRelated(
            CollectionGame::class,
            'collection_id',
            '`game_id` = ?',
            [$gameId]
        );

        return $games[0] ?? null;
    }
}
