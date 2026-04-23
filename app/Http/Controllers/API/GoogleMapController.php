<?php

namespace App\Http\Controllers\API;

use App\Http\Controllers\Controller;
use App\Http\Requests\API\Map\GeoCodeRequest;
use Illuminate\Http\JsonResponse;
use Illuminate\Support\Facades\Http;

class GoogleMapController extends Controller
{
    /**
     * Get Geo Code
     *
     * @param GeoCodeRequest $request
     * @return JsonResponse
     */
    public function geocodeApi(GeoCodeRequest $request): mixed
    {
       // $apiKey = "AIzaSyAwEmv3whQry4abe7SnIuPS4ttniNdkLuI";
        $apiKey = "AIzaSyBfylxhx2Q3_PeEF6--cx966SeA8junELg";
        $response = Http::get('https://maps.googleapis.com/maps/api/geocode/json?latlng=' . $request->validated()['lat'] . ',' . $request->validated()['lng'] . '&key=' . $apiKey);

        return $response->json();
    }
}
