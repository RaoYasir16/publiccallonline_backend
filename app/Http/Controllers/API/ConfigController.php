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
            $value = $dbConfigs->where('key', $case)->first()?->value ?? $case->name;
            if (SystemSettingEnum::APPLE_LOGIN_CONFIG === $case || SystemSettingEnum::PLAY_STORE_CONFIG === $case || SystemSettingEnum::APP_STORE_CONFIG === $case) {
                $value = json_decode($value);
            }
            $configs[$case->value] = $value;
        }
        return $this->returnJsonResponse(
            data: ['data' => $configs]
        );
    }
}
