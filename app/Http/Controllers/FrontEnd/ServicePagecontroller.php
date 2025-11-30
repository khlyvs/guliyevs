<?php

namespace App\Http\Controllers\FrontEnd;

use Illuminate\Http\Request;

class ServicePagecontroller
{
     public function services(){
    return view("frontend.pages.services");
   }
}
