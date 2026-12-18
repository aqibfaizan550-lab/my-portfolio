<?php

namespace App\Http\Controllers\admin;

use App\Http\Controllers\Controller;
use App\Models\faq;
use App\Models\faqcategory; 
use Illuminate\Http\Request;

class FaqController extends Controller
{
    public function index(){
        $faqs = faq::all();
        return view('admin.faq.all', compact('faqs'));
    }

    public function add(){
        $categories = faqcategory::all();
        return view('admin.faq.add', compact('categories'));
    }

    public function store(Request $request){
        faq::create($request->all());
        return redirect()->route('faq.all')->with('success', 'Data successfully saved!');
    }

    public function edit($id){
        $faq = faq::findOrFail($id);
        $categories = faqcategory::all(); // Ensure case matches imported class

        return view('admin.faq.edit', compact('faq', 'categories'));
    }

    public function update(Request $request, $id){
        $faq = faq::findOrFail($id);
        $faq->update($request->all());

        return redirect()->route('faq.all');
    }

    public function delete($id){
        $faq = faq::findOrFail($id);
        $faq->delete();
        return redirect()->route('faq.all');
    }
}