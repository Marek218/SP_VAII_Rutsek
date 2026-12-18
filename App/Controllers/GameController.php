<?php

namespace App\Controllers;

use App\Models\Developer;
use App\Models\Collection;
use App\Models\Game;
use Exception;
use Framework\Core\BaseController;
use Framework\Http\Request;
use Framework\Http\Responses\Response;
use Framework\Http\HttpException;

class GameController extends BaseController
{
    public function authorize(Request $request, string $action): bool
    {
        return match ($action) {
            'index' => true,
            'collectionForm', 'saveCollectionGame' => $this->user->isLoggedIn(),
            'save', 'delete' => $this->user->isLoggedIn() && $this->user->getRole() === 'admin',
            default => false,
        };
    }

    /**
     * @throws Exception
     */
    public function index(Request $request): Response
    {
        return $this->html(['games' => Game::getAll()]);
    }

    public function collectionForm(Request $request): Response
    {
        if (!$request->isGet()) {
            throw new HttpException(405);
        }

        $gameId = filter_var($request->value('game_id'), FILTER_VALIDATE_INT);
        if ($gameId === false || $gameId < 1) {
            throw new HttpException(400, 'Vybraná hra nie je platná.');
        }

        $game = Game::getOne($gameId);
        if ($game === null) {
            throw new HttpException(404, 'Vybraná hra neexistuje.');
        }

        return $this->html([
            'game' => $game,
            'collectionGame' => Collection::getGameForUser($this->user->getId(), $gameId),
        ]);
    }

    public function saveCollectionGame(Request $request): Response
    {
        if (!$request->isPost()) {
            throw new HttpException(405);
        }

        $gameId = filter_var($request->value('game_id'), FILTER_VALIDATE_INT);
        $platform = filter_var($request->value('platform'), FILTER_VALIDATE_INT);
        $ownership = $request->value('ownership');
        $status = $request->value('status');
        $rating = filter_var($request->value('rating'), FILTER_VALIDATE_INT);
        $notes = $request->value('notes');

        if ($gameId === false || $gameId < 1 || Game::getOne($gameId) === null) {
            throw new HttpException(404, 'Vybraná hra neexistuje.');
        }
        if (!in_array($platform, [4, 5], true)) {
            throw new HttpException(400, 'Vyber platnú platformu.');
        }
        if (!in_array($ownership, ['physical', 'digital'], true)) {
            throw new HttpException(400, 'Vyber platný spôsob vlastníctva.');
        }
        if (!in_array($status, ['completed', 'playing', 'on_hold', 'dropped', 'plan_to_play'], true)) {
            throw new HttpException(400, 'Vyber platný stav hry.');
        }
        if ($rating === false || $rating < 0 || $rating > 10) {
            throw new HttpException(400, 'Hodnotenie musí byť od 0 do 10.');
        }
        if (!is_string($notes) || mb_strlen($notes) > 32) {
            throw new HttpException(400, 'Poznámka môže mať najviac 32 znakov.');
        }

        $notes = trim($notes) === '' ? null : trim($notes);
        $userId = $this->user->getId();
        $existingGame = Collection::getGameForUser($userId, $gameId);

        if ($existingGame !== null) {
            $updated = Collection::updateGameForUser(
                $userId,
                $gameId,
                $platform,
                $ownership,
                $status,
                $rating,
                $notes
            );

            if (!$updated) {
                throw new \RuntimeException('Údaje hry sa nepodarilo uložiť.');
            }

            return $this->redirect($this->url('home.collection', ['updated' => '1']));
        }

        $added = Collection::addGameForUser(
            $userId,
            $gameId,
            $platform,
            $ownership,
            $status,
            $rating,
            $notes
        );

        return $this->redirect($this->url('home.collection', [
            $added ? 'added' : 'alreadyAdded' => '1',
        ]));
    }

    /**
     * @throws Exception
     */
    public function save(Request $request): Response
    {
        if (!$request->isPost()) {
            throw new HttpException(405);
        }

        $name = trim((string)$request->value('name'));
        $releaseDate = filter_var(
            $request->value('release_date'),
            FILTER_VALIDATE_INT
        );
        $coverImage = trim((string)$request->value('cover_image'));
        $developerId = filter_var(
            $request->value('developer_id'),
            FILTER_VALIDATE_INT
        );
        $description = trim((string)$request->value('description'));

        if ($name === '' || mb_strlen($name) > 100) {
            throw new HttpException(400, 'Názov hry je povinný a môže mať najviac 100 znakov.');
        }

        if ($releaseDate === false || $releaseDate < 1 || $releaseDate > (int)date('Y')) {
            throw new HttpException(400, 'Rok vydania nie je platný.');
        }

        if ($coverImage === '' || mb_strlen($coverImage) > 250) {
            throw new HttpException(400, 'Obrázok obalu je povinný a môže mať najviac 100 znakov.');
        }

        if ($developerId === false || Developer::getOne($developerId) === null) {
            throw new HttpException(400, 'Vybraný developer neexistuje.');
        }

        if ($description === '' || mb_strlen($description) > 100) {
            throw new HttpException(400, 'Popis hry je povinný a môže mať najviac 100 znakov.');
        }

        $game = (int)$request->value('id') > 0
            ? $this->findGame($request)
            : new Game();

        $game->setName($name);
        $game->setReleaseDate($releaseDate);
        $game->setCoverImage($coverImage);
        $game->setDeveloperId($developerId);
        $game->setDescription($description);
        $game->save();

        return $this->redirect($this->url('admin.games'));
    }

    /**
     * @throws Exception
     */
    public function delete(Request $request): Response
    {
        if (!$request->isPost()) {
            throw new HttpException(405);
        }

        $this->findGame($request)->delete();

        return $this->redirect($this->url('admin.games'));
    }

    /**
     * @throws Exception
     */
    private function findGame(Request $request): Game
    {
        $game = Game::getOne((int)$request->value('id'));
        if ($game === null) {
            throw new HttpException(404, 'Game not found.');
        }

        return $game;
    }
}