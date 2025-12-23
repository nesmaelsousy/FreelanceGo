<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Concerns\HasUlids;

class TextMail extends Model
{
    use HasUlids;
    protected $guarded = [];
}
