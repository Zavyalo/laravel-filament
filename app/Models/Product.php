<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Product extends Model
{
    protected $fillable = [
            'name',
            'img',
            'price',
            'description',
            'specifications',
            'categories_id'
        ];
}
