<?php

namespace App\Http\Controllers\API\Auth;

use App\Enums\SystemSettingEnum;
use App\Http\Controllers\Controller;
use App\Http\Requests\API\Auth\LoginRequest;
use App\Http\Requests\API\Auth\RegisterRequest;
use App\Http\Requests\API\Auth\SocialLoginRequest;
use App\Services\SystemSettingService;
use App\Services\UserService;
use Exception;
use Firebase\JWT\JWT;
use GuzzleHttp\Client;
use GuzzleHttp\Exception\GuzzleException;
use Illuminate\Auth\AuthenticationException;
use Illuminate\Http\Client\ConnectionException;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Http;
use Illuminate\Support\Str;
use InvalidArgumentException;

class AuthController extends Controller
{
    /**
     * @var UserService $service
     */
    private UserService $service;

    /**
     * @var SystemSettingService $systemSettingService
     */
    private SystemSettingService $systemSettingService;

    /**
     * Constructor
     *
     * @param UserService $service
     * @param SystemSettingService $systemSettingService
     */
    public function __construct(UserService $service, SystemSettingService $systemSettingService)
    {
        $this->service = $service;
        $this->systemSettingService = $systemSettingService;
    }

    /**
     * Login
     *
     * @unauthenticated
     * @param LoginRequest $request
     * @return JsonResponse
     * @throws AuthenticationException
     */
    public function login(LoginRequest $request): JsonResponse
    {
        $data['token'] = $this->service->attemptLogin($request->validated());
        return $this->returnJsonResponse(
            "Login successful",
            ['data' => $data]
        );
    }

    /**
     * Social Login
     *
     * @unauthenticated
     * @throws GuzzleException
     * @throws ConnectionException
     * @throws Exception
     */
    public function socialLogin(SocialLoginRequest $request): JsonResponse
    {
        $validatedData = $request->validated();
        try {
            $client = new Client();
            if ('google' === $validatedData['medium']) {
                $response = $client->get("https://www.googleapis.com/oauth2/v3/userinfo?access_token={$validatedData['token']}");
                $data = json_decode($response->getBody(), true);
            } elseif ('apple' === $validatedData['medium']) {
                $appleLoginConfig = $this->systemSettingService->firstWhere(['key' => SystemSettingEnum::APPLE_LOGIN_CONFIG]);
                $teamId = @$appleLoginConfig['team_id'];
                $keyId = @$appleLoginConfig['key_id'];
                $sub = @$appleLoginConfig['client_id'];
                $aud = 'https://appleid.apple.com';
                $iat = strtotime('now');
                $exp = strtotime('+60days');
                $keyContent = @file_get_contents('storage/app/public/apple-login/' . @$appleLoginConfig['service_file']);
                $token = JWT::encode([
                    'iss' => $teamId,
                    'iat' => $iat,
                    'exp' => $exp,
                    'aud' => $aud,
                    'sub' => $sub,
                ], $keyContent, 'ES256', $keyId);

                $redirect_uri = $appleLoginConfig['redirect_url'] ?? 'www.example.com/apple-callback';

                $res = Http::asForm()->post('https://appleid.apple.com/auth/token', [
                    'grant_type' => 'authorization_code',
                    'code' => $validatedData['unique_id'],
                    'redirect_uri' => $redirect_uri,
                    'client_id' => $sub,
                    'client_secret' => $token,
                ]);

                $claims = explode('.', $res['id_token'])[1];
                $data = json_decode(base64_decode($claims), true);
            } else {
                throw new Exception('Unsupported medium');
            }
        } catch (Exception $e) {
            throw new Exception('Unable to process this request');
        }

        // Ensure email is present in the response
        if (empty($data['email'])) {
            throw new InvalidArgumentException('Unable to retrieve user email');
        }

        // Fetch or create the user
        $user = $this->service->firstWhere(['email' => $data['email']]);

        if ( ! $user) {
            $user = $this->service->create([
                'name' => $data['name'],
                'email' => $data['email'],
                'password' => Hash::make(Str::random(10)),
            ]);
        }
        // Generate and return token
        $responseData['token'] = $user->createToken('AuthToken')->accessToken;
        return $this->returnJsonResponse('Login successful', ['data' => $responseData]);
    }

    /**
     * Logout
     *
     *
     * @param Request $request
     * @return JsonResponse
     */
    public function logout(Request $request): JsonResponse
    {
        // Revoke all tokens
        $request->user()?->tokens()->delete();

        return $this->returnJsonResponse('Successfully Logged Out');
    }

    /**
     * Register
     * @return JsonResponse
     */
    public function register(RegisterRequest $request): JsonResponse
    {
        $validatedData = $request->validated();
        $validatedData['password'] = Hash::make($validatedData['password']);
        $this->service->create($validatedData);
        $data['token'] = $this->service->attemptLogin($request->validated());
        return $this->returnJsonResponse(
            "Registered successful",
            ['data' => $data]
        );
    }
}
