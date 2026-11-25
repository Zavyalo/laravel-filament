<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Solutions extends Model
{
    protected $fillable = [
           'name',
           'description',
           'is active',
       ];

}
