<?php

namespace App\Http\Controllers\Api\V1;

use App\Enums\UserRole;
use App\Http\Controllers\Controller;
use App\Models\AgencyProfile;
use App\Models\TravelerProfile;
use App\Models\User;
use App\Services\Auth\JwtService;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Str;
use Illuminate\Validation\Rule;
use Illuminate\Validation\ValidationException;
use OpenApi\Attributes as OA;

class AuthController extends Controller
{
    public function __construct(
        private readonly JwtService $jwt,
    ) {}

    /**
     * Register a new account and issue a JWT.
     *
     * @unauthenticated
     */
    #[OA\Post(
        path: '/v1/auth/register',
        operationId: 'auth.register',
        tags: ['Auth'],
        security: [],
        requestBody: new OA\RequestBody(
            required: true,
            content: new OA\JsonContent(
                required: ['first_name', 'last_name', 'email', 'password', 'password_confirmation'],
                properties: [
                    new OA\Property(property: 'first_name', type: 'string', maxLength: 255),
                    new OA\Property(property: 'last_name', type: 'string', maxLength: 255),
                    new OA\Property(property: 'email', type: 'string', format: 'email', maxLength: 255),
                    new OA\Property(property: 'password', type: 'string', minLength: 8),
                    new OA\Property(property: 'password_confirmation', type: 'string', minLength: 8),
                    new OA\Property(property: 'device_name', type: 'string', nullable: true, maxLength: 100),
                    new OA\Property(property: 'role', type: 'string', nullable: true, enum: ['traveler', 'travel_agency']),
                    new OA\Property(property: 'agency_name', type: 'string', nullable: true, maxLength: 255),
                ],
                type: 'object'
            )
        ),
        responses: [
            new OA\Response(response: 201, description: 'Registration succeeded', content: new OA\JsonContent(ref: '#/components/schemas/AuthTokenResponse')),
            new OA\Response(response: 422, description: 'Validation error'),
        ]
    )]
    public function register(Request $request): JsonResponse
    {
        $validated = $request->validate([
            'first_name' => ['required', 'string', 'max:255'],
            'last_name' => ['required', 'string', 'max:255'],
            'email' => ['required', 'string', 'email', 'max:255', Rule::unique(User::class, 'email')],
            'password' => ['required', 'string', 'min:8', 'confirmed'],
            'device_name' => ['nullable', 'string', 'max:100'],
            'role' => ['nullable', Rule::in([UserRole::Traveler->value, UserRole::TravelAgency->value])],
            'agency_name' => ['nullable', 'string', 'max:255', 'required_if:role,'.UserRole::TravelAgency->value],
        ]);

        $role = $validated['role'] ?? UserRole::Traveler->value;

        $user = User::create([
            'name' => trim($validated['first_name'].' '.$validated['last_name']),
            'first_name' => $validated['first_name'],
            'last_name' => $validated['last_name'],
            'email' => $validated['email'],
            'password' => Hash::make($validated['password']),
            'role' => $role,
        ]);

        if ($role === UserRole::Traveler->value) {
            TravelerProfile::create([
                'user_id' => $user->id,
                'questionnaire_answers' => [],
            ]);
        }

        if ($role === UserRole::TravelAgency->value) {
            AgencyProfile::create([
                'user_id' => $user->id,
                'agency_name' => $validated['agency_name'],
                'slug' => Str::slug($validated['agency_name']).'-'.$user->id,
                'verification_status' => 'draft',
            ]);
        }

        $issuedToken = $this->jwt->issueToken($user, [
            'role' => $user->role->value,
        ]);

        return response()->json([
            'message' => 'Registration successful.',
            'token' => $issuedToken['token'],
            'token_type' => 'Bearer',
            'expires_in' => $issuedToken['expires_in'],
            'user' => $user,
        ], 201);
    }

    /**
     * Authenticate user and issue a JWT.
     *
     * @throws ValidationException
     *
     * @unauthenticated
     */
    #[OA\Post(
        path: '/v1/auth/login',
        operationId: 'auth.login',
        tags: ['Auth'],
        security: [],
        requestBody: new OA\RequestBody(
            required: true,
            content: new OA\JsonContent(
                required: ['email', 'password'],
                properties: [
                    new OA\Property(property: 'email', type: 'string', format: 'email'),
                    new OA\Property(property: 'password', type: 'string'),
                    new OA\Property(property: 'device_name', type: 'string', nullable: true, maxLength: 100),
                ],
                type: 'object'
            )
        ),
        responses: [
            new OA\Response(response: 200, description: 'Login succeeded', content: new OA\JsonContent(ref: '#/components/schemas/AuthTokenResponse')),
            new OA\Response(response: 403, description: 'Inactive account', content: new OA\JsonContent(ref: '#/components/schemas/MessageResponse')),
            new OA\Response(response: 422, description: 'Validation error'),
        ]
    )]
    public function login(Request $request): JsonResponse
    {
        $validated = $request->validate([
            'email' => ['required', 'string', 'email'],
            'password' => ['required', 'string'],
            'device_name' => ['nullable', 'string', 'max:100'],
        ]);

        $user = User::query()->where('email', $validated['email'])->first();

        if (! $user || ! Hash::check($validated['password'], $user->password)) {
            throw ValidationException::withMessages([
                'email' => ['Invalid credentials.'],
            ]);
        }

        if ($user->account_status !== 'active') {
            return response()->json([
                'message' => 'Your account is not active.',
            ], 403);
        }

        $issuedToken = $this->jwt->issueToken($user, [
            'role' => $user->role->value,
        ]);

        return response()->json([
            'message' => 'Login successful.',
            'token' => $issuedToken['token'],
            'token_type' => 'Bearer',
            'expires_in' => $issuedToken['expires_in'],
            'user' => $user,
        ]);
    }

    /**
     * Return currently authenticated user.
     */
    #[OA\Get(
        path: '/v1/auth/me',
        operationId: 'auth.me',
        tags: ['Auth'],
        security: [['bearerAuth' => []]],
        responses: [
            new OA\Response(response: 200, description: 'Current user', content: new OA\JsonContent(ref: '#/components/schemas/AuthUserResponse')),
            new OA\Response(response: 401, description: 'Unauthenticated', content: new OA\JsonContent(ref: '#/components/schemas/MessageResponse')),
        ]
    )]
    public function me(Request $request): JsonResponse
    {
        return response()->json([
            'user' => $request->user(),
        ]);
    }

    /**
     * Logout the user and invalidate the current JWT.
     */
    #[OA\Post(
        path: '/v1/auth/logout',
        operationId: 'auth.logout',
        tags: ['Auth'],
        security: [['bearerAuth' => []]],
        responses: [
            new OA\Response(response: 200, description: 'Logout succeeded', content: new OA\JsonContent(ref: '#/components/schemas/MessageResponse')),
            new OA\Response(response: 401, description: 'Unauthenticated', content: new OA\JsonContent(ref: '#/components/schemas/MessageResponse')),
        ]
    )]
    public function logout(Request $request): JsonResponse
    {
        $token = (string) $request->attributes->get('jwt_token', '');

        $this->jwt->invalidate($token);

        return response()->json([
            'message' => 'Logged out successfully.',
        ]);
    }

    /**
     * Refresh the current JWT.
     */
    #[OA\Post(
        path: '/v1/auth/refresh',
        operationId: 'auth.refresh',
        tags: ['Auth'],
        security: [['bearerAuth' => []]],
        responses: [
            new OA\Response(
                response: 200,
                description: 'Token refreshed',
                content: new OA\JsonContent(
                    required: ['message', 'token', 'token_type', 'expires_in'],
                    properties: [
                        new OA\Property(property: 'message', type: 'string'),
                        new OA\Property(property: 'token', type: 'string'),
                        new OA\Property(property: 'token_type', type: 'string', example: 'Bearer'),
                        new OA\Property(property: 'expires_in', type: 'integer', example: 3600),
                    ],
                    type: 'object'
                )
            ),
            new OA\Response(response: 401, description: 'Unauthenticated', content: new OA\JsonContent(ref: '#/components/schemas/MessageResponse')),
        ]
    )]
    public function refresh(Request $request): JsonResponse
    {
        $token = (string) $request->attributes->get('jwt_token', '');
        $user = $request->user();
        $issuedToken = $this->jwt->refresh($token, $user, [
            'role' => $user->role->value,
        ]);

        return response()->json([
            'message' => 'Token refreshed successfully.',
            'token' => $issuedToken['token'],
            'token_type' => 'Bearer',
            'expires_in' => $issuedToken['expires_in'],
        ]);
    }
}
