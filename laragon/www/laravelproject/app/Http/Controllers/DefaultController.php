<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Purchase;
use App\Models\Supplier;
use App\Models\Category;
use App\Models\Product;

class DefaultController extends Controller
{
    public function GetCategory(Request $request) {
        $supplier_id = $request->supplier_id;
        
        $allCategory = Product::with(['category'])
            ->where('supplier_id', $supplier_id)
            ->select('category_id')
            ->distinct()
            ->get();
            
        return response()->json($allCategory);
    }

    public function Getproduct(Request $request) {
        $category_id = $request->category_id;
        
        $allproduct = Product::where('category_id', $category_id)->get();
            
        return response()->json($allproduct);
    }

    public function productstock(Request $request){
        $product_id = $request->product_id;
        $stock = Product::where('id', $request->product_id)->first()->quantity;
        return response()->json($stock);
    }
}