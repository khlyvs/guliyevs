<?php

namespace App\Http\Controllers\BackEnd;

use App\Mail\ContactMail;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Mail;

class FormController
{



    public function sendmessage(Request $request){

        $data= $request->all();
        // dd($data);
        Mail::to("contact@guliyevs.com")->queue(new ContactMail($data));

        // cox dil sayina gore bele gonderirik
      return redirect()->back()->with("success", __("home.message_sent"));

    }


















}
