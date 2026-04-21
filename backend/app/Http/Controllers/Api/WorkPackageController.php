<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\Project;
use App\Models\WorkPackage;
use Illuminate\Http\Request;

class WorkPackageController extends Controller
{
    /**
     * Get all work packages for a specific project.
     */
    public function index(Project $project)
    {
        return response()->json($project->workPackages);
    }
    
    /**
     * Create a new work package for a specific project.
     */
    public function store(Request $request, Project $project)
    {
        $data = $request->validate([
            'code' => 'required',
            'description' => 'required|string'
        ]);

        $workPackage = $project->workPackages()->create($data);
        return response()->json($workPackage, 201);
    }

    /**
     * Update an existing work package.
     */
    public function update(Request $request, WorkPackage $workPackage)
    {
        // Laravel finds the specific WorkPackage by its ID from the route.
        $data = $request->validate([
            'code' => 'sometimes|required|string|max:255',
            'description' => 'sometimes|required|string'
        ]);

        $workPackage->update($data);

        return response()->json($workPackage);
    }

    /**
     * Delete a work package.
     */
    public function destroy(WorkPackage $workPackage)
    {
        // Laravel finds the specific WorkPackage.
        $workPackage->delete();

        return response()->json(null, 204);
    }
}