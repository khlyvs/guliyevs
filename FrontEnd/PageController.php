<?php

namespace App\Http\Controllers\FrontEnd;

use Illuminate\Http\Request;

class PageController
{
  public function home(){
    return view("frontend.pages.home");
  }


 public function services(){
    return view("frontend.pages.services");

 }

 public function comments(){
    return view("frontend.pages.comments");
 }

}
