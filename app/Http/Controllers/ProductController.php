<?php

namespace App\Http\Controllers;

use App\Models\Category;
use App\Models\Product;
use App\Models\User;
use App\Models\UserMenu;
use App\Models\VendorMenu;
use Illuminate\Http\Request;

class ProductController extends Controller
{
    public function listProductPage(){


        $products = Product::all();

        // dd($products);
        return view('Admin.product.list',compact('products'));

    }

    public function addProductformPage(){

        $categories = Category::all();
        return view('Admin.product.form',compact('categories'));

    }


    public function saveNewProduct(Request $request){

    
        // dd($request);
        $request->validate([
            // 'product_avatar' => 'required|image|mimes:jpeg,png,jpg,gif|max:2048',
            'product_avatar' => 'required',
            'vendor_price' => 'required',
            'title' => 'required',
            'category' => 'required',
            'mrp' => 'required|integer'
        ]);


       
        $product = new Product;    
        $product->title = $request->title;
        $product->category = $request->category;
        $product->max_sale_price = $request->mrp;
     
        if ($request->file('product_avatar')) {
            $imageName = time().'.'.$request->product_avatar->extension();  
            $request->product_avatar->move(public_path('images'), $imageName);
            $product->image = $imageName;
        }
        $product->save();



         $ventore_menu = new VendorMenu;
         $ventore_menu->product_id  = $product->id;
         $ventore_menu->vendor_price  = $request->vendor_price;
        //  $ventore_menu->extra_params  = $request->extra_params;
        //  $ventore_menu->status  = $request->status;
         $ventore_menu->save();

        //  Todo create all users usermenu

        $Users =User::all();

        if(isset($Users)){

            foreach($Users as $User){

                $userMenu = new UserMenu;
                $userMenu->user_id = $User->id;
                $userMenu->product_id = $product->id;
                $userMenu->sale_price = $product->max_sale_price;
                $userMenu->save();
    
            }
        }
       
        

        return redirect()->route('product.admin.list.page');

    }


    public function editProductView($Product){


        $Product = Product::with('vendor_menu')->find($Product);

        $categories = Category::all();
        return view('Admin.product.edit',compact('Product','categories'));

    }

    public function deleteProduct($product){

        $product = Product::find($product);

        if (!$product) {
            return response()->json(['message' => 'Product not found'], 404);
        }

        // $var =$product;

        // soft delete enable while delete product automaticaly delete the user_menu and ventore meu
        $product->delete();
        // Delete the related entries in the userMunu table
        // UserMenu::where('product_id', $var->id)->delete();
        return redirect()->back();


    }

    public function updateProduct(Request $request){


         // dd($request);
         $request->validate([
            // 'product_avatar' => 'required|image|mimes:jpeg,png,jpg,gif|max:2048',
            'product_id' => 'required',
            'vendor_price' => 'required',
            'title' => 'required',
            'category'=> 'required',
            'mrp' => 'required|integer'
        ]);


        $product = Product::with('vendor_menu')->find($request->product_id);
        $product->title = $request->title;
        $product->category = $request->category;
        $product->max_sale_price = $request->mrp;
     
        if ($request->file('product_avatar')) {
            $imageName = time().'.'.$request->product_avatar->extension();  
            $request->product_avatar->move(public_path('images'), $imageName);
            $product->image = $imageName;
        }


        $product->save();

        $ventore_menu = VendorMenu::find($product->vendor_menu->id);
        $ventore_menu->vendor_price = $request->vendor_price;
        $ventore_menu->save();




    return redirect()->route('product.admin.list.page');
        
        
    }

}
