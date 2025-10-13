<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;


class Category extends Model
{
    use HasFactory ;

    // protected static function boot()
    // {
    //     parent::boot();

    //     // Listen for the deleting event
    //     static::deleting(function ($product) {
    //         // Soft delete related user_product records
    //         $product->getAllProducts()->delete();
    //     });
    // }
   
    public function getAllProducts()
    {
    return $this->hasMany(Product::class,'category','id');
    }
}
