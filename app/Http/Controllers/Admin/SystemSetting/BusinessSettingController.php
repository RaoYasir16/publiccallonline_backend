<?php

namespace App\Http\Controllers\Admin\SystemSetting;

use App\Enums\SystemSettingEnum;
use App\Http\Controllers\Controller;
use App\Http\Requests\Admin\SystemSetting\BusinessSettingRequest;
use App\Services\SystemSettingService;
use Exception;
use Illuminate\Http\RedirectResponse;
use Illuminate\View\View;

class BusinessSettingController extends Controller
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
     * Display a Business Setting Page.
     *
     * @return View
     */
    public function index(): View
    {
        return view('admin.system-settings.business')
            ->with('businessSettings', $this->service->allWhereIn('key', SystemSettingEnum::businessSettings()));
    }

    /**
     * Update Business Settings
     *
     * @param BusinessSettingRequest $request
     * @return RedirectResponse
     * @throws Exception
     */
    public function update(BusinessSettingRequest $request): RedirectResponse
    {
        $this->service->updateBusinessSettings($request->validated());

        return redirect()->back()->with('success', 'Business settings updated successfully.');
    }
}
