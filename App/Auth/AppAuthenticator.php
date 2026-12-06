<?php

namespace App\Auth;

use App\Models\User;
use Framework\Auth\SessionAuthenticator;
use Framework\Core\IIdentity;

class AppAuthenticator extends SessionAuthenticator
{
    protected function authenticate(string $username, string $password): ?IIdentity
    {
        $user = User::findByUsername($username);
        if ($user !== null && password_verify($password, $user['password_hash'])) {
            return new UserIdentity((int)$user['id'], $user['username'], $user['role']);
        }

        return null;
    }
}
