<?php

namespace App\Http\Controllers\Admin;
use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\questionanswer;

class CustomerController extends Controller
{
    public function index(){
        $infos = questionanswer::all();
        return view('admin.customer.all', get_defined_vars());
    }

    public function read($id){
        $info = questionanswer::findOrFail($id);
        return view('admin.customer.read', get_defined_vars());
    }
}
