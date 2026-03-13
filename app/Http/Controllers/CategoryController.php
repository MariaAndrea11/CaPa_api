<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Category;

class CategoryController extends Controller
{
    public function index()
    {
        $categories = Category::all();
        return response()->json($categories);
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'name' => 'required|string|max:255'
        ]);
    
        $category = Category::create($validated);
        
        return response()->json([
            'message' => 'Category created',
            'data' => $category
        ], 201);
    }

    public function update(Request $request, $id)
    {
        $request->validate([
            'name' => 'required|string|max:255'
        ]);
        
        $category = Category::findOrFail($id);
        $category ->update($validated);

        return response()->json([
            'message' => 'Category updated',
            'data' => $category
        ]);
    }

    public function destroy($id)
    {
        $Category = Category::findOrFail($id);
        $Category->delete();

        return response()->json([
            'message' => 'Category deleted'
            ]);
       
    }
}
