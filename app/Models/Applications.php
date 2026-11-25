<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Applications extends Model
{
    protected $fillable = [
           'name',
           'phone',
           'comment',
           'from',
           'status',
       ];

}
