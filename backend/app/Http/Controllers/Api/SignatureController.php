<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\Project;
use App\Models\Signature;
use Illuminate\Http\Request;

class SignatureController extends Controller
{
    /**
     * Get all signatures for a specific project.
     */
    public function index(Project $project)
    {
        return response()->json($project->signatures);
    }

    /**
     * Create a new signature for a specific project.
     */
    public function store(Request $request, Project $project)
    {
        $data = $request->validate([
            'signer_name' => 'required|string|max:255',
            'signer_role' => 'required|string|max:255', // e.g., 'employee' or 'supervisor'
            'signature_date' => 'nullable|date',
        ]);

        $signature = $project->signatures()->create($data);
        return response()->json($signature, 201);
    }

    /**
     * Update an existing signature.
     */
    public function update(Request $request, Signature $signature)
    {
        // Laravel's route-model binding finds the signature automatically.
        $data = $request->validate([
            'signer_name' => 'sometimes|required|string|max:255',
            'signer_role' => 'sometimes|required|string|max:255',
            'signature_date' => 'sometimes|required|date',
        ]);

        $signature->update($data);
        
        return response()->json($signature);
    }

    /**
     * Delete a signature.
     */
    public function destroy(Signature $signature)
    {
        // Laravel's route-model binding finds the signature automatically.
        $signature->delete();
        
        return response()->json(null, 204);
    }
}