<?php

namespace App\Http\Controllers;
use App\Models\Category;
use Auth;
use Illuminate\Http\Request;

class CategoryController extends Controller
{
    public function categoryall(){
        $category = category::latest()->get();
        return view('admin.category.categoryall', compact('category'));
    }

    public function categoryadd(){
        return view('admin.category.categoryadd');
    }

    public function categorystore(Request $request) 
    {
        $request->validate([
            'name' => 'required',
        ], [
            'name.required' => 'Please Enter Your Name',
        ]);

        category::insert([
            'name' => $request->name,
            'created_by' => Auth::user()->id,
            'updated_by' => Auth::user()->id,
        ]);

        $notification = [
            'message' => 'category added successfully',
            'alert-type' => 'success'
        ];

        return redirect()->route('category.all')->with($notification);
    }

    
    public function categoryedit($id){

        $editcategory = Category::findOrFail($id);
        return view('admin.category.categoryedit', compact('editcategory'));
    }


    public function categoryupdate(Request $request)
    {
        $request->validate([
            'name' => 'required'
        ], [
            'name.required' => 'Please Enter Your Name'
        ]);

        Category::findOrFail($request->id)->update([
            'name' => $request->name,
        ]);

        $notification = [
            'message' => 'Category updated successfully',
            'alert-type' => 'success'
        ];

        return redirect()->route('category.all')->with($notification);
    }

    public function categorydelete($id){
        $supplier = Category::findOrFail($id)->delete();

        $notification = array(
            'message' => 'supplier Deleted successfully',
            'alert-type' => 'warning'
        );
        return redirect()->back()->with($notification);

    }

    
}
