<?php

namespace App\Http\Controllers\API;

use App\Http\Controllers\Controller;
use App\Models\Product;
use Illuminate\Http\Request;

class ProductController extends Controller
{
    public function index()
    {
        return Product::with('projects')->latest()->get();
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'name' => 'required|string|max:255',
            'version' => 'nullable|string|max:50',
            'description' => 'nullable|string',
            'price' => 'nullable|numeric',
        ]);

        $product = Product::create($validated);
        return response()->json($product, 201);
    }

    public function show(Product $product)
    {
        return $product->load('projects');
    }

    public function update(Request $request, Product $product)
    {
        $validated = $request->validate([
            'name' => 'required|string|max:255',
            'version' => 'nullable|string|max:50',
            'description' => 'nullable|string',
            'price' => 'nullable|numeric',
        ]);

        $product->update($validated);
        return response()->json($product);
    }

    public function performance($id)
    {
        $product = Product::with('projects.items')->findOrFail($id);

        $data = $product->projects->map(function ($project) {
            return [
                'project_id' => $project->id,
                'project_name' => $project->name,
                'status_summary' => $project->items
                    ->groupBy('status')
                    ->map(fn($items) => count($items))
            ];
        });

        return response()->json([
            'product_id' => $product->id,
            'product_name' => $product->name,
            'projects' => $data
        ]);
    }


    public function destroy(Product $product)
    {
        $product->delete();
        return response()->json(null, 204);
    }
}
