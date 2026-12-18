<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request; 
use App\Models\Product;
use App\Models\Category;

class ProductController extends Controller
{
    public function index(){
        $products = Product::all();
        return view('admin.product.all', compact('products'));
    }

    public function add(){
        $categories = Category::all();
        return view('admin.product.add', compact('categories'));
    }

    public function store(Request $request){
        $data = $request->all();

        if($request->hasFile('product_image')){
            $data['product_image'] = $request->file('product_image')->store('uploads', 'public');
        }

        Product::create($data);

        return redirect()->route('product.all');

    }

    public function edit($id){
        $categories = Category::all();
        $alldata = Product::where('id', $id)->first();

        return view('admin.product.edit', compact('alldata', 'categories'));
    }

    public function update(Request $request, $id){
        $product = Product::findOrFail($id);

        $data = $request->all();

        if($request->hasFile('product_image')){
            $data['product_image'] = $request->file('product_image')->store('uploads', 'public');
        }

        $product->update($data);

    $products = Product::with('category')->get();
    return view('admin.product.all', compact('products'));
    }

    public function delete($id){
        $Product = Product::findOrFail($id);
        $Product->delete();
        return redirect()->back();

    }
}

