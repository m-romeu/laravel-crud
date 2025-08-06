<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Products;
use Exception;

class ProductsController extends Controller
{
    public function index()
    {
        $products = Products::simplePaginate(2);
        return view('products_index', compact('products'));
    }

    public function create()
    {
        return view('products_create');
    }

    public function store(Request $request)
    {
        Products::create($request->all());
        return redirect()->route('products.index')->with('success', 'Product created successfully');
    }

    public function edit(Products $product)
    {
        return view('products_edit', compact('product'));
    }

    public function update(Request $request, Products $product)
    {
        $product->update($request->all());
        return redirect()->route('products.index')->with('success', 'Product updated successfully');
    }

    public function destroy(Products $product)
    {
        $product->delete();
        return redirect()->route('products.index')->with('success', 'Product deleted successfully');
    }

    // modals

      public function savemodal(Request $request)
    {
        $validated = $request->validate([
            'name' => 'required|string|max:255',
            'quantity' => 'required|string|max:255',
            'buyingPrice' => 'required|string|max:255',
            'sellingPrice' => 'required|string|max:255',
            'weight' => 'required|string|max:255',
            'description' => 'required|string|max:255'
        ]);

        Products::create($validated);

        return response()->json(['success' => true]);
    }

    public function dashboard()
    {
        return view('dashboard');
    }
}
