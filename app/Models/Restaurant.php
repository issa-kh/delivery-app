<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Restaurant extends Model
{
    //
    protected $fillable = ['name', 'description', 'phone_number', 'country', 'city', 'street', 'zipcode', 'facebook_link', 'whatsapp_link', 'instagram_link', 'longitude', 'latitude', 'logo', 'image'];

}
