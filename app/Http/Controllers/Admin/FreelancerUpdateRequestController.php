<?php

namespace App\Http\Controllers\Admin;

use App\DataTables\FreelancerUpdateRequestDataTable;
use App\Http\Controllers\Controller;
use Illuminate\Http\Request;

class FreelancerUpdateRequestController extends Controller
{

    public function index(FreelancerUpdateRequestDataTable $dataTable)
    {
        return $dataTable->render('admin.freelancer-update-requests.index');
    }
}
