<?php

namespace App\Http\Controllers;
use App\Models\Supplier;
use App\Models\unit; 
use App\Models\product; 
use App\Models\Category; 
use Auth;
use illuminate\Support\Carbon;


use Illuminate\Http\Request;

class ProductController extends Controller
{
    public function productall(){
        $product = Product::with(['supplier', 'category', 'unit'])->latest()->get();
        
        return view('admin.product.productall', compact('product'));
    } 
    public function productadd(){
        $category = Category::all();
        $supplier = Supplier::all();
        $unit = unit::all();

        return view('admin.product.productadd', compact('category', 'supplier', 'unit'));
    }

    public function productstore(Request $request){
        Product::insert([
            'name' => $request->name,
            'supplier_id' => $request->supplier_id,
            'category_id' => $request->category_id,
            'unit_id' => $request->unit_id,
            'quantity' => '0',
            'created_by' => Auth::user()->id,
            'updated_by' => Auth::user()->id,
            'created_at' => Carbon::now(),
        ]);

        $notification = [
            'message' => 'product inserted succesfully',
            'alert-type' => 'success'
        ];

        return redirect()->route('product.all')->with($notification);
    }

    public function productedit($id){
        $product = Product::findOrFail($id);
        $category = Category::all();
        $supplier = Supplier::all();
        $unit = unit::all();

        return view('admin.product.productedit', compact('category', 'product', 'supplier', 'unit'));

    }

    public function productupdate(Request $request){

        Product::findOrFail($request->id)->update([
            'name' => $request->name,
            'supplier_id' => $request->supplier_id,
            'category_id' => $request->category_id,
            'unit_id' => $request->unit_id,
            'quantity' => '0',
            'created_by' => Auth::user()->id,
            'updated_by' => Auth::user()->id,
            'created_at' => Carbon::now(),

        ]);

        $notification = array(
            'message' => 'product updated succesfully',
            'alert-type' => 'success',
        );

        return redirect()->route('product.all')->with($notification);
    }
    
    public function productdelete($id){
        Product::findOrFail($id)->delete();

        $notification = array(
            'message' => 'product deleted succesfully',
            'alert-type' => 'warning'
        );

        return redirect()->back()->with($notification);
    }
}
