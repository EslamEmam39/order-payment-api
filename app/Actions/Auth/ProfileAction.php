<?php

namespace App\Actions\Auth;

use App\Models\User;
use App\Services\AuthService;

class ProfileAction
{
    public function __construct(
        private readonly AuthService $service
    ) {}

    public function execute(): User
    {
        return $this->service->me();
    }
}
