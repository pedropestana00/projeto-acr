<?php

namespace App\Http\Controllers;

use App\Http\Requests\StoreCategoryRequest;
use App\Http\Requests\UpdateCategoryRequest;
use App\Models\Category;
use App\Models\Product;
use Illuminate\Support\Facades\Auth;

class CategoryController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        $categories = Category::withCount('product')->get();
        $destaque = Product::inRandomOrder()->first();

        return view('categories.index', [
            'categorias' => $categories,
            'destaque' => $destaque,
        ]);
    }

    /**
     * Display the specified resource.
     */
    public function show($id)
    {
        $category = Category::with('Product')->findOrFail($id);
        $destaque = Product::inRandomOrder()->first();

        return view('categories.show', [
            'categoria' => $category,
            'produtos' => $category->product,
            'destaque' => $destaque,
        ]);
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        if (!Auth::user()->isAdmin) {
            return back();
        }

        return view('categories.form');
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(StoreCategoryRequest $request)
    {
        $category = new Category();
        $category->Name = $request->name;
        $category->Description = $request->desc;
        $category->save();

        return redirect(route('categories.index'));
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit($id)
    {
        if (!Auth::user()->isAdmin) {
            return back();
        }

        $category = Category::findOrFail($id);
        return view('categories.form', ['categoria' => $category]);
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(UpdateCategoryRequest $request, $id)
    {
        $category = Category::findOrFail($id);
        $category->Name = $request->name;
        $category->Description = $request->desc;
        $category->save();

        return redirect(route('categories.index'));
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(int $id)
    {
        if (!Auth::user()->isAdmin) {
            return back();
        }

        $category = Category::findOrFail($id);
        $category->delete();

        return redirect(route('categories.index'));
    }
}