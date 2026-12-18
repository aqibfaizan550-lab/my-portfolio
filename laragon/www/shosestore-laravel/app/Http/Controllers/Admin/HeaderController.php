<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\Header;
class HeaderController extends Controller
{
    public function index(){
        $headers = Header::all();
        return view('admin.header.header', compact('headers'));
    }

    public function add(){
        return view('admin.header.add_header');
    }

    public function store(Request $request){
        $request->validate([
            'phone_number' => 'required|max:100|string',
            'logo' => 'required|image|mimes:jpeg,png,jpg,gif|max:2048',
        ]);

        $data = $request->all();

        if($request->hasFile('logo')){
            $data['logo'] = $request->file('logo')->store('uploads', 'public');
        }

        Header::create($data);

        return redirect()->route('header.all');
    }

    public function edit($id){
        $header = Header::findOrFail($id);
        return view('admin.header.edit_header', compact('header'));
    }

    public function update(Request $request, $id){

        $header = Header::findOrFail($id);
        $data = $request->all();

        if($request->hasFile('logo')){
            $data['logo'] = $request->file('logo')->store('uploads', 'public');
        }

        $header->update($data);

        return redirect()->route('header.all');
    }

    public function delete($id){
        $Header = Header::findOrFail($id);
        $Header->delete();
        return redirect()->route('header.all');
    }

}
