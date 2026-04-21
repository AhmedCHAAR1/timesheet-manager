<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class TimesheetEntry extends Model
{
    protected $fillable = [
        'project_id',
        'work_package_id',
        'work_date',
        'hours',
    ];

    // If your table has `created_at` and `updated_at` columns
    public $timestamps = true;

    public function project()
    {
        return $this->belongsTo(Project::class);
    }

    public function workPackage()
    {
        return $this->belongsTo(WorkPackage::class);
    }
}
