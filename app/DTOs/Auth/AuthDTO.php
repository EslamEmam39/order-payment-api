<?php

namespace App\DTOs\Auth;

use App\Models\User;

readonly class AuthDTO
{
    public function __construct(
        public User $user,
        public string $accessToken,
        public string $tokenType,
        public int $expiresIn,
    ) {}
}
