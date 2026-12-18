<?php

namespace App\Http\Controllers\Admin;

use App\Models\footerlinks;
use App\Http\Controllers\Controller;
use Illuminate\Http\Request;

class footerlinksController extends Controller
{
    public function index(){
        $footerlinks = footerlinks::all();
        return view('admin.footerlinks.all', compact('footerlinks'));
    }

    public function add(){
        return view('admin.footerlinks.add');
    }

    public function store(Request $request){

        footerlinks::create([
            'page_name' => $request->get('page_name'),
            'page_link' => $request->get('page_link'),
            'position' => $request->get('position'),
        ]);

        return redirect()->route('footerlinks.all');

    }

    public function edit($id){
        $footerlink = footerlinks::findOrfail($id);
        return view('admin.footerlinks.edit', compact('footerlink'));
    }

    public function update(Request $request, $id){
        $forlinks = footerlinks::findOrfail($id);
        $forlinks->update([
            'page_name' => $request->get('page_name'),
            'page_link' => $request->get('page_link'),
            'position' => $request->get('position'),
        ]);
        return redirect()->route('footerlinks.all');
    }

    public function delete($id){
        $forlinks = footerlinks::findOrfail($id);
        $forlinks->delete();
        return redirect()->route('footerlinks.all');
    }

}
