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
        return $this->html();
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
        ]);
    }

    public function profile(Request $request): Response
    {
        return $this->html();
    }
}
