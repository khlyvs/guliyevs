<?php

namespace App\Http\Controllers\FrontEnd;

use App\Models\Projects;
use Illuminate\Http\Request;

class ProjectsPagecontroller
{
     public function projects(){

        $projects = Projects::get();
        return view("frontend.pages.projects" , compact("projects"));
   }
}
