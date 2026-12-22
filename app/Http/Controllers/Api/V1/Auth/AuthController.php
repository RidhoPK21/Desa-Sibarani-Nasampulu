<?php

namespace App\Http\Controllers\Api\V1\Auth;

use App\Http\Controllers\Api\V1\ApiController;
use App\Http\Requests\Api\V1\Auth\ChangePasswordRequest;
use App\Http\Requests\Api\V1\Auth\LoginRequest;
use App\Http\Requests\Api\V1\Auth\UpdateProfileRequest;
use App\Http\Resources\Api\V1\UserResource;
use App\OpenApi\Attributes\ErrorResponse;
use App\OpenApi\Attributes\RequestForm;
use App\OpenApi\Attributes\SuccessResponse;
use App\Services\Auth\AuthService;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use OpenApi\Attributes as OA;

class AuthController extends ApiController
{
    public function __construct(private readonly AuthService $service) {}

    #[OA\Post(path: '/api/v1/auth/login', summary: 'Login dan dapatkan Bearer token', description: 'Rate limit: 5x/menit per akun+IP dan 20x/menit per IP.', tags: ['Auth'])]
    #[RequestForm('LoginInput')]
    #[OA\Response(response: 200, description: 'Login berhasil', content: new OA\JsonContent(example: [
        'success' => true, 'message' => 'Login berhasil',
        'data' => ['token' => '1|desa_Q2x8...', 'token_type' => 'Bearer', 'expires_at' => '2026-12-22T16:00:00+07:00', 'user' => ['id' => '9d7b1c2e-1111-4a8f-9b1a-000000000001', 'name' => 'Super Admin', 'username' => 'superadmin', 'email' => 'superadmin@sibaraninasampulu.desa.id', 'is_active' => true, 'roles' => ['super-admin'], 'permissions' => ['berita.view'], 'last_login_at' => '2026-12-22T08:00:00+07:00', 'created_at' => '2026-12-01T08:00:00+07:00']],
        'meta' => null, 'error_id' => null, 'errors' => null,
    ]))]
    #[ErrorResponse(403)]
    #[ErrorResponse(422)]
    #[ErrorResponse(429)]
    public function login(LoginRequest $request): JsonResponse
    {
        $result = $this->service->login($request->validated('login'), $request->validated('password'), $request->validated('device_name'), (string) $request->ip());
        $result['user']->load('roles');

        return $this->successResponse([
            'token' => $result['token'],
            'token_type' => 'Bearer',
            'expires_at' => $result['expires_at']?->toIso8601String(),
            'user' => (new UserResource($result['user']))->withPermissions()->resolve($request),
        ], 'Login berhasil');
    }

    #[OA\Get(path: '/api/v1/auth/me', summary: 'Profil akun yang sedang login beserta roles & permissions', security: [['bearerAuth' => []]], tags: ['Auth'])]
    #[SuccessResponse(schema: 'User')]
    #[ErrorResponse(401)]
    public function me(Request $request): JsonResponse
    {
        return $this->successResponse((new UserResource($request->user()->load('roles')))->withPermissions());
    }

    #[OA\Put(path: '/api/v1/auth/profile', summary: 'Ubah nama & email sendiri', security: [['bearerAuth' => []]], tags: ['Auth'])]
    #[RequestForm('UpdateProfileInput')]
    #[SuccessResponse(schema: 'User', message: 'Profil berhasil diperbarui')]
    #[ErrorResponse(401)]
    #[ErrorResponse(422)]
    public function updateProfile(UpdateProfileRequest $request): JsonResponse
    {
        $user = $request->user();
        $user->update(['name' => $request->validated('name'), 'email' => mb_strtolower($request->validated('email'))]);

        return $this->successResponse(new UserResource($user->load('roles')), 'Profil berhasil diperbarui');
    }

    #[OA\Put(path: '/api/v1/auth/password', summary: 'Ganti password (token di perangkat lain dicabut)', security: [['bearerAuth' => []]], tags: ['Auth'])]
    #[RequestForm('ChangePasswordInput')]
    #[SuccessResponse(message: 'Password berhasil diganti')]
    #[ErrorResponse(401)]
    #[ErrorResponse(422)]
    public function changePassword(ChangePasswordRequest $request): JsonResponse
    {
        $this->service->changePassword($request->user(), $request->validated('password'));

        return $this->successResponse(null, 'Password berhasil diganti');
    }

    #[OA\Post(path: '/api/v1/auth/logout', summary: 'Logout (cabut token saat ini)', security: [['bearerAuth' => []]], tags: ['Auth'])]
    #[SuccessResponse(message: 'Logout berhasil')]
    #[ErrorResponse(401)]
    public function logout(Request $request): JsonResponse
    {
        $this->service->logout($request->user());

        return $this->successResponse(null, 'Logout berhasil');
    }

    #[OA\Post(path: '/api/v1/auth/logout-all', summary: 'Logout dari semua perangkat', security: [['bearerAuth' => []]], tags: ['Auth'])]
    #[SuccessResponse(message: 'Logout dari semua perangkat berhasil')]
    #[ErrorResponse(401)]
    public function logoutAll(Request $request): JsonResponse
    {
        $this->service->logout($request->user(), true);

        return $this->successResponse(null, 'Logout dari semua perangkat berhasil');
    }
}
