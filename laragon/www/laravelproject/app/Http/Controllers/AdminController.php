<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\hash;
use App\Models\User;

class AdminController extends Controller
{


 public function profile(){
    $id = Auth::user()->id;
    $admindata = user::find($id);
    $auth = Auth::user();
    return view('admin.admin_profile_view', compact('auth'));
 }   
 public function Editprofile(){
    $id = Auth::user()->id;
    $auth = Auth::user();
    $editdata = user::find($id);
    return view('admin.admin_edit_profile_view', compact('editdata', 'auth'));
 }

 public function storeprofile(Request $request){
   $id = Auth::user()->id;
   $data = user::find($id);
   $data->name = $request->name;
   $data->email = $request->email;
   $data->username = $request->username;

   if($request->hasfile('profile_image')){
      $file = $request->file('profile_image');

      $filename = time().$file->getClientOriginalName();
      $file->move(public_path('upload/admin_image'), $filename);
      $data['profile_image'] = $filename;
   }

   $notification = array(
      'message' => 'Profile updated succesfully',
      'alert-type' => 'success'
   );

   $data->save();
   return redirect()->route('admin.profile')->with($notification);
 }

 public function changepassword(){
    return view('admin.admin_change_passsword');
 }

  public function updatepassword(Request $request){
      $request->validate([
         'old_password' => 'required',
         'new_password' => 'required',
         'confirm_password' => 'required|same:new_password',
      ]);

      $hashedpassword = Auth::user()->password;

      if(Hash::check($request->old_password,$hashedpassword)){
         $user = user::find(Auth::id());
         $user->password = bcrypt($request->new_password);
         $user->save();

         session()->flash('message', 'password updated succesfully');
         return redirect()->back();

      }else{
         session()->flash('message', 'Old Password not matched');
         return redirect()->back();
      }
  }

}
