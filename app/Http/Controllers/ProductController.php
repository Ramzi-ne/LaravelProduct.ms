<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Product;

class ProductController extends Controller
{
    /*
     * Display a listing of the resource.
     */
    public function index()
    {
        $products =  Product::all();
        return view('products.index', compact('products'));
    }
 
    /*
     * Show the form for creating a new resource.
     */
    public function create()
    {
        return view('products.create');
    }

    /*
     * Store a newly created resource in storage.
     */
    // public function store(Request $request)
    // {
    //     $data = $request->validate([
    //     'name' => 'required|string|min:3',
    //     'price' => 'required|numeric|gt:0',   
    //     'discription' => 'required|string|min:10',
    //       ]);
    //        Product::create($data);
    //       return redirect()->route('products.index')->with('success', '  Product added successfully');


        


    // }


    public function store(Request $request)
{
    $request->validate([
        'name' => 'required|string|max:255',
        'price' => 'required|numeric',
        'discription' => 'nullable|string',
    ]);

    Product::create($request->all());

    return redirect()->route('products.index')->with('success', 'Product created successfully.');
}

    /*
     * Display the specified resource.
     */
    public function show(Product $product) {
         return view('products.show', compact('product'));
      }

    /*
     * Show the form for editing the specified resource.
     */
    public function edit(Product $product)
    {
        return view('products.edit', compact('product'));
    }

    /*
     * Update the specified resource in storage.
     */
    public function update(Request $request, Product $product)
    {
        $data = $request->validate([
        'name' => 'required|string|min:3',
        'price' => 'required|numeric|gt:0',
        'discription' => 'required|string|min:10',
         ]);
         $product->update($request->all());
         return redirect()->route('products.index')->with('success', 'Product updated successfully  ');
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(Product $product)
    {
        $product->delete();
       return redirect()->route('products.index')->with('success', ' Product deleted successfully ');
    }
}