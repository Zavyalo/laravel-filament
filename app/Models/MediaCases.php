<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class MediaCases extends Model
{
    protected $fillable = [
           'img_url',
           'alternative text',
           'madiacases_id',
       ];
}
