<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Cases extends Model
{
    protected $fillable = [
           'header',
           'description',
           'date',
           'img_url',
           'published',
       ];
}
