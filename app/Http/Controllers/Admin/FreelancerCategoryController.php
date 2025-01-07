<?php

namespace App\Http\Controllers\Admin;

use App\DataTables\FreelancerCategoryDataTable;
use App\Http\Controllers\Controller;
use App\Http\Requests\Admin\FreelancerCategoryRequest;
use App\Models\FreelancerCategory;
use App\Models\User;
use App\Services\FreelancerCategoryService;
use Illuminate\Http\JsonResponse;
use Illuminate\Support\Facades\Storage;

class FreelancerCategoryController extends Controller
{
    /**
     * @var FreelancerCategoryService $service
     */
    private FreelancerCategoryService $service;

    /**
     * Constructor
     *
     * @param FreelancerCategoryService $service
     */
    public function __construct(FreelancerCategoryService $service)
    {
        $this->service = $service;
    }

    /**
     * Display a listing of the resource.
     */
    public function index(FreelancerCategoryDataTable $dataTable)
    {
        return $dataTable->render('admin.freelancer-categories.index');
    }

    /**
     * Show the form for creating a new resource.
     * @return JsonResponse|void
     */
    public function create()
    {
        if (request()->ajax()) {
            return $this->returnJsonResponse(data: ['data' => [
                'html' => view('admin.freelancer-categories.form')
                    ->with('title', "Create New")
                    ->with('actionRoute', route('admin.freelancer-categories.store'))
                    ->with('actionMethod', 'POST')
                    ->render()
            ]]);
        }
        abort(404);
    }

    /**
     * Store a newly created resource in storage.
     *
     * @param FreelancerCategoryRequest $request
     * @return JsonResponse|void
     */
    public function store(FreelancerCategoryRequest $request)
    {
        if (request()->ajax()) {
            $validatedData = $request->validated();
            $validatedData['icon'] = Storage::disk('public')->put(FreelancerCategory::ICON_STORAGE_DIRECTORY, $validatedData['icon']);
            $this->service->create($validatedData);
            return $this->returnJsonResponse('New Record Created Successfully');
        }
        abort(404);
    }

    /**
     * Display the specified resource.
     */
    public function show(string $id): void
    {
        //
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
                'html' => view('admin.freelancer-categories.form')
                    ->with('title', "Edit")
                    ->with('item', $item)
                    ->with('actionRoute', route('admin.freelancer-categories.update', $item->id))
                    ->with('actionMethod', 'PATCH')
                    ->render()
            ]]);
        }
        abort(404);
    }

    /**
     * @param FreelancerCategoryRequest $request
     * @param string $id
     * @return JsonResponse|void
     */
    public function update(FreelancerCategoryRequest $request, string $id)
    {
        if (request()->ajax()) {
            $validatedData = $request->validated();
            if ( ! empty($validatedData['icon'])) {
                $validatedData['icon'] = Storage::disk('public')->put(User::PROFILE_PICTURE_STORAGE_DIRECTORY, $validatedData['icon']);
            } else {
                unset($validatedData['icon']);
            }
            $this->service->update($id, $validatedData);
            return $this->returnJsonResponse('Record Updated Successfully');
        }
        abort(404);
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(string $id)
    {
        if (request()->ajax()) {
            $this->service->delete($id);
            return $this->returnJsonResponse('Record Updated Successfully');
        }
        abort(404);
    }
}
