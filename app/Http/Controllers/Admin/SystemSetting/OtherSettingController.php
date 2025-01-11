<?php

namespace App\Http\Controllers\Admin\SystemSetting;

use App\Enums\SystemSettingEnum;
use App\Http\Controllers\Controller;
use App\Http\Requests\Admin\SystemSetting\OtherSettingRequest;
use App\Services\SystemSettingService;
use Exception;
use Illuminate\Http\RedirectResponse;
use Illuminate\View\View;

class OtherSettingController extends Controller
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
        return view('admin.system-settings.others')
            ->with('otherSettings', $this->service->allWhereIn('key', SystemSettingEnum::otherSettings()));
    }

    /**
     * Update Settings
     *
     * @param OtherSettingRequest $request
     * @return RedirectResponse
     * @throws Exception
     */
    public function update(OtherSettingRequest $request): RedirectResponse
    {
        $this->service->updateOtherSettings($request->validated());

        return redirect()->back()->with('success', 'Settings updated successfully.');
    }
}
