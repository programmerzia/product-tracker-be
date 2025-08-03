<?php

namespace App\Http\Controllers\API;

use App\Http\Controllers\Controller;
use App\Models\Project;
use Illuminate\Http\Request;

class ProjectController extends Controller
{
    public function index()
    {
        return Project::with('product')->latest()->get();
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'product_id' => 'required|exists:products,id',
            'name' => 'required|string|max:255',
            'description' => 'nullable|string',
        ]);

        $project = Project::create($validated);
        return response()->json($project, 201);
    }

    public function show(Project $project)
    {
        return $project->load('product');
    }

    public function update(Request $request, Project $project)
    {
        $validated = $request->validate([
            'product_id' => 'required|exists:products,id',
            'name' => 'required|string|max:255',
            'description' => 'nullable|string',
        ]);

        $project->update($validated);
        return response()->json($project);
    }
    public function summary($id)
    {
        $project = Project::with('items')->findOrFail($id);

        $summary = $project->items
            ->groupBy('status')
            ->map(fn($items) => count($items));

        return response()->json([
            'project_id' => $project->id,
            'project_name' => $project->name,
            'status_summary' => $summary
        ]);
    }


    public function destroy(Project $project)
    {
        $project->delete();
        return response()->json(null, 204);
    }
}
