<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Hero extends Model
{
    protected $fillable = [
    'title',
    'slogan',
    'btn_link',
    'btn_content',
    'image', 
      ];
}
