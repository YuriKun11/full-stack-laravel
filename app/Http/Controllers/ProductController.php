<?php

namespace App\Http\Controllers;

use App\Models\Product;
use Illuminate\Http\Request;

class ProductController extends Controller
{
    //display data
    public function index(){
        $products = Product::all(); // fetch all rows
        return view('welcome', compact('products'));
    }

    // show form
    public function create(){
        return view('products.create');
    }
    // store data
    public function store(Request $request){
        $request->validate([
            'name' => 'required|string',
            'age' => 'required|integer',
        ]);
        
        Product::create([
            'name' => $request->name,
            'age' => $request->age,
        ]);
        
        return redirect()->back()->with('success', 'Product added successfully!');
    }
    //Delete data
    public function destroy($id) {
        $product = Product::findOrFail($id);
        $product->delete();
        return redirect()->route('products.index')->with('success delete', 'Product deleted successfully!');
    }
    
    //Edit data
    public function edit($id){
        $product = Product::findOrFail($id);
        return view('products.edit', compact('product'));
    }
    //Update data
    public function update($id, Request $request){
        $request->validate(['name' => 'required|string|max:255', 'age' => 'required|integer',]);
        $product = Product::findOrFail($id);
       
        $product->update([
            'name' => $request->name,
            'age' => $request->age,
        ]);
        
        return redirect()->route('products.index')->with('success edit', 'Product updated successfully!');
    }
    
}
