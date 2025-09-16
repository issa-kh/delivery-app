<?php

namespace App\Http\Controllers\admin;

use App\Http\Controllers\Controller;
use App\Models\Category;
use App\Models\Product;
use App\Traits\ImageOperationsTrait;
use Illuminate\Http\Request;

class CategoryController extends Controller
{
    use ImageOperationsTrait;
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        $categories = Category::all();
        return view('categories.index',[
            'categories' => $categories
        ]);
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        //
        return view('categories.create');
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
        //
        $data = $request->validate([
            'name' => ['required'],
            'image' => ['required','image']
        ]);
        $imagePath = $this->uploadImage($request,'image','categories');
        $category = Category::create([
            'name' => $data['name'],
            'description' => $request->description,
            'image' => $imagePath
        ]);
        return redirect()->route('admin.categories.index')->with('success','category created!');
    }

    /**
     * Display the specified resource.
     */
    public function show(string $id)
    {
        $category = Category::findOrFail($id);
        return view('categories.show',[
            'category' => $category
        ]);
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(string $id)
    {
        $category = Category::findOrFail($id);
        return view('categories.edit',[
            'category' => $category
        ]);
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, string $id)
    {
        //
        $category = Category::findOrFail($id);
        $data = $request->validate([
            'name' => ['required'],
            'image' => ['nullable','image']
        ]);
        if($request->hasFile('image')){
            $this->deleteImage($category->image);
           
        }
        $imagePath = $this->uploadImage($request,'image','categories');
        $category->name = $data['name'];
        $category->description = $request->description;
        if(!empty($imagePath)){
            $category->image = $imagePath;
        }
        $category->save();
        return redirect()->route('admin.categories.index')->with('success-update','category updated !');

    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(string $id)
    {
        //
        $category = Category::findOrFail($id);
        $this->deleteImage($category->image);
        $category->delete();
        return redirect()->route('admin.categories.index')->with('delete-message','category deleted !');


    }
}
