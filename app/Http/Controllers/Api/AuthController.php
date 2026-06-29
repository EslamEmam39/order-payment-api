<?php

namespace App\Http\Controllers\Api;

use App\Actions\Auth\LoginAction;
use App\Actions\Auth\LogoutAction;
use App\Actions\Auth\ProfileAction;
use App\Actions\Auth\RefreshTokenAction;
use App\Actions\Auth\RegisterAction;
use App\Http\Controllers\Controller;
use App\Http\Requests\Auth\LoginRequest;
use App\Http\Requests\Auth\RegisterRequest;
use App\Http\Resources\AuthResource;
use App\Http\Resources\UserResource;
use App\Support\ApiResponse;
use Illuminate\Http\JsonResponse;
use Symfony\Component\HttpFoundation\Response;

class AuthController extends Controller
{
    public function register(
        RegisterRequest $request,
        RegisterAction $action
    ): JsonResponse {

        return ApiResponse::success(
            data: new AuthResource(
                $action->execute($request->toDto())
            ),
            message: 'User registered successfully.',
            status: Response::HTTP_CREATED
        );
    }

    public function login(
        LoginRequest $request,
        LoginAction $action
    ): JsonResponse {

        return ApiResponse::success(
            data: new AuthResource(
                $action->execute($request->toDto())
            ),
            message: 'Login successful.'
        );
    }

    public function me(
        ProfileAction $action
    ): JsonResponse {

        return ApiResponse::success(
            data: new UserResource(
                $action->execute()
            ),
            message: 'Authenticated user fetched successfully.'
        );
    }

    public function logout(
        LogoutAction $action
    ): JsonResponse {

        $action->execute();

        return ApiResponse::success(
            message: 'Logout successful.'
        );
    }

    public function refresh(
        RefreshTokenAction $action
    ): JsonResponse {

        return ApiResponse::success(
            data: new AuthResource(
                $action->execute()
            ),
            message: 'Token refreshed successfully.'
        );
    }
}
