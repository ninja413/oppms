<?php

namespace App\Http\Controllers;

use App\Models\Plantation;
use App\Models\ProblemCategory;
use Illuminate\Http\Request;

class CategoryController extends Controller
{
    public function store(Request $request, $plantationId)
    {
        $request->validate(['name' => 'required|string|max:255']);
        
        $plantation = Plantation::findOrFail($plantationId);
        $plantation->problemCategories()->create($request->only('name'));

        return redirect()->route('manage_categories', $plantationId)
                         ->with('success', 'Category added successfully.');
    }

    public function update(Request $request, $plantationId, $categoryId)
    {
        $request->validate([
            'name' => 'required|string|max:255',
        ]);
        
        $category = ProblemCategory::findOrFail($categoryId);
        $category->update(['name' => $request->name]);

        return redirect()->route('manage_categories', $plantationId)->with('success', 'Category updated successfully.');
    }

    public function destroy($plantationId, $categoryId)
    {
        $category = ProblemCategory::findOrFail($categoryId);
        $category->delete();

        return redirect()->route('manage_categories', $plantationId)
                         ->with('success', 'Category deleted successfully.');
    }


    public function managerStore(Request $request, $plantationId)
    {
        $request->validate(['name' => 'required|string|max:255']);
        
        $plantation = Plantation::findOrFail($plantationId);
        $plantation->problemCategories()->create($request->only('name'));

        return redirect()->route('manager.manage_categories', $plantationId)
                         ->with('success', 'Category added successfully.');
    }

    public function managerUpdate(Request $request, $plantationId, $categoryId)
    {
        $request->validate([
            'name' => 'required|string|max:255',
        ]);
        
        $category = ProblemCategory::findOrFail($categoryId);
        $category->update(['name' => $request->name]);

        return redirect()->route('manager.manage_categories', $plantationId)->with('success', 'Category updated successfully.');
    }

    public function managerDestroy($plantationId, $categoryId)
    {
        $category = ProblemCategory::findOrFail($categoryId);
        $category->delete();

        return redirect()->route('manager.manage_categories', $plantationId)
                         ->with('success', 'Category deleted successfully.');
    }
}
