<?php

namespace App\Http\Controllers\Admin;

use App\DataTables\FreelancerRequestDataTable;
use App\Http\Controllers\Controller;
use App\Http\Requests\Admin\FreelancerStatusRequest;
use App\Services\FreelancerRequestService;
use Exception;
use Illuminate\Http\JsonResponse;

class FreelancerRequestController extends Controller
{
    /**
     * @var FreelancerRequestService $service
     */
    private FreelancerRequestService $service;

    /**
     * @param FreelancerRequestService $service
     */
    public function __construct(FreelancerRequestService $service)
    {
        $this->service = $service;
    }

    /**
     * Display a listing of the resource.
     */
    public function index(FreelancerRequestDataTable $dataTable)
    {
        return $dataTable->render('admin.freelancer-requests.index');
    }

    /**
     * Show the form for editing the specified resource.
     *
     * @param string $id
     * @return JsonResponse|void
     */
    public function edit(string $id)
    {
        if (request()->ajax()) {
            $item = $this->service->findOrFail($id);
            return $this->returnJsonResponse(data: ['data' => [
                'html' => view('admin.freelancer-requests.form')
                    ->with('title', "Edit")
                    ->with('item', $item)
                    ->with('actionRoute', route('admin.freelancer-requests.update', $item->id))
                    ->with('actionMethod', 'PATCH')
                    ->render()
            ]]);
        }
        abort(404);
    }

    /**
     * Update the record
     *
     * @param FreelancerStatusRequest $request
     * @param string $id
     * @return JsonResponse
     * @throws Exception
     */
    public function update(FreelancerStatusRequest $request, string $id): JsonResponse
    {
        if ( ! request()->ajax()) {
            abort(404);
        }

        $validatedData = $request->validated();
        $this->service->adminUpdateRequest($id, $validatedData);

        return $this->returnJsonResponse('Record Updated Successfully');

    }
}
