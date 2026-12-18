<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\Category;

class Categorycontroller extends Controller
{
   public function index()
    {
        $searchTerm = request()->get('q') ?? '';
        $categories = Category::where('title', 'LIKE', "%$searchTerm%" )->latest()->paginate(15);
        return view("admin.category.index")
        ->with(compact('categories'));
    }

    public function create()
    {
        return view('admin.category.create');
    }

    public function store(request $request)
    {
        $request->validate([
            'title'=> 'required|string|max:100',
            'slug'=> 'required|string|max:100',
        ],[
            'title.required' => 'Title Should Not Be Empty',
            'slug.required' => 'Slug Should Not Be Empty',
        ]);


        Category::create([
            'title'=>$request->get('title'),
            'slug'=>$request->get('slug'),
            'description'=>$request->get('description'),
            'status'=>'DEACTIVE'
        ]);

        return redirect()->Route('category.all')
        ->with('created', 'Category Created Successfully.');
    }

    public function edit($id)
    {
        $category = Category::findOrFail($id);
        return view('admin.category.edit')
        ->with(compact('category'));
    }

    public function update(request $request, $id)
    {
        $category = Category::findOrFail($id);

        $request->validate([
            'title'=> 'required|string|max:100',
            'slug'=> 'required|string|max:100',
        ],[
            'title.required' => 'Title Should Not Be Empty',
            'slug.required' => 'Slug Should Not Be Empty',
        ]);

        $category->update([
            'title'=>$request->get('title'),
            'slug'=>$request->get('slug'),
            'description'=>$request->get('description'),
            'status'=>'DEACTIVE'
        ]);

        return redirect()->Route('category.all')
            ->with('updated', 'Category Updated Successfully.');
    }

    public function delete($id)
    {
        $category = Category::findOrFail($id);

        $category->delete();

        return redirect()->Route('category.all')
            ->with('deleted', 'Category Deleted Successfully.');
    }

    public function status($id) 
    {
        $category = Category::findOrFail($id);

        $newStatus = $category->status === 'ACTIVE' ? 'DEACTIVE' : 'ACTIVE';

        $category->update([
            'status'=>$newStatus
        ]); 

        return redirect()->Route('category.all')
            ->with('statusupdated', 'Category Status Updated Successfully.');
    }

}
