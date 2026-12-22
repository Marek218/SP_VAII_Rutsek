<?php

namespace App\Controllers;

use App\Models\Developer;
use App\Models\Game;
use Exception;
use Framework\Core\BaseController;
use Framework\Http\Request;
use Framework\Http\Responses\Response;

/**
 * Class AdminController
 *
 * This controller manages admin-related actions within the application.It extends the base controller functionality
 * provided by BaseController.
 *
 * @package App\Controllers
 */
class AdminController extends BaseController
{
    /**
     * Authorizes actions in this controller.
     *
     * Only users with the administrator role may access this controller.
     *
     * @param string $action The name of the action to authorize.
     * @return bool Whether the current user is an administrator.
     */
    public function authorize(Request $request, string $action): bool
    {
        return $this->user->isLoggedIn();
    }

    /**
     * Displays the index page of the admin panel.
     *
     * This action requires authorization. It returns an HTML response for the admin dashboard or main page.
     *
     * @return Response Returns a response object containing the rendered HTML.
     */

    public function index(Request $request): Response
    {
        return $this->html();
    }

    /**
     * @throws Exception
     */
    public function games(Request $request): Response
    {
        return $this->html(['games' => Game::getAll(), 'developers' => Developer::getAll()]);
    }

    /**
     * @throws Exception
     */
    public function developers(Request $request): Response
    {
        return $this->html(['developers' => Developer::getAll()]);
    }

}
