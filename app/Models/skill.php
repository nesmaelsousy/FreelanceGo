<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Factories\HasFactory;

class skill extends Model
{
    /** @use HasFactory<\Database\Factories\SkillFactory> */
    use HasFactory;
    protected $guarded = [];
    public  function freelances()
    {
        return $this->belongsToMany(freelancer::class,'freelancer_skill');
    }
}
