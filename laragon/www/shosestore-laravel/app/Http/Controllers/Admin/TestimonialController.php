<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\testimonials;
class testimonialController extends Controller
{
    public function index(){
        $testimonials = testimonials::all();
        return view('admin.testimonials.all', compact('testimonials'));
    }

    public function add(){
        return view('admin.testimonials.add');
    }

    public function store(Request $request){

        $data = $request->all();

        if($request->hasFile('customer_image')){
            $data['customer_image'] = $request->file('customer_image')->store('uploads', 'public');
        }

        testimonials::create($data);

        return redirect()->route('testimonials.all');
    }

    public function edit($id){
        $testimonials = testimonials::findOrFail($id);
        return view('admin.testimonials.edit', compact('testimonials'));
    }

    public function update(Request $request, $id){

        $testimonials = testimonials::findOrFail($id);
        $data = $request->all();

        if($request->hasFile('customer_image')){
            $data['customer_image'] = $request->file('customer_image')->store('uploads', 'public');
        }

        $testimonials->update($data);

        return redirect()->route('testimonials.all');
    }

    public function delete($id){
        $testimonials = testimonials::findOrFail($id);
        $testimonials->delete();
        return redirect()->route('testimonials.all');
    }

}
