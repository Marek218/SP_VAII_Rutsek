<?php

namespace App\Controllers;

use App\Configuration;
use App\Models\User;
use Exception;
use Framework\Core\BaseController;
use Framework\Http\Request;
use Framework\Http\Responses\Response;

/**
 * Class AuthController
 *
 * This controller handles authentication actions such as login, logout, and redirection to the login page. It manages
 * user sessions and interactions with the authentication system.
 *
 * @package App\Controllers
 */
class AuthController extends BaseController
{
    /**
     * Redirects to the login page.
     *
     * This action serves as the default landing point for the authentication section of the application, directing
     * users to the login URL specified in the configuration.
     *
     * @return Response The response object for the redirection to the login page.
     */
    public function index(Request $request): Response
    {
        return $this->redirect(Configuration::LOGIN_URL);
    }

    /**
     * Authenticates a user and processes the login request.
     *
     * This action handles user login attempts. If the login form is submitted, it attempts to authenticate the user
     * with the provided credentials. Upon successful login, the user is redirected to their collection.
     * If authentication fails, an error message is displayed on the login page.
     *
     * @return Response The response object which can either redirect on success or render the login view with
     *                  an error message on failure.
     * @throws Exception If the parameter for the URL generator is invalid throws an exception.
     */
    public function login(Request $request): Response
    {
        if ($this->user->isLoggedIn()) {
            return $this->redirect($this->url(
                $this->user->getRole() === 'admin' ? 'admin.index' : 'collection.index'
            ));
        }

        $logged = null;
        if ($request->isPost() && $request->hasValue('submit')) {
            $username = $request->value('username');
            $password = $request->value('password');
            $logged = $this->app->getAuthenticator()->login(
                is_string($username) ? trim($username) : '',
                is_string($password) ? $password : ''
            );
            if ($logged) {
                return $this->redirect($this->url(
                    $this->app->getAppUser()->getRole() === 'admin' ? 'admin.index' : 'collection.index'
                ));
            }
        }

        $message = $logged === false ? 'Nesprávne používateľské meno alebo heslo.' : null;
        return $this->html(compact("message"));
    }

    /**
     * @throws \Throwable
     */
    public function register(Request $request): Response
    {
        if ($this->user->isLoggedIn()) {
            return $this->redirect($this->url('collection.index'));
        }

        $message = null;
        if ($request->isPost() && $request->hasValue('submit')) {
            $username = $request->value('username');
            $email = $request->value('email');
            $password = $request->value('password');
            $passwordConfirmation = $request->value('password_confirmation');

            $username = is_string($username) ? trim($username) : '';
            $email = is_string($email) ? trim($email) : '';
            $password = is_string($password) ? $password : '';
            $passwordConfirmation = is_string($passwordConfirmation) ? $passwordConfirmation : '';

            if (!preg_match('/^[A-Za-z0-9_-]{3,32}$/D', $username)) {
                $message = 'Používateľské meno musí mať 3 až 32 znakov a môže obsahovať písmená, čísla, _ a -.';
            } elseif (!filter_var($email, FILTER_VALIDATE_EMAIL) || strlen($email) > 255) {
                $message = 'Zadaj platnú e-mailovú adresu (najviac 255 znakov).';
            } elseif (strlen($password) < 8 || strlen($password) > 72) {
                $message = 'Heslo musí mať aspoň 8 znakov a najviac 72 bajtov.';
            } elseif ($password !== $passwordConfirmation) {
                $message = 'Zadané heslá sa nezhodujú.';
            } elseif (!User::create($username, $email, $password)) {
                $message = 'Používateľské meno alebo e-mail už niekto používa.';
            } else {
                if (!$this->app->getAuthenticator()->login($username, $password)) {
                    throw new \RuntimeException('Nový účet sa nepodarilo automaticky prihlásiť.');
                }
                return $this->redirect($this->url('collection.index'));
            }
        }

        return $this->html(compact('message'));
    }

    /**
     * Logs out the current user.
     *
     * This action terminates the user's session and redirects them to a view. It effectively clears any authentication
     * tokens or session data associated with the user.
     *
     * @param Request $request
     * @return Response The response object that renders the logout view.
     */
    public function logout(Request $request): Response
    {
        $this->app->getAuthenticator()->logout();
        return $this->html();
    }
}
