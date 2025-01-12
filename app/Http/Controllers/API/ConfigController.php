<?php

namespace App\Http\Controllers\API;

use App\Enums\SystemSettingEnum;
use App\Http\Controllers\Controller;
use App\Services\SystemSettingService;
use App\Trait\TransformData;
use Illuminate\Http\JsonResponse;

class ConfigController extends Controller
{
    use TransformData;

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
     * Config
     *
     * @unauthenticated
     * @return JsonResponse
     */
    public function index(): JsonResponse
    {
        $dbConfigs = $this->service->all();
        $configs = [];
        foreach (SystemSettingEnum::cases() as $case) {
            $config = $dbConfigs->where('key', $case)->first();
            if (SystemSettingEnum::APPLE_LOGIN_CONFIG === $case || SystemSettingEnum::PLAY_STORE_CONFIG === $case || SystemSettingEnum::APP_STORE_CONFIG === $case) {
                $value = json_decode($config?->value);
                if(isset($value->min_version)) {
                    $value->min_version = (double)$value->min_version;
                }
            } elseif (SystemSettingEnum::COMPANY_LOGO === $case) {
                $value = $config?->company_logo_url;
            } elseif (SystemSettingEnum::MAINTENANCE_MODE === $case) {
                $value = (bool)$config?->value;
            } else {
                $value = $config?->value ?? $case->name;
            }
            $configs[$case->value] = $value;
        }
        return $this->returnJsonResponse(
            data: ['data' => $configs]
        );
    }
}
