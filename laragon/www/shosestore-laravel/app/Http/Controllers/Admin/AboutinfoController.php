<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\aboutinfo;
class aboutinfoController extends Controller
{
    public function index(){
        $aboutinfos = aboutinfo::all();
        return view('admin.aboutinfo.all', compact('aboutinfos'));
    }

    public function add(){
        return view('admin.aboutinfo.add');
    }

    public function store(Request $request){
        $request->validate([
            'our_mission' => 'nullable|string',
            'our_vision'  => 'nullable|string',
            'who_we_are'   => 'nullable|string',
        ]);

        aboutinfo::create([
            'our_mission' => $request->our_mission,
            'our_vision'  => $request->our_vision,
            'who_we_are'   => $request->who_we_are,
        ]);

        return redirect()->route('aboutinfo.all')->with('success', 'Data successfully saved!');
    }
    public function edit($id){
        $aboutinfo = aboutinfo::findOrFail($id);
        return view('admin.aboutinfo.edit', compact('aboutinfo'));
    }

    public function update(Request $request, $id){

        $aboutinfo = aboutinfo::findOrFail($id);
        $data = $request->all();


        $aboutinfo->update($data);

        return redirect()->route('aboutinfo.all');
    }

    public function delete($id){
        $aboutinfo = aboutinfo::findOrFail($id);
        $aboutinfo->delete();
        return redirect()->route('aboutinfo.all');
    }

}
