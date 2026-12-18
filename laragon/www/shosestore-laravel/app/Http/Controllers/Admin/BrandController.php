<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\Brand;
class brandController extends Controller
{
    public function index(){
        $brands = Brand::all();
        return view('admin.brand.all', compact('brands'));
    }

    public function add(){
        return view('admin.brand.add');
    }

    public function store(Request $request){

        $data = $request->all();

        if($request->hasFile('brand_image')){
            $data['brand_image'] = $request->file('brand_image')->store('uploads', 'public');
        }

        Brand::create($data);

        return redirect()->route('brand.all');
    }

    public function edit($id){
        $brand = Brand::findOrFail($id);
        return view('admin.brand.edit', compact('brand'));
    }

    public function update(Request $request, $id){

        $brand = Brand::findOrFail($id);
        $data = $request->all();

        if($request->hasFile('brand_image')){
            $data['brand_image'] = $request->file('brand_image')->store('uploads', 'public');
        }

        $brand->update($data);

        return redirect()->route('brand.all');
    }

    public function delete($id){
        $Brand = Brand::findOrFail($id);
        $Brand->delete();
        return redirect()->route('brand.all');
    }

}
