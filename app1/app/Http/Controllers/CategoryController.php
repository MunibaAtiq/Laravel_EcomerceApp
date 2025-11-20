<?php

namespace App\Http\Controllers;

use App\Models\Category;
use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\File;


class CategoryController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        //
        $categories = Category::all();
        return view('Backend.Categories.index',compact('categories'));
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        //
        return view('Backend.Categories.create');
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
        //
        $data = $request->validate([
            'name' => 'required',
            'description' => 'nullable',
            'image' => 'nullable',
        ]);
        if ($request->hasFile('image')) {
            $image = $request->file('image');
            $imageName = time() . '_' .  uniqid() . '.' . $image->getClientOriginalExtension();
            $destinationPath = public_path('images/categories');
            if (!File::exists($destinationPath)) {
                File::makeDirectory($destinationPath,0755,true);
            }
            $image->move($destinationPath,$imageName);
            $data['image'] = 'images/categories/'.$imageName;
        }

        Category::create($data);
        return redirect()->route('categories.index');
    }

    /**
     * Display the specified resource.
     */
    public function show(Category $category)
    {
        //
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(Category $category)
    {
        //
        return view('Backend.Categories.edit',compact('category'));
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, Category $category)
    {
        //
         $data = $request->validate([
            'name' => 'required',
            'description' => 'nullable',
            'image' => 'nullable',
        ]);
      
          if ($request->hasFile('image')) {
         //delete old img file from local folder if already exists
             if ($category->image && File::exists(public_path($category->image))) {
            File::delete(public_path($category->image));
        }
            $image = $request->file('image');
            $imageName = time() . '_' .  uniqid() . '.' . $image->getClientOriginalExtension();
            $destinationPath = public_path('images/categories');
            if (!File::exists($destinationPath)) {
                File::makeDirectory($destinationPath,0755,true);
            }
            $image->move($destinationPath,$imageName);
            $data['image'] = 'images/categories/'.$imageName;
        }else{
            //keep old img if new img is not uploaded
            $data['image'] = $category->image;
        }

        $category->update($data);
        return redirect()->route('categories.index');
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(Category $category)
    {
        //delete img file from local folder
        if ($category->image && File::exists(public_path($category->image))) {
            File::delete(public_path($category->image));
        }
        $category->delete();
        return redirect()->route('categories.index');
    }
}
