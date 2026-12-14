<?php

namespace App\Http\Controllers;

use App\Models\Product;
use Illuminate\Http\Request;

class ProdController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index(Request $request)
    {
        $search = $request->search;

        $products = Product::where('prod_name', 'LIKE', '%' . $search . '%')
    ->orWhere('prod_category', 'LIKE', '%' . $search . '%')
    ->get();

        return view('products.index', compact('products'));
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        return view('products.create');
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
        $request->validate([
            'prod_name' => 'required',
            'prod_price' => 'required',
            'prod_id' => 'required|unique:products',
            'prod_category' => 'required',
        ]);

        Product::create($request->all());

        return redirect()->route('products.index')
        ->with('success', 'Product registered successfully.');
    }

    /**
     * Display the specified resource.
     */
    public function show(Product $product)
    {
        //
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(Product $product)
    {
        return view('products.edit', compact('product'));
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, Product $product)
    {
        $request->validate([
            'prod_name' => 'required',
            'prod_price' => 'required',
            'prod_category' => 'required',
        ]);

        $product->update($request->all());

        return redirect()->route('products.index')
        ->with('success', 'Product updated successfully.');
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(Product $product)
    {
        $product->delete();

        return redirect()->route('products.index')
        ->with('success', "Product deleted successfully");
    }
}
