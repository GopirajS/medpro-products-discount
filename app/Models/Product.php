<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;



class Product extends Model
{
    use HasFactory ;



    // public function userMenuForUser($userId)
    // {
    //     return UserMenu::where('product_id', $this->id)
    //         ->where('user_id', $userId)
    //         ->get();
    // }

   
    // Other model code...


    protected static function boot()
    {
        parent::boot();

        // Listen for the deleting event
        static::deleting(function ($product) {
            // Hard delete related user_menus and vendor_menus
            $product->userMenuForUser()->forceDelete();
            $product->vendor_menu()->forceDelete();
        });
    }

   
    public function userMenuForUser()
    {
        return $this->hasOne(UserMenu::class,'product_id','id');
    }


    public function vendor_menu(){

        return $this->hasOne(VendorMenu::class,'product_id','id');
     }
}
