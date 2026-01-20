<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Banner;
use Illuminate\Support\Str;
use Illuminate\Support\Facades\File;

class BannerController extends Controller
{
    public function index()
    {
        $banners = Banner::latest('id')->paginate(10);
        return view('backend.banner.index', compact('banners'));
    }

    public function create()
    {
        return view('backend.banner.create');
    }

    public function store(Request $request)
    {
        $validatedData = $request->validate([
            'title' => 'required|string|max:50',
            'description' => 'nullable|string',
            'photo' => 'required|image|mimes:jpeg,png,jpg,gif|max:2048',
            'status' => 'required|in:active,inactive',
        ]);

    //   use Illuminate\Support\Facades\File;

        if ($request->hasFile('photo')) {
            $file = $request->file('photo');
            $filename = time() . '_' . $file->getClientOriginalName();

            // Ensure folder exists
            $storagePath = public_path('storage/posts');
            if (!File::exists($storagePath)) {
                File::makeDirectory($storagePath, 0755, true);
            }

            // Move file
            $file->move($storagePath, $filename);

            // Save relative path in DB
            $validatedData['photo'] = 'storage/posts/' . $filename;
        }

        $validatedData['slug'] = $this->generateUniqueSlug($request->title);

        $banner = Banner::create($validatedData);

        return redirect()->route('banner.index')->with(
            $banner ? 'success' : 'error',
            $banner ? 'Banner successfully added' : 'Error occurred while adding banner'
        );
    }

    public function edit($id)
    {
        $banner = Banner::findOrFail($id);
        return view('backend.banner.edit', compact('banner'));
    }

    public function update(Request $request, $id)
    {
        $banner = Banner::findOrFail($id);

        $validatedData = $request->validate([
            'title' => 'required|string|max:50',
            'description' => 'nullable|string',
            'photo' => 'nullable|image|mimes:jpeg,png,jpg,gif|max:2048',
            'status' => 'required|in:active,inactive',
        ]);

        if ($request->hasFile('photo')) {
            $file = $request->file('photo');
            $filename = time() . '_' . $file->getClientOriginalName();

            // Ensure folder exists
            $storagePath = public_path('storage/banners');
            if (!File::exists($storagePath)) {
                File::makeDirectory($storagePath, 0755, true);
            }

            // Move new file
            $file->move($storagePath, $filename);

            // Delete old image if exists
            if ($banner->photo && File::exists(public_path($banner->photo))) {
                File::delete(public_path($banner->photo));
            }

            $validatedData['photo'] = 'storage/banners/' . $filename;
        } else {
            $validatedData['photo'] = $banner->photo;
        }

        $banner->update($validatedData);

        return redirect()->route('banner.index')->with('success', 'Banner successfully updated');
    }

    public function destroy($id)
    {
        $banner = Banner::findOrFail($id);

        // Delete photo if exists
        if ($banner->photo && File::exists(public_path($banner->photo))) {
            File::delete(public_path($banner->photo));
        }

        $banner->delete();

        return redirect()->route('banner.index')->with('success', 'Banner successfully deleted');
    }

    private function generateUniqueSlug($title)
    {
        $slug = Str::slug($title);
        if (Banner::where('slug', $slug)->exists()) {
            $slug .= '-' . date('ymdis') . '-' . rand(0, 999);
        }
        return $slug;
    }
}
