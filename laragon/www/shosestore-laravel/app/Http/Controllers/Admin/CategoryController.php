<?php

namespace App\Http\Controllers\Admin;

use App\Models\Category;
use App\Http\Controllers\Controller;
use Illuminate\Http\Request;

class CategoryController extends Controller
{
    public function index(){
        $categories = Category::all();
        return view('admin.category.category', compact('categories'));
    }

    public function add(){
        return view('admin.category.add_category');
    }

    public function store(Request $request){

        Category::create([
            'title' => $request->get('title'), 
            'slug' => $request->get('slug'),

        ]);

        return redirect()->route('category.all');

    }

    public function edit($id){
        $category = Category::findOrFail($id);
        return view('admin.category.edit_category', compact('category'));
    }

    public function update(Request $request, $id){
        $category = Category::findOrFail($id);
        $category->update([
            'title' => $request->get('title'),
            'slug' => $request->get('slug'),
        ]);
        return redirect()->route('category.all');
    }

    public function delete($id){
        $category = Category::findOrFail($id);
        $category->delete();
        return redirect()->route('category.all');
    }

}
