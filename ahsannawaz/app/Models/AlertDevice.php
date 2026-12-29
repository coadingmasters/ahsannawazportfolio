<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

/** One phone or browser of the owner that gets alerts. Used by App\Support\Alerts. */
class AlertDevice extends Model
{
    protected $guarded = [];

    protected $hidden = ['endpoint', 'p256dh', 'auth'];

    protected $casts = [
        'endpoint' => 'encrypted', 'p256dh' => 'encrypted', 'auth' => 'encrypted',
        'last_at' => 'datetime', 'failed_at' => 'datetime',
    ];
}
