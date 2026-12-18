<?php

namespace App\Http\Controllers\Admin;

use App\Models\footerinfo;
use App\Http\Controllers\Controller;
use App\Models\footerlinks;
use Illuminate\Http\Request;

class footerinfoController extends Controller
{
    public function index(){
        $footers = footerinfo::all();
        return view('admin.footerinfo.all', compact('footers'));
    }

    public function add(){
        return view('admin.footerinfo.add');
    }

    public function store(Request $request){

        $data = $request->all();
        footerinfo::create($data);

        return redirect()->route('footerinfo.all');

    }

    public function edit($id){
        $footerinfo = footerinfo::findOrFail($id);
        return view('admin.footerinfo.edit', compact('footerinfo'));
    }

    public function update(Request $request, $id){
        $footerinfo = footerinfo::findOrFail($id);
        $data = $request->all();
        
        $footerinfo->update($data);
        return redirect()->route('footerinfo.all');
    }

    public function delete($id){
        $footerinfo = footerinfo::findOrFail($id);
        $footerinfo->delete();
        return redirect()->route('footerinfo.all');
    }

}
