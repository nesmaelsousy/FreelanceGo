<?php

namespace App\Models;

use App\Models\image;
use App\Notifications\ForgetPassword;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Foundation\Auth\User as Authenticatable;
use Spatie\Permission\Traits\HasRoles;
use Illuminate\Database\Eloquent\Concerns\HasUlids;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Http\Request;

class Admin extends Authenticatable
{
       use HasFactory , HasRoles, HasUlids  ;
       protected $guarded=[];

       public function image(){
            return $this->morphOne(image::class,'imageable');
       }

     public function sendPasswordResetNotification($token)
      {
            $this->notify(new ForgetPassword($token,'admin'));
      }

        public static function UploadImage(Request $request, $Filename)
    {
     
        $file = $request->file('avatar');    //uploudedFile object 
        //rename image 
      //  $name = $file->getClientOriginalName() . '_' . rand() . '_' . time();
        // store('name file','disk')  , storeAs('name file',$name,'disk')
        $path = $file->store('uploads/'.$Filename, 'public');
        return $path;
    } 
}
