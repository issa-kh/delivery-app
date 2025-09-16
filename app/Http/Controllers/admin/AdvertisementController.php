<?php

namespace App\Http\Controllers\admin;

use App\Http\Controllers\Controller;
use App\Models\Advertisement;
use App\Traits\ImageOperationsTrait;
use Illuminate\Http\Request;

class AdvertisementController extends Controller
{
    use ImageOperationsTrait;
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        //
        $advertisements = Advertisement::all();
        return view('advertisements.index',[
            'advertisements' => $advertisements
        ]);
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        //
        return view('advertisements.create');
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
        $imagePath = $this->uploadImage($request,'image','advertisements');
        $advertisement = Advertisement::create([
            'name' => $data['name'],
            'description' => $request->description,
            'image' => $imagePath
        ]);
        return redirect()->route('admin.advertisements.index')->with('success','advertisement created!');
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
        $advertisement = Advertisement::findOrFail($id);
        return view('advertisements.edit',[
            'advertisement' => $advertisement
        ]);
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, string $id)
    {
        //
        $advertisement = Advertisement::findOrFail($id);
        $data = $request->validate([
            'name' => ['required'],
            'image' => ['nullable','image']
        ]);
        if($request->hasFile('image')){
            $this->deleteImage($advertisement->image);
           
        }
        $imagePath = $this->uploadImage($request,'image','advertisements');
        $advertisement->name = $data['name'];
        $advertisement->description = $request->description;
        if(!empty($imagePath)){
            $advertisement->image = $imagePath;
        }
        $advertisement->save();
        return redirect()->route('admin.advertisements.index')->with('success-update','advertisement updated !');
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(string $id)
    {
        //
        $advertisement = Advertisement::findOrFail($id);
        $this->deleteImage($advertisement->image);
        $advertisement->delete();
        return redirect()->route('admin.advertisements.index')->with('delete-message','advertisement deleted !');
    }
}
