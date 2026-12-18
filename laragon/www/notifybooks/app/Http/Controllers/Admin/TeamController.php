<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\Team;
use File;
class TeamController extends Controller
{
    public function index()
    {
        $searchTerm = request()->get('q') ?? '';
        $teams = Team::where('fullname', 'LIKE', "%$searchTerm%")->latest()->paginate(15);
        return view('admin.team.index')
        ->with(compact('teams'));
    }

    public function create()
    {
        return view('admin.team.create');
    }

    public function store(request $request)
    {

        $request->validate([
            'fullname' =>       'required|string|max:100',
            'designation' =>    'required|string|max:100',
            'email' =>          'required|email|unique:team,email',
            'facebook_id' =>    'required|string|unique:team,facebook_id',
            'twitter_id' =>     'required|string|unique:team,twitter_id',
            'pinterest_id' =>   'required|string|unique:team,pinterest_id',
            'team_img' =>       'required|image|mimes:jpeg,jpg,png,gif|max:2048'
        ], [
            'fullname.required' => 'Fullname Should Not Be Empty',
            'designation.required' => 'Designation Should Not Be Empty',
            'email.required' => 'Email Should Not Be Empty',
            'facebook_id.required' => 'Facebook ID Should Not Be Empty',
            'twitter_id.required' => 'Twitter ID Should Not Be Empty',
            'pinterest_id.required' => 'Pinterest ID Should Not Be Empty',
            'team_img.required' => 'Team Image Should Not Be Empty',
            'team_img.image' => 'Team Image Should Be An Image',
            'team_img.mimes' => 'Please Enter Valid Image File.',
            'team_img.max' => 'Team Image Should Not Be Greater Than 2MB.'
        ]);


        $fileName = null;
        if(request()->hasfile('team_img')){
            $file = request()->file('team_img');
            $fileName = md5( $file->getClientOriginalName() ) . time() . '.' . 
            $file->getClientOriginalExtension();
            $file->move('./uploads/', $fileName);

        }

        Team::create([
            'fullname'=>$request->get('fullname'),
            'designation'=>$request->get('designation'),
            'telephone'=>$request->get('telephone'),
            'mobile'=>$request->get('mobile'),
            'email'=>$request->get('email'),
            'facebook_id'=>$request->get('facebook_id'),
            'twitter_id'=>$request->get('twitter_id'),
            'pinterest_id'=>$request->get('pinterest_id'),
            'profile_img'=>$request->get('profile_img'),
            'team_img'=>$fileName,
            'status'=>'DEACTIVE'
        ]);
        return redirect()->Route('team.all')
            ->with('created', 'Team Created Successfully.');
    }

    public function edit($id)
    {
        $team = Team::findOrFail($id);
        return view('admin.team.edit')
        ->with(compact('team'));
    }

    public function update(request $request, $id)
    {
        $team = Team::findOrFail($id);

          $request->validate([
            'fullname' =>       'required|string|max:100',
            'designation' =>    'required|string|max:100',
            'email' =>          'required|email',
            'facebook_id' =>    'required|string',
            'twitter_id' =>     'required|string',
            'pinterest_id' =>   'required|string'
        ], [
            'fullname.required' => 'Fullname Should Not Be Empty',
            'designation.required' => 'Designation Should Not Be Empty',
            'email.required' => 'Email Should Not Be Empty',
            'facebook_id.required' => 'Facebook ID Should Not Be Empty',
            'twitter_id.required' => 'Twitter ID Should Not Be Empty',
            'pinterest_id.required' => 'Pinterest ID Should Not Be Empty',
        ]);

        $currentImage = $team->team_img;
        $fileName = null;
        if(request()->hasfile('team_img')){
            $file = request()->file('team_img');
            $fileName = md5( $file->getClientOriginalName() ) . time() . '.' . 
            $file->getClientOriginalExtension();
            $file->move('./uploads/', $fileName);

        }

        $team->update([
            'fullname'=>$request->get('fullname'),
            'designation'=>$request->get('designation'),
            'telephone'=>$request->get('telephone'),
            'mobile'=>$request->get('mobile'),
            'email'=>$request->get('email'),
            'facebook_id'=>$request->get('facebook_id'),
            'twitter_id'=>$request->get('twitter_id'),
            'pinterest_id'=>$request->get('pinterest_id'),
            'profile_img'=>$request->get('profile_img'),
            'team_img'=> ($fileName) ? $fileName : $currentImage,
            'status '=>'DEACTIVE'
        ]);

        if($fileName)
        {
            if(File::exists('./uploads/'.$currentImage))
            {
                File::delete('./uploads/'.$currentImage);
            }
        }

        return redirect()->Route('team.all')
            ->with('updated', 'Team Updated Successfully.');
    }

    public function delete($id)
    {
        $team = Team::findOrFail($id);

        $currentImage = $team->team_img;

        $team->delete();

        if(File::exists('./uploads/'.$currentImage))
        {
            File::delete('./uploads/'.$currentImage);
        }
        return redirect()->Route('team.all')
            ->with('deleted', 'Team Deleted Successfully.');
    }

    public function status($id)
    {
        $team = Team::findOrFail($id);
        
        $newStatus = $team->status === 'ACTIVE' ? 'DEACTIVE' : 'ACTIVE';

        $team->update([
            'status'=>$newStatus
        ]);

        return redirect()->Route('team.all')
            ->with('statusupdated', 'Team Status Updated Successfully.');
    }

}
