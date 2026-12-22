<?php

namespace App\Controllers;

use App\Models\Collection;
use App\Models\CollectionGame;
use App\Models\Game;
use Exception;
use Framework\Core\BaseController;
use Framework\Http\HttpException;
use Framework\Http\Request;
use Framework\Http\Responses\Response;

/**
 * Handles the signed-in user's collection and its game entries.
 */
class CollectionController extends BaseController
{
    /**
     * Restricts all collection actions to authenticated users.
     */
    public function authorize(Request $request, string $action): bool
    {
        return $this->user->isLoggedIn();
    }

    /**
     * Displays the current user's collection.
     *
     * @throws Exception
     */
    public function index(Request $request): Response
    {
        return $this->html([
            'games' => Collection::getGamesForUser($this->user->getId()),
            'added' => $request->value('added') === '1',
            'alreadyAdded' => $request->value('alreadyAdded') === '1',
            'updated' => $request->value('updated') === '1',
        ]);
    }

    /**
     * Displays the form for adding a game to the collection or editing its collection details.
     *
     * @throws Exception
     */
    public function gameForm(Request $request): Response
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
            'collectionGame' => Collection::getCollectionGameForUser($this->user->getId(), $gameId),
        ]);
    }

    /**
     * Adds a game to the current user's collection or updates its collection details.
     *
     * @throws Exception
     */
    public function saveGame(Request $request): Response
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
        $existingGame = Collection::getCollectionGameForUser($userId, $gameId);

        if ($existingGame !== null) {
            $updated = CollectionGame::updateGameForUser(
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

            return $this->redirect($this->url('collection.index', ['updated' => '1']));
        }

        $added = CollectionGame::addGameForUser(
            $userId,
            $gameId,
            $platform,
            $ownership,
            $status,
            $rating,
            $notes
        );

        return $this->redirect($this->url('collection.index', [
            $added ? 'added' : 'alreadyAdded' => '1',
        ]));
    }
}
