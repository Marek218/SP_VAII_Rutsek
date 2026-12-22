<?php

namespace App\Controllers;

use App\Models\Collection;
use App\Models\CollectionGame;
use Framework\Core\BaseController;
use Framework\Http\Request;
use Framework\Http\Responses\Response;

/**
 * Class HomeController
 * Handles actions related to the home page and other public actions.
 *
 * The home page and game catalog are public; personal pages require authentication.
 *
 * @package App\Controllers
 */
class HomeController extends BaseController
{
    /**
     * Authorizes controller actions based on the specified action name.
     *
     * The catalog and public informational pages are available without signing in.
     *
     * @param string $action The action name to authorize.
     * @return bool Whether the requested action is available to the current user.
     */
    public function authorize(Request $request, string $action): bool
    {
        return in_array($action, ['index', 'contact', 'catalog'], true) || $this->user->isLoggedIn();
    }

    /**
     * Displays the default home page.
     *
     * This action serves the main HTML view of the home page.
     *
     * @return Response The response object containing the rendered HTML for the home page.
     * @throws \Exception
     */
    public function index(Request $request): Response
    {
        $games = $this->user->isLoggedIn()
            ? Collection::getGamesForUser($this->user->getId())
            : [];
        $statusLabels = [
            'plan_to_play' => 'Nehraná',
            'playing' => 'Rozohraná',
            'completed' => 'Dohraná',
            'on_hold' => 'Pozastavená',
            'dropped' => 'Nedokončená',
        ];

        $statusCounts = array_fill_keys(array_keys($statusLabels), 0);

        foreach ($games as $game) {
            $status = $game->getStatus();
            if (isset($statusCounts[$status])) {
                $statusCounts[$status]++;
            }
        }

        $totalGames = count($games);
        $percentage = array_fill_keys(array_keys($statusLabels), 0);
        foreach ($statusLabels as $status => $label) {
            $percentage[$status] = $totalGames === 0 ? 0 : $statusCounts[$status] / $totalGames * 100;
        }
        $playingGames = array_values(array_filter(
            $games,
            static fn(CollectionGame $game): bool => $game->getStatus() === 'playing'
        ));
        $plannedGames = array_values(array_filter(
            $games,
            static fn(CollectionGame $game): bool => $game->getStatus() === 'plan_to_play'
        ));

        return $this->html([
            'userName' => $this->user->getName(),
            'isLoggedIn' => $this->user->isLoggedIn(),
            'stats' => [
                'total' => $totalGames,
                'completed' => $statusCounts['completed'],
                'playing' => $statusCounts['playing'],
                'on_hold' => $statusCounts['on_hold'],
                'dropped' => $statusCounts['dropped'],
                'plan_to_play' => $statusCounts['plan_to_play']
            ],
            'statusLabels' => $statusLabels,
            'percentage' => $percentage,
            'playingGames' => array_slice($playingGames, 0, 3),
            'recentGames' => array_slice($games, 0, 3),
            'plannedGames' => array_slice($plannedGames, 0, 3),
        ]);
    }

    /**
     * Displays the contact page.
     *
     * This action serves the HTML view for the contact page, which is accessible to all users without any
     * authorization.
     *
     * @return Response The response object containing the rendered HTML for the contact page.
     * @throws \Exception
     */

    /**
     * Displays the public contact page.
     */
    public function contact(Request $request): Response
    {
        return $this->html();
    }

    /**
     * Keeps the previous catalog URL working after moving the catalog to GameController.
     */
    public function catalog(Request $request): Response
    {
        return $this->redirect($this->url('game.index'));
    }

    /**
     * Keeps the previous collection URL working after moving it to CollectionController.
     *
     * @return Response Redirect response to the current collection route.
     */
    public function collection(Request $request): Response
    {
        return $this->redirect($this->url('collection.index'));
    }

    public function profile(Request $request): Response
    {
        return $this->html();
    }
}
