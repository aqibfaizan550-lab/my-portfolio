<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Projects;
use Illuminate\Http\Request;

class ProjectsController extends Controller
{
    public function onSelectThree(){
        $result = Projects::limit(3)->get();
        return $result;
    }

    public function onSelectAll(){
        $result = Projects::latest()->get();
        return $result;
    }

    public function ProjectDetails($id){
        // URL se jo $id aa rahi hai usay yahan receive karein
        $result = Projects::where('id', $id)->get();
        return $result;
    }
}
