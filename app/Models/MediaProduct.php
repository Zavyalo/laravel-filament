<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class MediaProduct extends Model
{
    protected $fillable = [
           'img_url',
           'alternative text',
           'products_id',
       ];
}
