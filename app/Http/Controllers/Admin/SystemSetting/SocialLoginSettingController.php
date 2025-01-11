<?php

namespace App\Http\Controllers\Admin\SystemSetting;

use App\Enums\SystemSettingEnum;
use App\Http\Controllers\Controller;
use App\Http\Requests\Admin\SystemSetting\SocialLoginSettingRequest;
use App\Services\SystemSettingService;
use Exception;
use Illuminate\Http\RedirectResponse;
use Illuminate\View\View;

class SocialLoginSettingController extends Controller
{
    /**
     * @var SystemSettingService $service
     */
    private SystemSettingService $service;

    /**
     * Constructor
     *
     * @param SystemSettingService $service
     */
    public function __construct(SystemSettingService $service)
    {
        $this->service = $service;
    }

    /**
     * Display Setting Page.
     *
     * @return View
     */
    public function index(): View
    {
        return view('admin.system-settings.social-login')
            ->with('socialLoginSettings', $this->service->allWhereIn('key', SystemSettingEnum::socialLogin()));
    }

    /**
     * Update Social login Settings
     *
     * @param SocialLoginSettingRequest $request
     * @return RedirectResponse
     * @throws Exception
     */
    public function update(SocialLoginSettingRequest $request): RedirectResponse
    {
        $this->service->updateSocialLoginConfig($request->validated());

        return redirect()->back()->with('success', 'Social Login Config updated successfully.');
    }
}
