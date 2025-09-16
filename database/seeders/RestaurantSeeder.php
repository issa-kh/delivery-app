<?php

namespace Database\Seeders;

use App\Models\Restaurant;
use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;

class RestaurantSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        //
        Restaurant::create([
            'name' => 'moon shell',
            'description' => 'this is moon shell description',
            'phone_number' => '0922334455',
            'country' => 'saudi',
            'city' => 'alryad',
            'street' => '45',
            'zipcode' => '24543',
            'facebook_link' => 'https://www.facebook.com/',
            'whatsapp_link' => 'https://www.whatsapp.com/',
            'instagram_link' => 'https://www.instagram.com/',
            'logo' => 'storage/restaurant/logo.png',
            'image' => 'storage/restaurant/image.jpg'

        ]);
    }
}
