<?php

namespace App\Http\Controllers\Admin;

use App\Enums\RolesEnum;
use App\Enums\User\UserTypeEnum;
use App\Http\Controllers\Controller;
use App\Services\UserService;
use Illuminate\Contracts\View\View;

class DashboardController extends Controller
{
    /**
     * @var UserService $userService
     */
    private UserService $userService;

    /**
     * Constructor
     *
     * @param UserService $userService
     */
    public function __construct(UserService $userService)
    {
        $this->userService = $userService;
    }

    /**
     * Show the application dashboard.
     * @return View
     */
    public function index(): View
    {
        $counters = [
            'customers' => $this->userService->allWhere([['user_type', '=', UserTypeEnum::CUSTOMER->value]])->count(),
            'freelancer' => $this->userService->allWhere([['user_type', '=', UserTypeEnum::FREELANCER->value]])->count()
        ];
        return view('admin.dashboard')->with('counters', $counters);
    }
}
