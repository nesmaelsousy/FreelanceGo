<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Concerns\HasUlids;

class   Proposal extends Model
{
    use HasUlids;

    protected $guarded = [];
   
 protected  $countEdits = [
            '1' => 'مرة واحدة',
            '2' => 'مرتين',
            '3' => 'ثلاث مرات',
            'unlimited' => 'عدد غير محدود',
      ];
      function getExperienceOptions(){
        return $this->countEdits;
      }

    function project(){
        return $this->belongsTo(project::class);
    }
    
    function freelancer(){
        return $this->belongsTo(freelancer::class,'freelancer_id');
    }
    //  protected static function booted()
    //   {
    //         static::deleting(function ($freelancer) {
    //               if ($freelancer->image) {

    //                     // حذف الملف من storage
    //                     $path = str_replace('storage/', '', $prop->image->url);
    //                     Storage::disk('public')->delete($path);

    //                     // حذف سجل الصورة
    //                     $freelancer->image->delete();
    //               }
    //         });
    //   }
}
