<?php

namespace App\Models;
use illuminate\Database\Eloquent\Hasfactory;
use Illuminate\Database\Eloquent\Model;
use ulluminate\Database\Eloquent\Softdeletes;
class Post extends Model
{

    protected $fillable =['title', 'short_content', 'content', 'photo'];

}
