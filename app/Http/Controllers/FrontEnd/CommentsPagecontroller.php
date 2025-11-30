<?php

namespace App\Http\Controllers\FrontEnd;

use App\Models\Comments;
use Illuminate\Http\Request;

class CommentsPagecontroller
{
public function comments(){
        $comments = Comments::get();
    return view("frontend.pages.comments", compact("comments"));
   }
}
