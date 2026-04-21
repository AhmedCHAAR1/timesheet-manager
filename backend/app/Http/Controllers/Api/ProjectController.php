<?php

namespace App\Http\Controllers\Api;

use App\Models\Project;
use Illuminate\Http\Request;
use App\Http\Controllers\Controller;
use Carbon\Carbon;
use Illuminate\Support\Facades\DB;

class ProjectController extends Controller
{
    /**
     * Show all projects.
     */
    public function index()
    {
        return Project::orderBy('created_at', 'desc')->get();
    }
    /**
     * Create a new project.
     */
    
    public function store(Request $request)
    {
        // 1. Validate the incoming data, including the work_packages array
        $validated = $request->validate([
            'title' => 'required|string|max:255',
            'beneficiary' => 'required|string|max:255',
            'person_name' => 'required|string|max:255',
            'grant_number' => 'required|string|max:255',
            'start_date' => 'required|date',
            'end_date' => 'required|date|after_or_equal:start_date',
            'work_packages' => 'present|array', // Must be an array, can be empty
            'work_packages.*.code' => 'required|string|max:255', // Validation for each item in the array
            'work_packages.*.description' => 'required|string',
        ]);

        // 2. Use a database transaction to ensure all or nothing is created
        $project = DB::transaction(function () use ($validated) {
            // Create the main project
            $project = Project::create([
                'title' => $validated['title'],
                'beneficiary' => $validated['beneficiary'],
                'person_name' => $validated['person_name'],
                'grant_number' => $validated['grant_number'],
                'start_date' => $validated['start_date'],
                'end_date' => $validated['end_date'],
            ]);

            // If there are work packages, create them and associate them with the new project
            if (!empty($validated['work_packages'])) {
                $project->workPackages()->createMany($validated['work_packages']);
            }

            return $project;
        });

        // 3. Return the newly created project with its relations
        return response()->json($project->load('workPackages'), 201);
    }

    /**
     * Get a single project with its related work packages and timesheet entries.
     */
    public function show(Project $project)
    {
        // Using route-model binding, Laravel finds the project automatically.
        return $project->load(['workPackages', 'timesheets']);
    }

    /**
     * Update an existing project.
     */
    public function update(Request $request, Project $project)
{
    // 1. Validate all incoming data
    $validated = $request->validate([
        'title' => 'sometimes|required|string|max:255',
        'beneficiary' => 'sometimes|required|string|max:255',
        'person_name' => 'sometimes|required|string|max:255',
        'grant_number' => 'sometimes|required|string|max:255',
        'start_date' => 'sometimes|required|date',
        'end_date' => 'sometimes|required|date|after_or_equal:start_date',
        'work_packages' => 'present|array',
        'work_packages.*.id' => 'nullable|integer|exists:work_packages,id', // Can be existing
        'work_packages.*.code' => 'required|string|max:255',
        'work_packages.*.description' => 'required|string',
    ]);

    // 2. Use a transaction for safety
    DB::transaction(function () use ($validated, $project) {
        // Update the main project details
        $project->update($validated);

        // 3. Synchronize the Work Packages
        $incomingWpIds = collect($validated['work_packages'])->pluck('id')->filter();

        // Delete any WPs that are no longer in the incoming array
        $project->workPackages()->whereNotIn('id', $incomingWpIds)->delete();

        // Update existing WPs or create new ones
        foreach ($validated['work_packages'] as $wpData) {
            $project->workPackages()->updateOrCreate(
                ['id' => $wpData['id'] ?? null], // Match by ID or create if ID is null
                ['code' => $wpData['code'], 'description' => $wpData['description']]
            );
        }
    });

    // 4. Return the updated project with its fresh relations
    return response()->json($project->load('workPackages'));
}

    /**
     * Delete a project.
     */
    public function destroy(Project $project)
    {
        // Laravel finds the project automatically.
        $project->delete();

        return response()->json(null, 204);
    }

    
    public function getUniquePeople()
    {
        // Get all unique, non-empty person_name values from the projects table
        $people = \App\Models\Project::query()
            ->select('person_name')
            ->whereNotNull('person_name')
            ->where('person_name', '!=', '')
            ->distinct()
            ->orderBy('person_name')
            ->pluck('person_name');

        return response()->json($people);
    }

    public function findByPersonAndMonth(Request $request)
    {
        $data = $request->validate([
            'person_name' => 'required|string',
            'month' => 'required|integer|min:1|max:12',
            'year' => 'required|integer|min:2020|max:2099',
        ]);

        $startDate = Carbon::create($data['year'], $data['month'], 1)->startOfMonth();
        $endDate = $startDate->copy()->endOfMonth();

        // Find all projects where the person_name matches AND
        // that have at least one timesheet entry within the given month.
        $projects = \App\Models\Project::where('person_name', $data['person_name'])
            ->whereHas('timesheets', function ($query) use ($startDate, $endDate) {
                $query->whereBetween('work_date', [$startDate, $endDate]);
            })
            ->select('id', 'title') // Only return the ID and title
            ->get();

        return response()->json($projects);
    }
}