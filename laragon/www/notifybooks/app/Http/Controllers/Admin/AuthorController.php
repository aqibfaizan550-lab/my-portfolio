<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\Author;
use File;

class AuthorController extends Controller
{
    public function index()
    {
        $searchTerm = request()->get('q') ?? '';
        $authors = Author::where('title', 'LIKE', "%$searchTerm%")->latest()->paginate(15);
        return view('admin.author.index')
            ->with(compact('authors'));
    }

    public function create()
    {
        return view('admin.author.create');
    }

    public function store(Request $request)
    {
        $request->validate([
            'title' => 'required|string|max:100',
            'slug' => 'required|string|max:100',
            'designation' => 'required|string|max:100',
            'dob' => 'required',
            'country' => 'not_in:none',
            'email' => 'required|email|unique:author,email',
            'author_img' => 'required|image|mimes:jpeg,png,jpg,gif|max:2048'
        ], [
            'title.required' => 'Title should not be empty!',
            'slug.required' => 'Slug should not be empty!',
            'designation.required' => 'Designation should not be empty!',
            'dob.required' => 'Date of birth should not be empty!',
            'country.not_in' => 'Please select a country!',
            'email.required' => 'Email should not be empty!',
            'email.email' => 'Please enter a valid email address!',
            'email.unique' => 'This email address is already exist!',
            'author_img.required' => 'Author image should not be empty!',
            'author_img.image' => 'Author image should be an image!',
            'author_img.mimes' => 'Author image should be a valid image file!',
            'author_img.max' => 'Author image should not be greater than 2MB!'
        ]);


        $fileName = null;
        if (request()->hasFile('author_img')) 
        {
            $file = request()->file('author_img');
            $fileName = md5($file->getClientOriginalName()) . time() . '.' . $file->getClientOriginalExtension();
            $file->move('./uploads/', $fileName);            
        }

        Author::create([
            'title' => $request->get('title'),
            'slug' => $request->get('slug'),
            'designation' => $request->get('designation'),
            'dob' => $request->get('dob'),
            'country' => $request->get('country'),
            'email' => $request->get('email'),
            'phone' => $request->get('phone'),
            'description' => $request->get('description'),
            'author_feature' => $request->get('author_feature'),
            'facebook_id' => $request->get('facebook_id'),
            'twitter_id' => $request->get('twitter_id'),
            'youtube_id' => $request->get('youtube_id'),
            'pinterest_id' => $request->get('pinterest_id'),
            'status' => 'DEACTIVE',
            'author_img' => $fileName,
        ]);

        return redirect()->route('author.all')
            ->with('created', 'Author created successfully.');
    }

    public function edit($id)
    {
        $author = Author::findOrFail($id);
        return view('admin.author.edit')
            ->with(compact('author'));
    }

    public function update(Request $request, $id)
    {
        $author = Author::findOrFail($id);
        
        $request->validate([
            'title' => 'required|string|max:100',
            'slug' => 'required|string|max:100',
            'designation' => 'required|string|max:100',
            'dob' => 'required',
            'country' => 'not_in:none',
            'email' => 'required|email'
        ], [
            'title.required' => 'Title should not be empty!',
            'slug.required' => 'Slug should not be empty!',
            'designation.required' => 'Designation should not be empty!',
            'dob.required' => 'Date of birth should not be empty!',
            'country.not_in' => 'Please select a country!',
            'email.required' => 'Email should not be empty!',
            'email.email' => 'Please enter a valid email address!',
        ]);

        $currentImage = $author->author_img;
        $fileName = null;
        if (request()->hasFile('author_img')) 
        {
            $file = request()->file('author_img');
            $fileName = md5($file->getClientOriginalName()) . time() . '.' . $file->getClientOriginalExtension();
            $file->move('./uploads/', $fileName);            
        }

        $author->update([
            'title' => $request->get('title'),
            'slug' => $request->get('slug'),
            'designation' => $request->get('designation'),
            'dob' => $request->get('dob'),
            'country' => $request->get('country'),
            'email' => $request->get('email'),
            'phone' => $request->get('phone'),
            'description' => $request->get('description'),
            'author_feature' => $request->get('author_feature'),
            'facebook_id' => $request->get('facebook_id'),
            'twitter_id' => $request->get('twitter_id'),
            'youtube_id' => $request->get('youtube_id'),
            'pinterest_id' => $request->get('pinterest_id'),
            'author_img' => ($fileName) ? $fileName : $currentImage
        ]);

        if($fileName) {
            if (File::exists('./uploads/' . $currentImage)) {
                File::delete('./uploads/' . $currentImage);
            }
        }

        return redirect()->route('author.all')
            ->with('updated', 'Author updated successfully.');
    }

    public function delete($id)
    {
        $author = Author::findOrFail($id);

        $currentImage = $author->author_img;

        $author->delete();

        if (File::exists('./uploads/' . $currentImage)) {
            File::delete('./uploads/' . $currentImage);
        }

        return 'true';
    }

    public function status($id) {
        sleep(1);
        $author = Author::findOrFail($id);

        $newStatus = $author->status === 'ACTIVE' ? 'DEACTIVE' : 'ACTIVE';

        $author->update([
            'status' => $newStatus
        ]);
        
        return $newStatus;
    }

    public function active_all_status(Request $request) {
        $checkAll = $request->get('checkAll');
        foreach ($checkAll as $id) {
            echo Author::where('id', $id)->update([
                'status' => 'ACTIVE'
            ]);
        }
    }

    public function deactive_all_status(Request $request) {
        $checkAll = $request->get('checkAll');
        foreach ($checkAll as $id) {
            echo Author::where('id', $id)->update([
                'status' => 'DEACTIVE'
            ]);
        }
    }

    public function delete_all(Request $request) {
        $checkAll = $request->get('checkAll');
        foreach ($checkAll as $id) {
            echo Author::where('id', $id)->delete();
        }
    }

}
