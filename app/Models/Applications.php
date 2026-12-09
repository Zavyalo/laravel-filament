<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class Applications extends Model
{
    protected $fillable = [
           'phone',
           'comment',
           'from',
           'status_id',
       ];
       
    public function status(): BelongsTo
    {
        return $this->belongsTo(Status::class);
    }



}
