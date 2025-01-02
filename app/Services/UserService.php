<?php

namespace App\Services;

use App\Repositories\UserRepository;
use Illuminate\Auth\AuthenticationException;
use Illuminate\Support\Facades\Auth;

class UserService extends BaseService
{
    /**
     * Constructor
     *
     * @param UserRepository $baseRepository
     */
    public function __construct(UserRepository $baseRepository)
    {
        parent::__construct($baseRepository);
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
     * @param $data
     * @return mixed
     * @throws AuthenticationException
     */
    public function attemptLogin($data): mixed
    {
        if ( ! Auth::attempt($data)) {
            throw new AuthenticationException('Login Failed, Email or Password is incorrect');
        }

        $user = $this->firstWhere([
            ['email', '=', $data['email']],
        ]);

        // Revoke old tokens
        $user->tokens()->delete();

        activity()->causedBy($user)->log('Logged In');

        return $user->createToken('default')->plainTextToken;
    }
}
