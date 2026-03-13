<?php

namespace App\Http\Controllers;

use App\Models\Category;
use Illuminate\Http\Request;

class CategoryController extends Controller
{
    public function index()
    {
        $categories = Category::withCount('products')->get();
        return view('categories.index', compact('categories'));
    }

    public function store(Request $request)
    {
        $request->validate(['name' => 'required|unique:categories|max:255']);
        Category::create($request->all());
        return back()->with('success', 'Categoría creada');
    }

    public function update(Request $request, Category $category)
    {
        $request->validate(['name' => 'required|unique:categories,name,'.$category->id]);
        $category->update($request->all());
        return back()->with('success', 'Categoría actualizada');
    }

    public function destroy(Category $category)
    {
        if($category->products()->count() > 0) {
            return back()->with('error', 'No puedes eliminar una categoría con productos');
        }
        $category->delete();
        return back()->with('success', 'Categoría eliminada');
    }
}