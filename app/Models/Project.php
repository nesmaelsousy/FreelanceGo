<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Concerns\HasUlids;

class Project extends Model
{
    use HasUlids;
    protected $guarded = [];

    //relation between user and project (one to many )

    function user(){
       return $this->belongsTo(User::class);
    }
    
    function proposals(){
     return $this->hasMany(proposal::class);
    }
    public function scopeFiltterSearch(Builder $query, $filters){
      $query->when($filters['title']?? false , function($query , $title){
        $query->where('title','like',"%{$title}%");
      });
    }

}
