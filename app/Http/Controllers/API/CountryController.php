<?php

namespace App\Http\Controllers\API;

use App\Http\Controllers\Controller;
use App\Models\Country;
use App\Services\CityService;
use App\Services\CountryService;
use App\Trait\TransformData;
use App\Transformers\API\CityTransformer;
use App\Transformers\API\CountryTransformer;
use Illuminate\Http\JsonResponse;

class CountryController extends Controller
{
    use TransformData;

    /**
     * @var CountryService $countryService
     */
    private CountryService $countryService;

    /**
     * @var CityService $cityService
     */
    private CityService $cityService;

    /**
     * @param CountryService $countryService
     * @param CityService $cityService
     */
    public function __construct(CountryService $countryService, CityService $cityService)
    {
        $this->countryService = $countryService;
        $this->cityService = $cityService;
    }

    /**
     * Countries List
     *
     * @return JsonResponse
     */
    public function countries(): JsonResponse
    {
        return $this->returnJsonResponse(
            data: $this->transformCollection($this->countryService->all(), CountryTransformer::class)['data'] ?? [],
            onlyData: true
        );
    }

    /**
     * Cities Of Country
     *
     * @param string $countryId
     * @return JsonResponse
     */
    public function cities(string $countryId): JsonResponse
    {
        return $this->returnJsonResponse(
            data: $this->transformCollection($this->cityService->allWhere(['country_id' => $countryId]), CityTransformer::class)['data'] ?? [],
            onlyData: true
        );
    }
}
