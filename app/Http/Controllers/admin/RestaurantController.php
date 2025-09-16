<?php

namespace App\Http\Controllers\admin;

use App\Http\Controllers\Controller;
use App\Models\Restaurant;
use App\Traits\ImageOperationsTrait;
use Illuminate\Http\Request;

class RestaurantController extends Controller
{
    use ImageOperationsTrait;
    //
    public function edit()
    {
        $restaurant = Restaurant::first();
        return view('restaurants.edit', [
            'restaurant' => $restaurant
        ]);
    }
    public function storeOrupdate(Request $request)
    {
        $request->validate([
            'name' => 'required|string|max:255',
            'description' => 'required|string',
            'phone_number' => 'required|string|max:20',
            'country' => 'required|string|max:100',
            'city' => 'required|string|max:100',
            'street' => 'required|string|max:255',
            'zipcode' => 'nullable|string|max:20',
            'facebook_link' => 'nullable|url|max:2083',
            'whatsapp_link' => 'nullable|url|max:2083',
            'instagram_link' => 'nullable|url|max:2083',
            'logo' => 'nullable|image|mimes:jpg,jpeg,png|max:2048',
            'image' => 'nullable|image|mimes:jpg,jpeg,png|max:2048',
        ]);
        $restaurant = Restaurant::first();
        //$data = $request->all();
        $data = $request->except(['image', 'logo']);
        if ($restaurant) {
            if ($request->hasFile('image')) {
                $this->deleteImage($restaurant->image);
                $data['image'] = $this->uploadImage($request, 'image', 'restaurant');
            }
            if ($request->hasFile('logo')) {
                $this->deleteImage($restaurant->logo);
                $data['logo'] = $this->uploadImage($request, 'logo', 'restaurant');
            }
            $restaurant->update($data);
        }
        else{
            if ($request->hasFile('image')) {
                $data['image'] = $this->uploadImage($request, 'image', 'restaurant');
            }
            if ($request->hasFile('logo')) {
                $data['logo'] = $this->uploadImage($request, 'logo', 'restaurant');
            }
            $restaurant = Restaurant::create($data);

        }
        return redirect()->back()->with('restaurant',$restaurant);
    }
}
