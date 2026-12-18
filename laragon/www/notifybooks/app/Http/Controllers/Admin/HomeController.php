<?php

namespace App\Http\Controllers\Admin;

use Illuminate\Support\Facades\Hash;
use Illuminate\Http\Request;
use App\Http\Controllers\Controller;
use App\Rules\MatchOldPassword;
use App\Models\User;
use File;
use Auth;

class HomeController extends Controller
{
    public function profile() {
        return view('admin.backend_profile.profile');
    }

    public function profile_update(Request $request) {
        $user = Auth()->user();

        $fileName = null;
        if (request()->hasFile('user_img')) 
        {
            $file = request()->file('user_img');
            $fileName = md5($file->getClientOriginalName()) . time() . '.' . $file->getClientOriginalExtension();
            $file->move('./uploads/', $fileName);

            File::delete('./uploads/' . $user->user_img);
        }

        $data = $request->all();
        $data['user_img'] = $fileName;
        $user->update($data);

        return redirect()->back();
    }

    public function update_password(Request $request)
    {
        $request->validate([
            'current_password' => ['required', new MatchOldPassword],
            'new_password' => ['required'],
            'new_confirm_password' => ['same:new_password'],
        ]);

        User::find(auth()->user()->id)->update([
            'password'=> Hash::make($request->new_password)
        ]);
        return response()->json(['status' => TRUE, 'msg' => 'Password updated successfully!']);
        // return redirect()->back();
    }
}
