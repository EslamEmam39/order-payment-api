<?php

namespace App\Actions\Auth;

use App\DTOs\Auth\AuthDTO;
use App\DTOs\Auth\RegisterDTO;
use App\Services\AuthService;

class RegisterAction
{
    public function __construct(
        private readonly AuthService $service
    ) {}

    public function execute(RegisterDTO $dto): AuthDTO
    {
        return $this->service->register($dto);
    }
}
