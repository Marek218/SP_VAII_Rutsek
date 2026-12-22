<?php

namespace App\Auth;

use Framework\Core\IIdentity;

readonly class UserIdentity implements IIdentity
{
    public function __construct(
        private int    $id,
        private string $name,
        private string $role = 'user'
    ) {
    }

    public function getId(): int
    {
        return $this->id;
    }

    public function getName(): string
    {
        return $this->name;
    }

    public function getRole(): string
    {
        return $this->role;
    }
}
