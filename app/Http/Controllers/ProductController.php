<?php
// app/Http/Controllers/ProductController.php

namespace App\Http\Controllers;

use App\Models\Product;
use Illuminate\Support\Facades\Gate;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
class ProductController extends Controller
{
    public function index()
    {
        $products = Product::all();
        return view('products.index', compact('products'));
    }

    public function create()
    {
        return view('products.create');
    }

    public function store(Request $request)
    {
        $request->validate([
            'name' => 'required',
            'description' => 'nullable',
            'price' => 'required|numeric',
        ]);

        Product::create([
            'name' => $request->name,
            'description' => $request->description,
            'price' => $request->price,
            'user_id' => auth()->id(),
        ]);

        return redirect()->route('products.index')->with('success', 'Product created successfully!');
    }

    public function show(Product $product)
    {
        return view('products.show', compact('product'));
    }

    public function edit(Product $product)
    {
       
        return view('products.edit', compact('product'));
    }

    public function update(Request $request, Product $product)
    {
      
         $this->authorize('update', $product, 'mohsin');
    //  if (Gate::allows('update-product', $product)) {
        $request->validate([
            'name' => 'required',
            'description' => 'nullable',
            'price' => 'required|numeric',
        ]);

        $product->update($request->all());
    //  }
    //  else {
    //     abort(403, 'Unauthorized this page');
    // }
        return redirect()->route('products.index')->with('success', 'Product updated successfully!');
    }

    public function destroy(Product $product)
    {
       
        $this->authorize('delete', $product);
          // if (Gate::allows('update-product', $product)) {
        $product->delete();
          //}
    //        else {
    //     abort(403, 'Unauthorized');
    // }
        return redirect()->route('products.index')->with('success', 'Product deleted successfully!');
    }
}
