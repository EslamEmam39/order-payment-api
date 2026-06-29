<?php

namespace App\Actions\Auth;

use App\DTOs\Auth\AuthDTO;
use App\Services\AuthService;

class RefreshTokenAction
{
    public function __construct(
        private readonly AuthService $service
    ) {}

    public function execute(): AuthDTO
    {
        return $this->service->refresh();
    }
}
