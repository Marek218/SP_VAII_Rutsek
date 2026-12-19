<?php

namespace App\Controllers;

use App\Models\Collection;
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
     */
    public function index(Request $request): Response
    {
        $games = $this->user->isLoggedIn()
            ? Collection::getGamesForUser((int)$this->user->getId())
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
            if (isset($statusCounts[$game['status']])) {
                $statusCounts[$game['status']]++;
            }
        }

        $totalGames = count($games);
        $percentage = array_fill_keys(array_keys($statusLabels), 0);
        foreach ($statusLabels as $status => $label) {
            $percentage[$status] = $totalGames === 0 ? 0 : $statusCounts[$status] / $totalGames * 100;
        }
        $playingGames = array_values(array_filter(
            $games,
            static fn(array $game): bool => $game['status'] === 'playing'
        ));
        $plannedGames = array_values(array_filter(
            $games,
            static fn(array $game): bool => $game['status'] === 'plan_to_play'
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
     */
    public function contact(Request $request): Response
    {
        return $this->html();
    }

    public function catalog(Request $request): Response
    {
        return $this->html([
            'games' => \App\Models\Game::getAll(orderBy: 'name ASC'),
        ]);
    }

    public function collection(Request $request): Response
    {
        return $this->html([
            'games' => Collection::getGamesForUser($this->user->getId()),
            'added' => $request->value('added') === '1',
            'alreadyAdded' => $request->value('alreadyAdded') === '1',
            'updated' => $request->value('updated') === '1',
        ]);
    }

    public function profile(Request $request): Response
    {
        return $this->html();
    }
}
