<?php

namespace App\Http\Controllers\BackEnd;

use Illuminate\Http\Request;

class DashboardController
{
    public function dashboardpage(){

        return view("backend.pages.dashboard");
    }
}
