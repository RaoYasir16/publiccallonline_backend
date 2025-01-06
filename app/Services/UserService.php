<?php

namespace App\Services;

use App\Enums\SystemSettingEnum;
use App\Enums\User\UserStatus;
use App\Enums\User\UserTypeEnum;
use App\Repositories\UserRepository;
use Exception;
use Firebase\JWT\JWT;
use GuzzleHttp\Client;
use GuzzleHttp\Exception\GuzzleException;
use Illuminate\Auth\AuthenticationException;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Http\Client\ConnectionException;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Http;
use Illuminate\Support\Str;
use InvalidArgumentException;

class UserService extends BaseService
{
    /**
     * @var SystemSettingService $systemSettingService
     */
    private SystemSettingService $systemSettingService;

    /**
     * Constructor
     *
     * @param UserRepository $baseRepository
     * @param SystemSettingService $systemSettingService
     */
    public function __construct(UserRepository $baseRepository, SystemSettingService $systemSettingService)
    {
        parent::__construct($baseRepository);
        $this->systemSettingService = $systemSettingService;
    }

    /**
     * Get the count of users against given role
     *
     * @param string $role
     * @return int
     */
    public function getCount(string $role): int
    {
        return $this->repository->getCount($role);
    }

    /**
     * Attempt Login for API authentication
     *
     * @param $data
     * @return mixed
     * @throws AuthenticationException
     */
    public function attemptLogin($data): mixed
    {
        if (!Auth::attempt($data)) {
            throw new AuthenticationException('Login Failed, Email or Password is incorrect');
        }

        $user = $this->firstWhere([
            ['email', '=', $data['email']],
        ]);

        return $this->generateAuthToken($user);
    }

    /**
     * Generate Auth Token
     *
     * @param Model $user
     * @return string
     * @throws AuthenticationException
     */
    public function generateAuthToken(Model $user): string
    {
        // Revoke old tokens
        $user->tokens()->delete();
        if ($user->status != UserStatus::ACTIVE) {
            throw new AuthenticationException('Your account has been disabled, Please contact support');
        }

        activity()->causedBy($user)->log('Logged In');

        return $user->createToken('default')->plainTextToken;
    }

    /**
     * Register a new user from Social Accounts
     *
     * @param array $data
     * @return string
     * @throws GuzzleException
     * @throws ConnectionException
     * @throws Exception
     */
    public function socialLogin(array $data): string
    {
        $client = new Client();
        if ('google' === $data['medium']) {
            $response = $client->get("https://www.googleapis.com/oauth2/v3/userinfo?access_token={$data['token']}");
            $resData = json_decode($response->getBody(), true);
        } elseif ('apple' === $data['medium']) {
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
                'code' => $data['token'],
                'redirect_uri' => $redirect_uri,
                'client_id' => $sub,
                'client_secret' => $token,
            ]);

            $claims = explode('.', $res['id_token'])[1];
            $resData = json_decode(base64_decode($claims), true);
        } else {
            throw new Exception('Unsupported medium');
        }
        // Ensure email is present in the response
        if (empty($resData['email'])) {
            throw new InvalidArgumentException('Unable to retrieve user email');
        }

        // Fetch or create the user
        $user = $this->firstWhere(['email' => $resData['email']]);

        if ( ! $user) {
            $user = $this->create([
                'name' => implode('@', explode('@', $resData['email'], -1)),
                'email' => $resData['email'],
                'password' => Hash::make(Str::random(10)),
                'user_type' => UserTypeEnum::NORMAL_USER,
                'status' => UserStatus::ACTIVE,
            ]);
        }

        return $this->generateAuthToken($user);
    }
}
