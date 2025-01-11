<?php

namespace App\Http\Controllers\Admin\SystemSetting;

use App\Enums\SystemSettingEnum;
use App\Http\Controllers\Controller;
use App\Http\Requests\Admin\SystemSetting\AppsSettingRequest;
use App\Services\SystemSettingService;
use Exception;
use Illuminate\Http\RedirectResponse;
use Illuminate\View\View;

class AppSettingController extends Controller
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
        return view('admin.system-settings.apps')
            ->with('appsSettings', $this->service->allWhereIn('key', SystemSettingEnum::appsSettings()));
    }

    /**
     * Update Apps Settings
     *
     * @param AppsSettingRequest $request
     * @return RedirectResponse
     * @throws Exception
     */
    public function update(AppsSettingRequest $request): RedirectResponse
    {
        $this->service->updateAppsSettings($request->validated());

        return redirect()->back()->with('success', 'Apps settings updated successfully.');
    }
}
