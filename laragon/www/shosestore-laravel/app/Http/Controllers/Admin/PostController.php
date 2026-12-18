<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request; 
use App\Models\post;
use App\Models\user;
use Auth;
use App\Models\Category;

class postController extends Controller
{
    public function index(){
        $posts = post::with(['user', 'category'])->get();
        return view('admin.post.all', compact('posts'));
    }

    public function add(){
        $categories = Category::all();
        $users = user::all();
        return view('admin.post.add', compact('categories', 'users'));
    }

    public function store(Request $request){
        $data = $request->all();

        if($request->hasFile('post_image')){
            $data['post_image'] = $request->file('post_image')->store('uploads', 'public');
        }

        $data['created_by'] = Auth::id();

        post::create($data);

        return redirect()->route('post.all');

    }

    public function edit($id){
        $categories = Category::all();
        $post = post::where('id', $id)->first();

        return view('admin.post.edit', compact('post', 'categories'));
    }

    public function update(Request $request, $id){
        $post = post::findOrFail($id);

        $data = $request->all();

        if($request->hasFile('post_image')){
            $data['post_image'] = $request->file('post_image')->store('uploads', 'public');
        }

        $post->update($data);

    $posts = post::with('category')->get();
    return view('admin.post.all', compact('posts'));
    }

    public function delete($id){
        $post = post::findOrFail($id);
        $post->delete();
        return redirect()->back();

    }
}

