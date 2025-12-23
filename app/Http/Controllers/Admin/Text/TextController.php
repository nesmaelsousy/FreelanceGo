<?php

namespace App\Http\Controllers\Admin\Text;

use App\Events\MessageSent;
use App\Models\TextMail;
use Illuminate\Http\Request;
use App\Http\Controllers\Controller;

class TextController extends Controller
{
  
    public function submitUser(Request $request)
    {
        $textMail = TextMail::create([
        'title'=>$request->TitleMessage,
        'text' => $request->ContentMessage,
        'type'=>'client'

        ]);
        MessageSent::dispatch($textMail);
        return 'تم الارسال !';
        
    }

    public function submitFreelancer(Request $request)
    {
           $textMail = TextMail::create([
        'title'=>$request->TitleMessage,
        'text' => $request->ContentMessage,
        'type'=>'freelancer'

        ]);
        MessageSent::dispatch($textMail);
        return 'تم الارسال !';
    }

}
