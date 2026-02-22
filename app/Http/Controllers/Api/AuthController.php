<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Services\AuthService;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;

/**
 * JWT login and token validation.
 */
class AuthController extends Controller
{
    public function __construct(
        private AuthService $authService
    ) {}

    /**
     * POST /api/auth/login – username + password, returns JWT and user (with role).
     */
    public function login(Request $request): JsonResponse
    {
        $validated = $request->validate([
            'username' => 'required|string',
            'password' => 'required|string',
        ]);

        $result = $this->authService->attemptLogin(
            $validated['username'],
            $validated['password']
        );

        if (!$result) {
            return response()->json([
                'success' => false,
                'message' => 'Invalid credentials',
            ], 401);
        }

        $user = $result['user'];
        return response()->json([
            'success' => true,
            'message' => 'Login successful',
            'token' => $result['token'],
            'user' => [
                'id' => $user->ID,
                'email' => $user->user_email,
                'username' => $user->user_login,
                'display_name' => $user->display_name,
                'role' => $user->primary_role,
                'roles' => $user->roles,
            ],
        ], 200);
    }

    /**
     * POST /api/auth/validate-token – validate Bearer token.
     */
    public function validateToken(Request $request): JsonResponse
    {
        $token = $request->bearerToken();
        if (!$token) {
            return response()->json(['success' => false, 'message' => 'Token not provided'], 401);
        }

        $payload = $this->authService->validateToken($token);
        if (!$payload) {
            return response()->json(['success' => false, 'message' => 'Invalid or expired token'], 401);
        }

        $data = $this->authService->userFromToken($token);
        if (!$data) {
            return response()->json(['success' => false, 'message' => 'User not found'], 401);
        }

        $user = $data['user'];
        return response()->json([
            'success' => true,
            'message' => 'Token is valid',
            'user' => [
                'id' => $user->ID,
                'email' => $user->user_email,
                'username' => $user->user_login,
                'display_name' => $user->display_name,
                'role' => $data['role'],
            ],
        ], 200);
    }

    /**
     * GET /api/auth/me – current user from Bearer token.
     */
    public function me(Request $request): JsonResponse
    {
        $token = $request->bearerToken();
        $data = $this->authService->userFromToken($token);
        if (!$data) {
            return response()->json(['success' => false, 'message' => 'Unauthorized'], 401);
        }

        $user = $data['user'];
        return response()->json([
            'success' => true,
            'user' => [
                'id' => $user->ID,
                'email' => $user->user_email,
                'username' => $user->user_login,
                'display_name' => $user->display_name,
                'role' => $data['role'],
                'roles' => $user->roles,
            ],
        ], 200);
    }
}
