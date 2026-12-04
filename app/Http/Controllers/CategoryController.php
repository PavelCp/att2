<?php
namespace App\Http\Controllers;
use App\Models\Category;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Gate;
class CategoryController extends Controller
{
    public function index(Request $request)  {
        // doar categoriile utilizatorului autentificat
        $categories = $request->user()->categories;
        return view('categories.index', compact('categories'));
    }
    public function create()   {
        return view('categories.create');
    }
    public function store(Request $request)   {
        $request->validate(['name' => 'required|string|max:255']);
        // user_id se completează automat prin relația user -> categories
        $request->user()->categories()->create($request->only('name'));
        return redirect()->route('categories.index')
                         ->with('success', 'Categorie adăugată!');
    }
    public function edit(Category $category)  {
        Gate::authorize('update', $category);
        return view('categories.edit', compact('category'));
    }
    public function update(Request $request, Category $category)  {
        Gate::authorize('update', $category);
        $request->validate(['name' => 'required|string|max:255']);
        $category->update($request->only('name'));
        return redirect()->route('categories.index')
                         ->with('success', 'Categorie actualizată!');
    }
    public function destroy(Category $category)  {
        Gate::authorize('delete', $category);
        $category->delete();
        return redirect()->route('categories.index')
                         ->with('success', 'Categorie ștearsă!');
    }
}
