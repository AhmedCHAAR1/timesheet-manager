<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\Project;
use App\Models\TimesheetEntry;
use Illuminate\Http\Request;
use App\Exports\TimesheetExport;
use Maatwebsite\Excel\Facades\Excel;

class TimesheetController extends Controller
{
    /**
     * Get all timesheet entries for a specific project.
     */
    public function index(Project $project)
    {
        return response()->json($project->timesheets()->with('workPackage')->get());
    }

    /**
     * Create a new timesheet entry for a specific project.
     */
    public function store(Request $request, Project $project)
    {
        $data = $request->validate([
            'work_package_id' => 'required|exists:work_packages,id',
            'work_date' => 'required|date',
            'hours' => 'required|numeric|min:0|max:24',
        ]);

        $entry = $project->timesheets()->create($data);
        
        return response()->json($entry, 201);
    }

    /**
     * Update an existing timesheet entry.
     */
    public function update(Request $request, TimesheetEntry $timesheet)
    {
        // Laravel finds the specific TimesheetEntry by its ID.
        $data = $request->validate([
            'work_package_id' => 'sometimes|required|exists:work_packages,id',
            'work_date' => 'sometimes|required|date',
            'hours' => 'sometimes|required|numeric|min:0|max:24',
        ]);

        $timesheet->update($data);

        return response()->json($timesheet);
    }

    /**
     * Delete a timesheet entry.
     */
    public function destroy(TimesheetEntry $timesheet)
    {
        // Laravel finds the specific TimesheetEntry.
        $timesheet->delete();

        return response()->json(null, 204);
    }
    
    /**
     * Trigger the download of a formatted timesheet.
     */
    public function export(Project $project)
    {
        return Excel::download(new TimesheetExport($project), 'timesheet.xlsx');
    }

     public function exportMonthlyReport(Request $request)
    {
        $data = $request->validate([
            'person_name' => 'required|string',
            'month' => 'required|integer|min:1|max:12',
            'year' => 'required|integer|min:2020|max:2099',
            'project_id' => 'required|integer|exists:projects,id'
        ]);

        $fileName = 'timesheet_' . str_replace(' ', '_', $data['person_name']) . '_' . $data['year'] . '_' . $data['month'] . '.xlsx';
    
    return Excel::download(new \App\Exports\TimesheetExport($data), $fileName);
    }
}