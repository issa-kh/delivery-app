<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;

class Product extends Model
{
    use SoftDeletes;
    //
    protected $fillable = ['name', 'description', 'image', 'slug', 'price', 'sales','evaluation', 'category_id'];

    public function category(){
        return $this->belongsTo(Category::class);
    }
    public function likedByusers(){
        return $this->belongsToMany(User::class,'likes','product_id','user_id')
        ->withTimestamps();
    }
    public function evaluations(){
        return $this->hasMany(Evaluation::class);
    }
    public function comments(){
        return $this->hasMany(Comment::class);
    }
}
