<?php

namespace App\Http\Controllers\Admin;
use App\Http\Controllers\Controller;
use App\Models\Slider;
use Illuminate\Http\Request;

class SliderController extends Controller
{
    public function index(){
        $sliders = slider::all();
        return view('admin.slider.slider', compact('sliders'));
    }

    public function add(){
        return view('admin.slider.add_slider');
    }

    public function edit($id){
        $slider = Slider::findOrFail($id);
        return view('admin.slider.edit_slider', compact('slider'));
    }

    public function store(Request $request)
    {
        $request->validate([
            'title'        => 'required',
            'keyword'      => 'required',
            'tagline'      => 'required',
            'slider_image' => 'required|image|mimes:jpeg,png,jpg,gif|max:2048',
        ]);

        $imagePath = null;
        if ($request->hasFile('slider_image')) {
            $imagePath = $request->file('slider_image')->store('uploads', 'public');
        }

        Slider::create([
            'title'        => $request->title,
            'keyword'      => $request->keyword,
            'tagline'      => $request->tagline,
            'slider_image' => $imagePath,
        ]);

        return redirect()->route('slider.all')->with('success', 'Slider added successfully!');
    }

    public function update(Request $request, $id) 
    {
        $slider = Slider::findOrFail($id);

        $request->validate([
            'title'        => 'required',
            'keyword'      => 'required',
            'tagline'      => 'required',
            'slider_image' => 'nullable|image|mimes:jpeg,png,jpg,gif|max:2048',
        ]);

        $imagePath = $slider->slider_image; // Purani image default rakhein

        if ($request->hasFile('slider_image')) {
            // Agar nayi image di hai toh purani delete bhi kar sakte hain agar zaroorat ho
            $imagePath = $request->file('slider_image')->store('uploads', 'public');
        }

        $slider->update([
            'title'        => $request->title,
            'keyword'        => $request->keyword,
            'tagline'        => $request->tagline,
            'slider_image' => $imagePath,
        ]);

        return redirect()->route('slider.all')->with('success', 'Slider updated successfully!');
    }
    public function delete($id){
        $slider = slider::findOrFail($id);
        $slider->delete();
        return redirect()->route('slider.all');
    }
}
