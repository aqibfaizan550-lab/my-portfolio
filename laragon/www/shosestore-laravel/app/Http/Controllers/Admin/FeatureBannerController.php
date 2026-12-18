<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\FeatureBanner;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;

class FeatureBannerController extends Controller
{
    // 1. All Banners View
    public function all()
    {
        $banners = FeatureBanner::all();
        return view('admin.feature_banner.all', compact('banners'));
    }

    // 2. Add Form Page
    public function add()
    {
        return view('admin.feature_banner.add');
    }

    // 3. Store / Insert
    public function store(Request $request)
    {
        $request->validate([
            'banner_type'   => 'required|unique:feature_banners,banner_type',
            'title'         => 'required|string|max:255',
            'image'         => 'required|image|mimes:jpeg,png,jpg,webp|max:2048',
        ]);

        $imagePath = null;
        if ($request->hasFile('image')) {
            $imagePath = $request->file('image')->store('feature_banners', 'public');
        }

        FeatureBanner::create([
            'banner_type'   => $request->banner_type,
            'subtitle'      => $request->subtitle,
            'title'         => $request->title,
            'discount_text' => $request->discount_text,
            'button_text'   => $request->button_text ?? 'SHOP NOW',
            'button_link'   => $request->button_link,
            'image'         => $imagePath,
            'status'        => $request->status ?? 1,
        ]);

        return redirect()->route('admin.feature_banner.all')->with('success', 'Feature Banner Added Successfully!');
    }

    // 4. Edit Form Page
    public function edit($id)
    {
        $banner = FeatureBanner::findOrFail($id);
        return view('admin.feature_banner.edit', compact('banner'));
    }

    // 5. Update Data
    public function update(Request $request, $id)
    {
        $banner = FeatureBanner::findOrFail($id);

        $request->validate([
            'title' => 'required|string|max:255',
            'image' => 'nullable|image|mimes:jpeg,png,jpg,webp|max:2048',
        ]);

        if ($request->hasFile('image')) {
            if ($banner->image && Storage::disk('public')->exists($banner->image)) {
                Storage::disk('public')->delete($banner->image);
            }
            $banner->image = $request->file('image')->store('feature_banners', 'public');
        }

        $banner->subtitle      = $request->subtitle;
        $banner->title         = $request->title;
        $banner->discount_text = $request->discount_text;
        $banner->button_text   = $request->button_text;
        $banner->button_link   = $request->button_link;
        $banner->status        = $request->status ?? 1;
        $banner->save();

        return redirect()->route('admin.feature_banner.all')->with('success', 'Feature Banner Updated Successfully!');
    }

    // 6. Delete Data
    public function delete($id)
    {
        $banner = FeatureBanner::findOrFail($id);
        if ($banner->image && Storage::disk('public')->exists($banner->image)) {
            Storage::disk('public')->delete($banner->image);
        }
        $banner->delete();

        return redirect()->back()->with('success', 'Feature Banner Deleted Successfully!');
    }
}