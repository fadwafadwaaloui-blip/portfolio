<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class product extends Model
{
    protected $fillable =[
        'category_id',
        'title',
        'description',
        'image',
    ];
    public function category(): BelongsTo
    {
        return $this->BelongsTo('Category::class');
    }
}
