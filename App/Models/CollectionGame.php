<?php

namespace App\Models;

use Exception;
use Framework\Core\Model;
use PDOException;

class CollectionGame extends Model
{
    protected static ?string $tableName = 'collection_game';
    protected static ?array $fillable = [];

    protected ?int $id = null;
    protected ?int $collection_id = null;
    protected ?int $game_id = null;
    protected int $platform = 5;
    protected string $ownership = 'digital';
    protected string $status = 'plan_to_play';
    protected int $rating = 0;
    protected ?string $notes = null;

    public static function addGameForUser(
        int $userId,
        int $gameId,
        int $platform,
        string $ownership,
        string $status,
        int $rating,
        ?string $notes
    ): bool {
        $collection = Collection::requireForUser($userId);
        $collectionId = $collection->getId();
        if ($collectionId === null) {
            throw new \RuntimeException('The logged-in user does not have a collection.');
        }

        $collectionGame = new self();
        $collectionGame->setCollectionId($collectionId);
        $collectionGame->setGameId($gameId);
        $collectionGame->setPlatform($platform);
        $collectionGame->setOwnership($ownership);
        $collectionGame->setStatus($status);
        $collectionGame->setRating($rating);
        $collectionGame->setNotes($notes);

        try {
            $collectionGame->save();
            return true;
        } catch (Exception $exception) {
            $cause = $exception->getPrevious();
            if ($cause instanceof PDOException && $cause->getCode() === '23000') {
                return false;
            }

            throw $exception;
        }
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
        $collection = Collection::requireForUser($userId);
        $collectionGame = $collection->getCollectionGame($gameId);
        if ($collectionGame === null) {
            return true;
        }

        $collectionGame->setPlatform($platform);
        $collectionGame->setOwnership($ownership);
        $collectionGame->setStatus($status);
        $collectionGame->setRating($rating);
        $collectionGame->setNotes($notes);
        $collectionGame->save();

        return true;
    }

    public function getId(): ?int
    {
        return $this->id;
    }

    public function getCollectionId(): ?int
    {
        return $this->collection_id;
    }

    public function setCollectionId(int $collectionId): void
    {
        $this->collection_id = $collectionId;
    }

    public function getGameId(): ?int
    {
        return $this->game_id;
    }

    public function setGameId(int $gameId): void
    {
        $this->game_id = $gameId;
    }

    public function getPlatform(): int
    {
        return $this->platform;
    }

    public function setPlatform(int $platform): void
    {
        $this->platform = $platform;
    }

    public function getOwnership(): string
    {
        return $this->ownership;
    }

    public function setOwnership(string $ownership): void
    {
        $this->ownership = $ownership;
    }

    public function getStatus(): string
    {
        return $this->status;
    }

    public function setStatus(string $status): void
    {
        $this->status = $status;
    }

    public function getRating(): int
    {
        return $this->rating;
    }

    public function setRating(int $rating): void
    {
        $this->rating = $rating;
    }

    public function getNotes(): ?string
    {
        return $this->notes;
    }

    public function setNotes(?string $notes): void
    {
        $this->notes = $notes;
    }

    /**
     * @throws \Exception
     */
    public function getGame(): Game
    {
        $game = $this->getOneRelated(Game::class, 'game_id');
        if (!$game instanceof Game) {
            throw new \RuntimeException('The collection entry references a missing game.');
        }

        return $game;
    }
}
