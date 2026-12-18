<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\unit;
use Auth;

class UnitController extends Controller
{
    public function unitall(){
        $unit = unit::latest()->get();
        return view('admin.unit.unitall', compact('unit'));
    }

    public function unitadd(){
        return view('admin.unit.unitadd');
    }

    public function unitstore(Request $request) 
    {
        $request->validate([
            'name' => 'required',
        ], [
            'name.required' => 'Please Enter Your Name',
        ]);

        Unit::insert([
            'name' => $request->name,
            'created_by' => Auth::user()->id,
            'updated_by' => Auth::user()->id,
        ]);

        $notification = [
            'message' => 'Unit added successfully',
            'alert-type' => 'success'
        ];

        return redirect()->route('unit.all')->with($notification);
    }

    
    public function unitedit($id){

        $editunit = Unit::findOrFail($id);
        return view('admin.unit.unitedit', compact('editunit'));
    }

    public function unitupdate(Request $request)
    {
        $request->validate([
            'name' => 'required'
        ], [
            'name.required' => 'Please Enter Your Name'
        ]);

        Unit::findOrFail($request->id)->update([
            'name' => $request->name,
        ]);

        $notification = [
            'message' => 'Unit updated successfully',
            'alert-type' => 'success'
        ];

        return redirect()->route('unit.all')->with($notification);
    }

    public function unitdelete($id){
        $supplier = unit::findOrFail($id)->delete();

        $notification = array(
            'message' => 'supplier Deleted successfully',
            'alert-type' => 'warning'
        );
        return redirect()->back()->with($notification);

    }

}
