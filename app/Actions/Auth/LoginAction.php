<?php

namespace App\Actions\Auth;

use App\DTOs\Auth\AuthDTO;
use App\DTOs\Auth\LoginDTO;
use App\Services\AuthService;

class LoginAction
{
    public function __construct(
        private readonly AuthService $service
    ) {}

    public function execute(LoginDTO $dto): AuthDTO
    {
        return $this->service->login($dto);
    }
}
