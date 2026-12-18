<?php

namespace App\Http\Controllers\admin;

use App\Http\Controllers\Controller;
use App\Models\faqcategory;
use Illuminate\Http\Request;

class FaqcategoriesController extends Controller
{
       public function index(){
        $faq_categories = faqcategory::all();
        return view('admin.faq_categories.all', get_defined_vars());
    }

    public function add(){
        return view('admin.faq_categories.add');
    }

    public function store(Request $request){
        $data = $request->all();
        faqcategory::create($data);

        return redirect()->route('faqcategories.all')->with('success', 'Data successfully saved!');
    }
    public function edit($id){
        $faqcategories = faqcategory::findOrFail($id);
        return view('admin.faq_categories.edit', get_defined_vars());
    }

    public function update(Request $request, $id){

        $faq_categories = faqcategory::findOrFail($id);
        $data = $request->all();


        $faq_categories->update($data);

        return redirect()->route('faqcategories.all');
    }

    public function delete($id){
        $faq_categories = faqcategory::findOrFail($id);
        $faq_categories->delete();
        return redirect()->route('faqcategories.all');
    }
}
