<?php

namespace App\Services;

use App\DTOs\Auth\AuthDTO;
use App\DTOs\Auth\LoginDTO;
use App\DTOs\Auth\RegisterDTO;
use App\Exceptions\InvalidCredentialsException;
use App\Models\User;
use Illuminate\Support\Facades\Hash;
use PHPOpenSourceSaver\JWTAuth\JWTGuard;

class AuthService
{
    private const GUARD = 'api';

    public function register(RegisterDTO $dto): AuthDTO
    {

        $user = User::query()->create([
            'name' => $dto->name,
            'email' => $dto->email,
            'password' => Hash::make($dto->password),
        ]);

        $token = $this->guard()->login($user);

        return $this->buildResponse($user, $token);
    }

    public function login(LoginDTO $dto): AuthDTO
    {
        $credentials = [
            'email' => $dto->email,
            'password' => $dto->password,
        ];

        if (! $token = $this->guard()->attempt($credentials)) {
            throw new InvalidCredentialsException;
        }

        return $this->buildResponse(
            $this->guard()->user(),
            $token
        );
    }

    public function me(): User
    {
        return $this->guard()->user();
    }

    public function refresh(): AuthDTO
    {
        $token = $this->guard()->refresh();

        return $this->buildResponse(
            $this->guard()->user(),
            $token
        );
    }

    public function logout(): void
    {
        $this->guard()->logout();
    }

    private function guard(): JWTGuard
    {

        return auth(self::GUARD);
    }

    private function buildResponse(User $user, string $token): AuthDTO
    {
        return new AuthDTO(
            user: $user,
            accessToken: $token,
            tokenType: 'Bearer',
            expiresIn: $this->guard()->factory()->getTTL() * 60,
        );
    }
}
