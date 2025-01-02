<?php

namespace App\Http\Controllers\API;

use App\Http\Controllers\Controller;
use App\Trait\TransformData;
use App\Transformers\API\UserTransformer;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;

class UserController extends Controller
{
    use TransformData;

    /**
     * Get the authenticated User
     *
     * @param Request $request
     * @return JsonResponse
     */
    public function user(Request $request)
    {
        return $this->returnJsonResponse(
            data: $this->transformModel($request->user(), new UserTransformer())
        );
    }
}
