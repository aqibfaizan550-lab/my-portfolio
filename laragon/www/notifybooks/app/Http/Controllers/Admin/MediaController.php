<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\Media;
use File;

class MediaController extends Controller
{
    public function index() {

        $searchTerm = request()->get('q') ?? '';
        $medias = Media::where('title', 'LIKE', "%$searchTerm%")->latest()->paginate(15);
        return view("admin.media.index")
        ->with(compact('medias'));
    }

    public function create(Request $request) {
        return view("admin.media.create");
    }

    public function store(Request $request) 
    {    

        $request->validate([
            'title'=> 'required|string|max:100',
            'slug'=> 'required|string|max:100',
            'media_type'=> 'not_in:none',
            'media_img' => 'required|image|mimes:jpeg,jpg,png,gif|max:2048'
        ],[
            'title.required' => 'Title Should Not Be Empty.',
            'slug.required' => 'Slug Should Not Be Empty.',
            'media_type.not_in' => 'Please Select Media Type',
            'media_img.required' => 'Media Image Should Not Be Empty.',
            'media_img.image' => 'Media Image Should Be An Image.',
            'media_img.mimes' => 'Please Enter Valid Image File.',
            'media_img.max' => 'Media Image Should Not Be Greater Than 2MB.'
        ]);

        $fileName = null;
        if(request()->hasFile('media_img')) {
            $file = request()->file('media_img');
            $fileName = md5($file->getClientOriginalName()) . time() . '.' . $file->getClientOriginalExtension();
            $file->move('./uploads/', $fileName);
        }

          Media::create([
            'title'=>$request->get('title'),
            'slug'=>$request->get('slug'),
            'media_type'=>$request->get('media_type'),
            'description'=>$request->get('description'),
            'media_img'=> $fileName,
            'status'=>'DEACTIVE'
        ]);

     

        return redirect()->Route('media.all')
        ->with('created', 'Media Created Successfully.');
        
    }

    public function edit($id) {
        $media = Media::findOrFail($id);
        return view("admin.media.edit")
        ->with(compact('media'));
    }

    public function update(request $request, $id) {
        $media = Media::findOrFail($id);

        $request->validate([
            'title'=> 'required|string|max:100',
            'slug'=> 'required|string|max:100',
            'media_type'=> 'not_in:none',
        ],[
            'title.required' => 'Title Should Not Be Empty.',
            'slug.required' => 'Slug Should Not Be Empty.',
            'media_type.not_in' => 'Please Select Media Type',
        ]);

        $currentImage = $media->media_img;
        $fileName = null;
        if(request()->hasFile('media_img')) {
            $file = request()->file('media_img');
            $fileName = md5($file->getClientOriginalName()) . time() . '.' . $file->getClientOriginalExtension();
            $file->move('./uploads/', $fileName);
        }

        $media->update([
            'title'=>$request->get('title'),
            'slug'=>$request->get('slug'),
            'media_type'=>$request->get('media_type'),
            'description'=>$request->get('description'),
            'media_img'=> ($fileName) ? $fileName : $currentImage,
            'status'=>'DEACTIVE'
        ]);

         if($fileName) {
            if (File::exists('./uploads/' . $currentImage)) {
                File::delete('./uploads/' . $currentImage);
            }
        }

        return redirect()->Route('media.all')
            ->with('updated', 'Media Updated Successfully.');
        
    }

    public function delete($id) {
        $media = Media::findOrFail($id);

        $currentImage = $media->media_img;

        $media->delete();

        if (File::exists('./uploads/' . $currentImage)) {
                File::delete('./uploads/' . $currentImage);
        }

        return redirect()->Route('media.all')
            ->with('deleted', 'Media Deleted Successfully.');
    }

    public function status($id) {

        $media = Media::findOrFail($id);

        $newStatus = $media->status === 'ACTIVE' ? 'DEACTIVE' : 'ACTIVE';

        $media->update([
            'status'=>$newStatus
        ]);

        return redirect()->Route('media.all')
        ->with('statusupdated', 'Media Status Updated Successfully.');
        
        

    }
}
