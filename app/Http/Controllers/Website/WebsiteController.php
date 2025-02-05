<?php

namespace App\Http\Controllers\Website;

use App\Enums\SystemSettingEnum;
use App\Http\Controllers\Controller;
use App\Services\SystemSettingService;

class WebsiteController extends Controller
{
    /**
     * @var SystemSettingService $systemSettingService
     */
    private SystemSettingService $systemSettingService;
    /**
     * @var \Illuminate\Database\Eloquent\Collection $baseSettings
     */
    private \Illuminate\Database\Eloquent\Collection $baseSettings;

    public function __construct(SystemSettingService $systemSettingService)
    {
        $this->systemSettingService = $systemSettingService;
        $settingsList = [
            SystemSettingEnum::COMPANY_LOGO->value,
            SystemSettingEnum::COMPANY_NAME->value,
            SystemSettingEnum::COMPANY_ADDRESS->value,
            SystemSettingEnum::COMPANY_PHONE->value,
            SystemSettingEnum::COMPANY_EMAIL->value,
        ];
        $this->baseSettings = $this->systemSettingService->allWhereIn('key', $settingsList);
    }

    public function home()
    {
        return view('website.home')->with('baseSettings', $this->baseSettings);
    }

    public function about()
    {
        $about = $this->systemSettingService->firstWhere([['key', '=', SystemSettingEnum::ABOUT_US->value]]);
        return view('website.about')
            ->with('baseSettings', $this->baseSettings)
            ->with('about', $about);
    }

    public function privacyPolicy()
    {
        $privacyPolicy = $this->systemSettingService->firstWhere([['key', '=', SystemSettingEnum::PRIVACY_POLICY->value]]);
        return view('website.privacy-policy')
            ->with('baseSettings', $this->baseSettings)
            ->with('privacyPolicy', $privacyPolicy);
    }

    public function termsAndConditions()
    {
        $termsAndConditions = $this->systemSettingService->firstWhere([['key', '=', SystemSettingEnum::TERMS_AND_CONDITIONS->value]]);
        return view('website.terms-and-conditions')
            ->with('baseSettings', $this->baseSettings)
            ->with('termsAndConditions', $termsAndConditions);
    }

    public function contact()
    {
        return view('website.contact')->with('baseSettings', $this->baseSettings);
    }

    public function contactSubmit()
    {
        return response("OK");
    }
}
