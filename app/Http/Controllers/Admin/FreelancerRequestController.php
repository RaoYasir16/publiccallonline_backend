<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Services\FreelancerRequestService;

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
        return $dataTable->render('admin.freelancers.index');
    }
}
