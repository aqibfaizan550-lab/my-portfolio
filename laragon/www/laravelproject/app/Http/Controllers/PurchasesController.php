<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Purchase;
use Auth;
use App\Models\Supplier;
use App\Models\Category;
use App\Models\Product;
class PurchasesController extends Controller
{
    public function purchaseall(){
        $alldata = Purchase::orderBy('date', 'desc')->orderBy('id', 'DESC')->get();
        return view('admin.purchase.purchaseall', compact('alldata'));
    }

    public function purchasepending(){
        $alldata = Purchase::orderBy('date', 'desc')->orderBy('id', 'DESC')->where('status', '0')->get();
        return view('admin.purchase.purchasepending', compact('alldata'));
    }

    public function purchaseadd(){
        $supplier = Supplier::all();
        $category = category::all();
        $product = product::all();
 
        return view('admin.purchase.purchaseadd', compact('category', 'product', 'supplier'));
    }

    public function purchasestore(Request $request){
        if($request->category_id == Null){
            $notification = array(
                'message' => 'sorry you do not select any category',
                'alert-type' => 'error'
            );
            return redirect()->back()->with($notification);
        }else{
            $count_category = count($request->category_id);
            for ($i=0; $i < $count_category ; $i++) { 
                $purchase = new Purchase();
                $purchase->date = date('Y-m-d', strtotime($request->date[$i]));

                $purchase->purchase_no = $request->purchase_no[$i];
                $purchase->supplier_id = $request->supplier_id[$i];
                $purchase->category_id = $request->category_id[$i];
                $purchase->product_id = $request->product_id[$i];
                $purchase->buying_qty = $request->buying_qty[$i];
                $purchase->unit_price = $request->unit_price[$i];
                $purchase->buying_price = $request->buying_price[$i];
                $purchase->description = $request->description[$i];
                $purchase->created_by = Auth::user()->id;
                $purchase->updated_by = Auth::user()->id;
                $purchase->status = '0';
                $purchase->save();
            }
        }
        $notification = array(
                'message' => 'Data Saved Succesfully',
                'alert-type' => 'success'
            );
        return redirect()->route('all.purchase')->with($notification);


    }

    public function purchaseapproved($id){
        $purchase = Purchase::findOrFail($id);
        $product = Product::where('id', $purchase->product_id)->first();
        $purchase_qty = ((float)($purchase->buying_qty))+((float)($purchase->quatity));
        $product->quantity = $purchase_qty;

        if($product->Save()){
            Purchase::findOrFail($id)->update([
                'status' => '1'
            ]);

            $notification = array(
                'message' => 'Data Approved Succesfully',
                'alert-type' => 'success'
            );

            return redirect()->route('all.purchase')->with($notification);
        }
    }

    public function purchasedelete($id){
        Purchase::findOrFail($id)->delete();

        $notification = array(
            'message' => 'purchase deleted succesfully',
            'alert-type' => 'error'
        );
        return redirect()->back()->with($notification);
    }

    public function purchasedailyreport(){
        return view('admin.purchase.dailyreport');
    }

 
    public function purchasedatelyreport(Request $request)
    {
        if ($request->start_date && $request->end_date) {
            
            $startDate = date('Y-m-d', strtotime($request->start_date));
            $endDate = date('Y-m-d', strtotime($request->end_date));

            $alldata = purchase::whereBetween('date', [$startDate, $endDate])
                            ->orderBy('date', 'desc')
                            ->get();
        } else {
            $alldata = collect();
        }

        return view('admin.purchase.date_report_purchase', compact('alldata', 'startDate', 'endDate'));
    }

}
