<?php

namespace App\Http\Controllers\API\Auth;

use App\Http\Controllers\Controller;
use App\Http\Requests\API\Auth\ForgotPasswordRequest;
use App\Http\Requests\API\Auth\ResetPasswordRequest;
use App\Http\Requests\API\Auth\VerifyForgotPasswordOtpRequest;
use App\Services\UserService;
use Exception;
use Illuminate\Http\JsonResponse;

class PasswordResetController extends Controller
{
    /**
     * @var UserService $userService
     */
    private UserService $userService;

    /**
     * @param UserService $userService
     */
    public function __construct(UserService $userService)
    {
        $this->userService = $userService;
    }

    /**
     * Forgot Password
     *
     * @param ForgotPasswordRequest $request
     * @return JsonResponse
     */
    public function forgotPassword(ForgotPasswordRequest $request): JsonResponse
    {
        $this->userService->forgotPassword($request->validated());

        return $this->returnJsonResponse("OTP sent to your email.");
    }

    /**
     * Verify Token
     *
     * @param VerifyForgotPasswordOtpRequest $request
     * @return JsonResponse
     */
    public function verifyToken(VerifyForgotPasswordOtpRequest $request): JsonResponse
    {
        $this->userService->verifyToken($request->validated());

        return $this->returnJsonResponse("OTP verified successfully.", $request->validated());
    }

    /**
     * Reset Password
     *
     * @param ResetPasswordRequest $request
     * @return JsonResponse
     * @throws Exception
     */
    public function resetPassword(ResetPasswordRequest $request): JsonResponse
    {
        $this->userService->resetPassword($request->validated());


        return $this->returnJsonResponse("Password reset successfully.");
    }
}
