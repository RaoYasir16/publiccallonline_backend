<?php

namespace App\Http\Controllers\API;

use App\Http\Controllers\Controller;
use App\Http\Requests\API\User\AddressRequest;
use App\Services\UserAddressService;
use App\Trait\TransformData;
use App\Transformers\API\UserAddressTransformer;
use Illuminate\Http\JsonResponse;
use Illuminate\Support\Facades\Auth;

class AddressController extends Controller
{
    use TransformData;

    /**
     * @var UserAddressService $service
     */
    private UserAddressService $service;

    /**
     * @param UserAddressService $service
     */
    public function __construct(UserAddressService $service)
    {
        $this->service = $service;
    }

    /**
     * List Of User Addresses
     *
     * @return JsonResponse
     */
    public function index(): JsonResponse
    {
        return $this->returnJsonResponse(
            data: $this->transformCollection($this->service->allWhere([['user_id', '=', Auth::id()]]), UserAddressTransformer::class)['data'] ?? [],
            onlyData: true
        );
    }

    /**
     * Store Address
     *
     * @param AddressRequest $request
     * @return JsonResponse
     */
    public function store(AddressRequest $request): JsonResponse
    {
        $validatedData = $request->validated();
        $validatedData['user_id'] = Auth::id();
        $this->service->create($validatedData);
        return $this->returnJsonResponse("Address Added Successfully");
    }

    /**
     * Update Address
     *
     * @param AddressRequest $request
     * @param $addressId
     * @return JsonResponse
     */
    public function update(AddressRequest $request, $addressId): JsonResponse
    {
        $this->service->updateWhere([['user_id', '=', Auth::id()], ['id', '=', $addressId]], $request->validated());
        return $this->returnJsonResponse("Address Updated Successfully");
    }

    /**
     * Delete Address
     *
     * @param $addressId
     * @return JsonResponse
     */
    public function destroy($addressId): JsonResponse
    {
        $address = $this->service->firstWhere([['user_id', '=', Auth::id()], ['id', '=', $addressId]]);
        $this->service->delete($address?->id);
        return $this->returnJsonResponse("Address Deleted Successfully");
    }
}
