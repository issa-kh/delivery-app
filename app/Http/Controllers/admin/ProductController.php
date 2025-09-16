<?php

namespace App\Http\Controllers\admin;

use App\Http\Controllers\Controller;
use App\Models\Category;
use App\Models\Product;
use App\Traits\ImageOperationsTrait;
use Illuminate\Http\Request;
use Illuminate\Support\Str;

class ProductController extends Controller
{
    use ImageOperationsTrait;
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        //
        $products = Product::all();
        return view('products.index',[
            'products' => $products
        ]);
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        //
        $categories = Category::all();
        return view('products.create',[
            'categories' => $categories
        ]);
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
        //
        $data = $request->validate([
            'name'=> ['required','string'],
            'category_id' => ['nullable' ,'exists:categories,id','integer'],
            'price' => ['required','numeric'],
            'image' => ['required','image'],
        ]);
        $path = $this->uploadImage($request,'image','products');
        Product::create([
            'name'=> $data['name'],
            'description' => $request->description,
            'category_id'=> $data['category_id'],
            'price'=> $data['price'],
            'image'=> $path,
            'slug' => Str::slug($data['name'])
            ]);
            return redirect()->route('admin.products.index')->with('success','product created !');
    }

    /**
     * Display the specified resource.
     */
    public function show(string $id)
    {
        //
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(string $id)
    {
        //
        $product = Product::findOrFail($id);
        $categories = Category::all();
        return view('products.edit',[
            'categories' => $categories,
            'product' => $product
        ]);
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, string $id)
    {
        //
        $product = Product::findOrFail($id);
        $data = $request->validate([
            'name'=> ['required','string'],
            'category_id'=> ['nullable','exists:categories,id','integer'],
            'price'=> ['required','numeric'],
            'image'=> ['nullable','image'],

        ]);
        //dd($product->image);
        if($request->hasFile('image')){
            $this->deleteImage($product->image);
        }
        
        
        
        $path = $this->uploadImage($request,'image','products');
        
        $product->name = $data['name'];
        $product->category_id = $data['category_id'];
        $product->price = $data['price'];
        $product->slug = Str::slug($data['name']);
        $product->description = $request->description;
        if(!empty($path)){
            $product->image = $path;
            
        }
        
        $product->save();
            return redirect()->route('admin.products.index')->with('success-update','product updated !');
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(string $id)
    {
        //
        $product = Product::findOrFail($id);
        $product->delete();
        return redirect()->route('admin.products.index')->with('delete-message','product deleted !');
    }
}
