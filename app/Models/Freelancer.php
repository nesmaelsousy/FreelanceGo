<?php

namespace App\Models;

use Illuminate\Notifications\Notifiable;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Foundation\Auth\User as Authenticatable;
use Illuminate\Database\Eloquent\Factories\HasFactory;

class Freelancer extends Authenticatable
{
      use HasFactory,Notifiable;
      
      protected $guarded = [];
      public  function skills()
      {
            return $this->belongsToMany(skill::class,'freelancer_skill');
      }
}
