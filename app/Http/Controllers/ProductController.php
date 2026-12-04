<?php

namespace App\Http\Controllers;

use App\Http\Requests\StoreProductRequest;
use App\Http\Requests\UpdateProductRequest;
use App\Models\Category;
use App\Models\Product;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class ProductController extends Controller
{
    private function getRandomHighlight()
    {
        return Product::inRandomOrder()->first();
    }

    /**
     * Display a listing of the resource.
     */
    public function index(Request $request)
    {
        return $this->indexByCategory(0, $request);
    }

    public function indexByCategory($id, Request $request)
    {
        $categories = Category::all();
        $sort = $request->query('sort', 'asc');
        $sort = in_array($sort, ['asc', 'desc']) ? $sort : 'asc';

        if ($id == 0) {
            $product = Product::orderBy('Cost', $sort)->get();
        } else {
            $category = Category::findOrFail($id);
            $product = $category->product()->orderBy('Cost', $sort)->get();
        }

        $destaque = $this->getRandomHighlight();

        return view('product.index', [
            'produtos' => $product,
            'categorias' => $categories,
            'idCategoriaAtiva' => (int) $id,
            'sort' => $sort,
            'destaque' => $destaque,
        ]);
    }

    /**
     * Display the specified resource.
     */
    public function show($id)
    {
        $item = Product::with('category')->findOrFail($id);
        $category = $item->category;
        $destaque = $this->getRandomHighlight();

        return view('product.show', [
            'item' => $item,
            'categoria' => $category,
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

        $categories = Category::all();
        return view('product.form', ['categorias' => $categories]);
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(StoreProductRequest $request)
    {
        $item = new Product();

        $item->Name = $request->name;
        $item->Description = $request->desc;
        $item->Material = $request->material;
        $item->img = $request->img;
        $item->Cost = $request->cost;
        $item->category_id = $request->cat;
        $item->owner_id = Auth::user()->id;

        $item->save();

        return redirect(route('products.show', $item->id));
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit($id)
    {
        if (!Auth::user()->isAdmin) {
            return back();
        }

        $item = Product::findOrFail($id);
        $categories = Category::all();

        return view('product.form', [
            'categorias' => $categories,
            'item' => $item,
        ]);
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(UpdateProductRequest $request, $id)
    {
        $item = Product::findOrFail($id);

        $item->Name = $request->name;
        $item->Description = $request->desc;
        $item->Material = $request->material;
        if ($request->filled('img')) {
            $item->img = $request->img;
        }
        $item->Cost = $request->cost;
        $item->category_id = $request->cat;
        $item->owner_id = Auth::user()->id;

        $item->save();

        return redirect(route('products.show', $item->id));
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy($id)
    {
        if (!Auth::user()->isAdmin) {
            return back();
        }

        $item = Product::findOrFail($id);
        $item->delete();

        return redirect(route('products.index'));
    }
}