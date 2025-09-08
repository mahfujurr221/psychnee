<?php

namespace App\Http\Controllers\backend;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\Banner;

class BannerController extends Controller
{
    public function __construct()
    {
        $this->middleware('auth');
        $this->middleware('can:list-banner')->only('index');
        $this->middleware('can:create-banner')->only('store');
        $this->middleware('can:edit-banner')->only('update');
        $this->middleware('can:delete-banner')->only('destroy');
    }

    public function index()
    {
        // dd('here');
        $banners = Banner::latest()->get();
        return view('backend.pages.banner.index', compact('banners'));
    }

    //create banner
    public function create()
    {
        return view('backend.pages.banner.create');
    }

    public function store(Request $request)
    {
        // dd($request->all());
        $request->validate([
            'title'       => 'nullable|string|max:255',
            'small_title' => 'nullable|string|max:255',
            'image'       => 'nullable|image|mimes:jpg,jpeg,png,webp|max:3072',
            'status'      => 'nullable|in:0,1',
        ]);

        $banner = new Banner();
        $banner->title       = $request->title;
        $banner->small_title = $request->small_title;
        $banner->status      = $request->status ?? 1;

        if ($request->hasFile('image')) {
            $image      = $request->file('image');
            $imageName  = time() . '.' . $image->extension();
            $destination = public_path('backend/assets/images/banners');

            if (!file_exists($destination)) {
                mkdir($destination, 0777, true);
            }
            $image->move($destination, $imageName);
            $banner->image = $imageName;
        }

        $banner->save();
        toast('Banner created successfully!', 'success');
        return back();
    }

    public function edit($id)
    {
        $banner = Banner::findOrFail($id);
        return view('backend.pages.banner.edit', compact('banner'));
    }

    public function update(Request $request, $id)
    {
        $banner = Banner::findOrFail($id);
        $banner->title       = $request->title;
        $banner->small_title = $request->small_title;
        $banner->status      = $request->status ?? $banner->status;

        $destination = public_path('backend/assets/images/banners');

        // Replace image if a new one is uploaded
        if ($request->hasFile('image_url')) {
            $image = $request->file('image_url');
            $imageName = time() . '.' . $image->extension();

            if (!file_exists($destination)) {
                mkdir($destination, 0777, true);
            }

            // delete old
            if ($banner->image && file_exists($destination . '/' . $banner->image)) {
                @unlink($destination . '/' . $banner->image);
            }

            // move new
            $image->move($destination, $imageName);
            $banner->image = $imageName;
        }

        $banner->save();
        toast('Banner updated successfully!', 'success');
        return back();
    }

        //destroy

        

}
