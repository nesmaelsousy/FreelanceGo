<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Concerns\HasUlids;
use Illuminate\Database\Eloquent\Factories\HasFactory;

class skill extends Model
{
    /** @use HasFactory<\Database\Factories\SkillFactory> */
    use HasFactory , HasUlids;
    protected $guarded = [];
    public  function freelancers()
    {
    return $this->belongsToMany(Freelancer::class, 'freelancer_skill', 'skill_id', 'freelancer_id');
    }
}
