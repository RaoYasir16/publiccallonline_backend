<?php

namespace App\Http\Controllers\Admin\SystemSetting;

use App\Enums\SystemSettingEnum;
use App\Http\Controllers\Controller;
use App\Http\Requests\Admin\SystemSetting\ContentSettingRequest;
use App\Services\SystemSettingService;
use Exception;
use Illuminate\Http\RedirectResponse;
use Illuminate\View\View;

class ContentSettingController extends Controller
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
        return view('admin.system-settings.content')
            ->with('contentSettings', $this->service->allWhereIn('key', SystemSettingEnum::contentSettings()));
    }

    /**
     * Update Settings
     *
     * @param ContentSettingRequest $request
     * @return RedirectResponse
     * @throws Exception
     */
    public function update(ContentSettingRequest $request): RedirectResponse
    {
        $this->service->updateContentSettings($request->validated());

        return redirect()->back()->with('success', 'Content updated successfully.');
    }
}
