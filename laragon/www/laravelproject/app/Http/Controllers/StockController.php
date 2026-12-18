<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Stock;
use App\Models\Category;
use App\Models\Supplier;
use App\Models\Product;

class StockController extends Controller
{
    public function stockreport(){
        $alldata = Product::orderBy('supplier_id', 'asc')->orderBy('category_id', 'asc')->get();
        return view('admin.stock.stockreport', compact('alldata'));
    }

    public function stockreportpdf(){
        $alldata = Product::orderBy('supplier_id', 'asc')->orderBy('category_id', 'asc')->get();
        return view('admin.stock.stockreportpdf', compact('alldata'));
    }

    public function stockreportwise(){
        // Swapped models fixed here
        $supplier = Supplier::all();
        $category = Category::all();
        $products = Product::all();
        return view('admin.stock.stockreportwise', compact('supplier', 'products', 'category'));
    }

    public function stockreportwisepdf(Request $request)
    {
        if ($request->search_by == 'supplier') {
            
            $alldata = Product::with(['supplier', 'category'])
                        ->where('supplier_id', $request->supplier_id)
                        ->get();

        } elseif ($request->search_by == 'product') {

            $alldata = Product::with(['supplier', 'category'])
                        ->where('category_id', $request->category_id)
                        ->where('id', $request->product_id)
                        ->get();
        }

        return view('admin.stock.stckreportpdf', compact('alldata'));
    }

    


}