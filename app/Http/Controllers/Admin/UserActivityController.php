<?php

namespace App\Http\Controllers\Admin;

use App\DataTables\UsersActivityDataTable;
use App\Http\Controllers\Controller;

class UserActivityController extends Controller
{
    /**
     * Handle the incoming request.
     */
    public function __invoke(UsersActivityDataTable $dataTable)
    {
        return $dataTable->render('admin.activity.index');
    }

}
