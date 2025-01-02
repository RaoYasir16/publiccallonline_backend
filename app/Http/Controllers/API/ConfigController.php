<?php

namespace App\Http\Controllers\API;

use App\Http\Controllers\Controller;
use App\Services\SystemSettingService;
use App\Trait\TransformData;
use App\Transformers\API\SystemSettingTransformer;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;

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
        return $this->returnJsonResponse(
            data:$this->transformCollection($this->service->all(), new SystemSettingTransformer())
        );
    }
}
