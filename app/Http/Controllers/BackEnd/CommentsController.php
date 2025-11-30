<?php

namespace App\Http\Controllers\BackEnd;

use App\Models\Comments;
use Illuminate\Http\Request;

class CommentsController
{
     
   public function commentspage(){
        $comments = Comments::get();
    return view("backend.pages.comments", compact("comments"));
   }

   public function commentinsert(Request $request){


    $data = $request->all();
    Comments::create($data);
    return back()->with('success', 'Şərh əlavə edildi!');
   }


   public function commentdelete($id){
    $comment = Comments::findOrfail($id);
    $comment->delete();
    return back()->with('success','Silindi');
   }
}
