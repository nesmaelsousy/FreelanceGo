<?php

namespace App\Models;

use App\Notifications\ForgetPassword;
use Illuminate\Notifications\Notifiable;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Foundation\Auth\User as Authenticatable;
use Illuminate\Database\Eloquent\Factories\HasFactory;

class Freelancer extends Authenticatable
{
      use HasFactory, Notifiable;

      protected $guarded = [];
      public  function skills()
      {
            return $this->belongsToMany(Skill::class, 'freelancer_skill', 'freelancer_id', 'skill_id');
      }
      public function sendPasswordResetNotification($token)
      {
            $this->notify(new ForgetPassword($token, 'freelancer'));
      }
}
