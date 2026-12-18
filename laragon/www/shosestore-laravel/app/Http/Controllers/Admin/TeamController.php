<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\team;
class teamController extends Controller
{
    public function index(){
        $teams = team::all();
        return view('admin.team.all', compact('teams'));
    }

    public function add(){
        return view('admin.team.add');
    }

    public function store(Request $request){

        $data = $request->all();

        if($request->hasFile('team_image')){
            $data['team_image'] = $request->file('team_image')->store('uploads', 'public');
        }

        team::create($data);

        return redirect()->route('team.all');
    }

    public function edit($id){
        $team = team::findOrFail($id);
        return view('admin.team.edit', compact('team'));
    }

    public function update(Request $request, $id){

        $team = team::findOrFail($id);
        $data = $request->all();

        if($request->hasFile('team_image')){
            $data['team_image'] = $request->file('team_image')->store('uploads', 'public');
        }

        $team->update($data);

        return redirect()->route('team.all');
    }

    public function delete($id){
        $team = team::findOrFail($id);
        $team->delete();
        return redirect()->route('team.all');
    }

}
