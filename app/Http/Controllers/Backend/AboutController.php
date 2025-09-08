<?php

namespace App\Http\Controllers\Backend;

use App\Http\Controllers\Controller;
use App\Models\About;
use Illuminate\Http\Request;

class AboutController extends Controller
{
    public function __construct()
    {
        $this->middleware('auth');
        $this->middleware('can:list-about-us')->only('index');
        $this->middleware('can:create-about-us')->only('store');
        $this->middleware('can:edit-about-us')->only('update');
        $this->middleware('can:delete-about-us')->only('destroy');
    }

    public function index(Request $request)
    {
        $aboutUs = About::query();
        if ($request->title) {
            $aboutUs = $aboutUs->where('title', 'like', '%' . $request->title . '%');
        }
        if ($request->description) {
            $aboutUs = $aboutUs->where('description', 'like', '%' . $request->description . '%');
        }
        $aboutUs = $aboutUs->get();
        return view('backend.pages.about-us.index', compact('aboutUs'));
    }


    public function create()
    {
        return view('backend.pages.about-us.create');
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'title' => 'required',
            'sub_title' => 'nullable',
            'short_description' => 'nullable',
            'description' => 'required',
        ]);

        $about = About::create($validated);

        if ($about) {
            toast('About Us created successfully!', 'success');
            return redirect()->route('about-us.index');
        } else {
            toast('Something went wrong!', 'error');
            return redirect()->back();
        }
    }
//     public function store(Request $request)
// {
//     // 1) Validate inputs (+ optional image)
//     $validated = $request->validate([
//         'title'             => 'required|string|max:255',
//         'sub_title'         => 'nullable|string|max:255',
//         'short_description' => 'nullable|string|max:500',
//         'description'       => 'required|string',
//         'image'             => 'nullable|image|mimes:jpg,jpeg,png,webp|max:4096',
//     ]);

//     try {
//         // 2) Create About (without image first)
//         $about = About::create([
//             'title'             => $validated['title'],
//             'sub_title'         => $validated['sub_title'] ?? null,
//             'short_description' => $validated['short_description'] ?? null,
//             'description'       => $validated['description'],
//             // 'image' field set below if file uploaded
//         ]);

//         // 3) If image provided, move file and save filename
//         if ($request->hasFile('image')) {
//             $image       = $request->file('image');
//             $imageName   = time() . '_' . uniqid() . '.' . $image->extension();
//             $destination = public_path('backend/assets/images/about');

//             if (!file_exists($destination)) {
//                 mkdir($destination, 0777, true);
//             }

//             $image->move($destination, $imageName);

//             // Save filename (only) to DB
//             $about->image = $imageName;
//             $about->save();
//         }

//         if ($about) {
//             toast('About Us created successfully!', 'success');
//             return redirect()->route('about-us.index');
//         } else {
//             toast('Something went wrong!', 'error');
//             return redirect()->back();
//         }
//     } catch (\Throwable $e) {
//         // Optional: \Log::error($e);
//         toast('Something went wrong!', 'error');
//         return redirect()->back()->withInput();
//     }
// }

    /**
     * Display the specified resource.
     */
    public function show(string $id)
    {
        //
    }

    public function edit($id)
    {
        $about = About::find($id)->select('id', 'title', 'sub_title', 'short_description', 'description')->first();
        return view('backend.pages.about-us.edit', compact('about'));
    }


    public function update(Request $request)
    {
        $validated = $request->validate([
            'title' => 'required',
            'sub_title' => 'nullable',
            'short_description' => 'nullable',
            'description' => 'required',
        ]);

        $about = About::find($request->id);
        $about->update($validated);

        if ($about) {
            toast('About Us updated successfully!', 'success');
            return redirect()->route('about-us.index');
        } else {
            toast('Something went wrong!', 'error');
            return redirect()->back();
        }
        
    }

    public function destroy($id)
    {
        $about = About::find($id);
        $about->delete();
        if ($about) {
            toast('About Us deleted successfully!', 'success');
            return redirect()->route('about-us.index');
        } else {
            toast('Something went wrong!', 'error');
            return redirect()->back();
        }
    }
}
