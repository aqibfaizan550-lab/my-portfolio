<?php

namespace App\Http\Controllers\Admin;
use App\Models\Contact;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;

class ContactController extends Controller
{
    public function index(){
        $contacts = Contact::all();
        return view('admin.contact.all', get_defined_vars());
    }

    public function add(){
        return view('admin.contact.add');
    }
    public function store(Request $request){
        $data = $request->all();
        Contact::create($data);
        return redirect()->route('contact.all');
    }

    public function edit($id){
        $contact = Contact::findOrFail($id);
        return view('admin.contact.edit', get_defined_vars());
    }

    public function update(Request $request, $id){
        $data = $request->all();
        $contact = Contact::findOrFail($id);
        $contact->update($data);
        return redirect()->route('contact.all');
    }

    public function delete($id){
        $contact = Contact::findOrFail($id);
        $contact->delete();
        return redirect()->route('contact.all');
    }

}
