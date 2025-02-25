<?php

namespace App\Http\Controllers\Admin;

use App\DataTables\FreelancerUpdateRequestDataTable;
use App\Http\Controllers\Controller;
use App\Http\Requests\Admin\FreelancerProfileUpdateRequest;
use App\Services\FreelancerProfileUpdateRequestService;
use Illuminate\Http\JsonResponse;

class FreelancerUpdateRequestController extends Controller
{
    /**
     * @var FreelancerProfileUpdateRequestService $service
     */
    private FreelancerProfileUpdateRequestService $service;

    /**
     * @param FreelancerProfileUpdateRequestService $service
     */
    public function __construct(FreelancerProfileUpdateRequestService $service)
    {
        $this->service = $service;
    }

    /**
     * Display List of Resources
     *
     * @param FreelancerUpdateRequestDataTable $dataTable
     * @return mixed
     */
    public function index(FreelancerUpdateRequestDataTable $dataTable): mixed
    {
        return $dataTable->render('admin.freelancer-update-requests.index');
    }

    /**
     * Edit Form
     *
     * @param string $id
     * @return JsonResponse
     */
    public function edit(string $id): JsonResponse
    {
        if ( ! request()->ajax()) {
            abort(404);
        }
        $item = $this->service->findOrFail($id);
        return $this->returnJsonResponse(data: ['data' => [
            'html' => view('admin.freelancer-update-requests.form')
                ->with('title', "Edit")
                ->with('item', $item)
                ->with('actionRoute', route('admin.freelancer-update-requests.update', $item->id))
                ->with('actionMethod', 'PATCH')
                ->render()
        ]]);
    }

    /**
     * Update Resource
     *
     * @return JsonResponse
     */
    public function update(FreelancerProfileUpdateRequest $request, string $id): JsonResponse
    {
        if ( ! request()->ajax()) {
            abort(404);
        }

        $validatedData = $request->validated();
        $this->service->adminUpdateRequest($id, $validatedData);

        return $this->returnJsonResponse('Record Updated Successfully');
    }

}
