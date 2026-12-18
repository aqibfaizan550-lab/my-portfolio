<?php

namespace App\Http\Controllers\Admin;

use App\Models\Copyright;
use App\Http\Controllers\Controller;
use Illuminate\Http\Request;

class CopyrightController extends Controller
{
    public function index(){
        $copyrights = Copyright::all();
        return view('admin.copyright.all', compact('copyrights'));
    }

    public function add(){
        return view('admin.copyright.add');
    }

    public function store(Request $request){

        $data = $request->all();

        Copyright::create(
            $data
        );

        return redirect()->route('copyright.all');

    }

    public function edit($id){
        $Copyright = Copyright::findOrFail($id);
        return view('admin.copyright.edit', compact('Copyright'));
    }

    public function update(Request $request, $id){
        $Copyright = Copyright::findOrFail($id);
        $data = $request->all();
        $Copyright->update(
            $data
        );
        return redirect()->route('copyright.all');
    }

    public function delete($id){
        $Copyright = Copyright::findOrFail($id);
        $Copyright->delete();
        return redirect()->route('copyright.all');
    }

}
