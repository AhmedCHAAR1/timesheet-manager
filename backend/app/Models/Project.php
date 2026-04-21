<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Project extends Model
{
    protected $fillable = [
        'title',
        'beneficiary',
        'person_name',
        'grant_number',
        'start_date', // <-- ADD
        'end_date',   // <-- ADD
    ];

    // Add casts to treat them as date objects
    protected $casts = [
        'start_date' => 'datetime',
        'end_date' => 'datetime',
    ];

    public function workPackages()
    {
        return $this->hasMany(WorkPackage::class);
    }

    public function timesheets()
    {
        return $this->hasMany(TimesheetEntry::class);
    }
    
    public function signatures()
    {
        return $this->hasMany(Signature::class);
    }
}

