<?php

namespace App\Http\Controllers\Admin;

use App\DataTables\FreelancerUpdateRequestDataTable;
use App\Http\Controllers\Controller;

class FreelancerUpdateRequestController extends Controller
{
    /**
     * Display List of Resources
     */
    public function index(FreelancerUpdateRequestDataTable $dataTable)
    {
        return $dataTable->render('admin.freelancer-update-requests.index');
    }


}
