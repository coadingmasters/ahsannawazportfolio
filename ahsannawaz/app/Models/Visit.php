<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

/** One page opened by one person. Written by VisitController, read by App\Support\Stats. */
class Visit extends Model
{
    public const UPDATED_AT = null;

    protected $guarded = [];

    protected $casts = ['seen_at' => 'datetime'];
}
