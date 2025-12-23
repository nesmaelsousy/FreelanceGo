<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Concerns\HasUlids;
use Illuminate\Database\Eloquent\Factories\HasFactory;

class image extends Model
{
   use HasFactory, HasUlids;

   protected $guarded = [];
   
   public function imageable () {
       
        return $this->morphTo();

   }

}
