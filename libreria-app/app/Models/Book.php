<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Book extends Model
{
    protected $fillable = [
         'name',
    'author',
    'editorial',
    'edition',
    'release_date',
    'cover',
    'category_id'
    ];

    public function category()
    {
        return $this->belongsTo(Category::class);
    }
}
