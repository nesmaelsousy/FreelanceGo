<?php

namespace App\Models;

use App\Notifications\ForgetPassword;
use Illuminate\Notifications\Notifiable;
use Pest\Support\Arr;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;
use Illuminate\Foundation\Auth\User as Authenticatable;
use Illuminate\Support\Facades\Storage;
use Illuminate\Database\Eloquent\Concerns\HasUlids;
use Illuminate\Database\Eloquent\Factories\HasFactory;

class Freelancer extends Authenticatable
{
      use HasFactory, Notifiable, HasUlids , SoftDeletes;

      protected $guarded = [];
      protected  $experience = [
            '0-1' => 'اقل من سنة',
            '1-3' => 'من 1-3 سنوات',
            '3-5' => 'من 3-5 سنوات',
            '5+' => '5 فأكثر',
      ];
      public  function skills()
      {
            return $this->belongsToMany(Skill::class, 'freelancer_skill', 'freelancer_id', 'skill_id');
      }
      public function sendPasswordResetNotification($token)
      {
            $this->notify(new ForgetPassword($token, 'freelancer'));
      }
      public function getExperienceOptions(): array
      {
            return $this->experience;
      }
      
          // relation image && freelancer 
      public function image()
      {
            return $this->morphOne(image::class, 'imageable');
      }


      public function proposals(){
            return $this->hasMany(proposal::class);
      }

      // لحذف الصورة من المخزن //

      protected static function booted()
      {
            static::deleting(function ($freelancer) {
                  if ($freelancer->image) {

                        // حذف الملف من storage
                        $path = str_replace('storage/', '', $freelancer->image->url);
                        Storage::disk('public')->delete($path);

                        // حذف سجل الصورة
                        $freelancer->image->delete();
                  }
            });
      }
}
