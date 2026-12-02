<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Applications extends Model
{
    protected $fillable = [
           'phone',
           'comment',
           'from',
           'status_id',
       ];

}
