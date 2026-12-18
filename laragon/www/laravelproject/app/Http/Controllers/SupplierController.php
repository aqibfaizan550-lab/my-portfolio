<?php

namespace App\Http\Controllers;
use App\Models\Supplier;
use Illuminate\Http\Request;
use Auth;
use illuminate\Support\Carbon;
class SupplierController extends Controller
{
    public function supplierall(){
        $supplier = Supplier::latest()->get();
        return view('admin.supplier.supplierall',compact('supplier'));
    }

    public function addsupplier(){
        return view('admin.supplier.addsupplier');
    } 

    public function storesupplier(Request $request) {
        supplier::insert([
            'name' => $request->name,
            'mobile_no' => $request->mobile_no, 
            'email' => $request->email,
            'adress' => $request->adress,
            'created_by' => Auth::user()->id,
            'updated_by' => Auth::user()->id, 
            'created_at' => Carbon::now(),
        ]);

        $notification = array(
            'message' => 'supplier inserted successfully',
            'alert-type' => 'success'
        );
        return redirect()->route('all.supplier')->with($notification);
    }

    public function editsupplier($id){
        $supplier = supplier::findOrFail($id);

        return view('admin.supplier.editsupplier', compact('supplier'));
    }

    public function updatesupplier(Request $request, $id) {
    supplier::findOrFail($id)->update([
        'name' => $request->name,
        'mobile_no' => $request->mobile_no, 
        'email' => $request->email,
        'adress' => $request->adress,
        'created_by' => Auth::user()->id,
        'updated_by' => Auth::user()->id, 
        'updated_at' => Carbon::now(),
    ]);

    $notification = array(
        'message' => 'supplier Updated successfully',
        'alert-type' => 'success'
    );
    return redirect()->route('all.supplier')->with($notification);
    }

    public function deletesupplier($id){
        $supplier = Supplier::findOrFail($id)->delete();

        $notification = array(
            'message' => 'supplier Deleted successfully',
            'alert-type' => 'warning'
        );
        return redirect()->back()->with($notification);

    }
    
}
