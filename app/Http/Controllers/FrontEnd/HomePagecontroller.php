<?php

namespace App\Http\Controllers\FrontEnd;

use App\Models\Projects;
use Illuminate\Http\Request;


class HomePagecontroller
{
   public function home(){

    $projects = Projects::limit(6)->get();


    return view("frontend.pages.home" , compact("projects"));
   }
}
