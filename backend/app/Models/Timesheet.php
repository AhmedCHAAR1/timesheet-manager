<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Timesheet extends Model
{
    protected $fillable = [
        'project_title',
        'beneficiary_name',
        'person_name',
        'month',
        'year',
        'activities',
        'description',
    ];

    protected $casts = [
        'activities' => 'array',
    ];
}
