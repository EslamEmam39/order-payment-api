<?php

namespace App\Actions\Auth;

use App\Services\AuthService;

class LogoutAction
{
    public function __construct(
        private readonly AuthService $service
    ) {}

    public function execute(): void
    {
        $this->service->logout();
    }
}
