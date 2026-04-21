<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class WorkPackage extends Model
{
    protected $fillable = [
        'code',
        'description'
    ];

    public function project()
    {
        return $this->belongsTo(Project::class);
    }

    public function entries()
    {
        return $this->hasMany(TimesheetEntry::class);
    }
}
