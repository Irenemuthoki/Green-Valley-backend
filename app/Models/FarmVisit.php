<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class FarmVisit extends Model
{
    protected $fillable = [
        'visitorName',
        'email',
        'phone',
        'visitDate',
        'visitTime',
        'groupSize',
        'visitType',
        'specialRequests'
    ];
}