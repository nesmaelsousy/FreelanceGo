<?php

namespace App\Models;

use App\Notifications\ForgetPassword;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Foundation\Auth\User as Authenticatable;
use Spatie\Permission\Traits\HasRoles;
use Illuminate\Database\Eloquent\Factories\HasFactory;

class Admin extends Authenticatable
{
       use HasFactory , HasRoles;
    protected $guarded=[];
     public function sendPasswordResetNotification($token)
      {
            $this->notify(new ForgetPassword($token,'freelancer'));
      }
}
