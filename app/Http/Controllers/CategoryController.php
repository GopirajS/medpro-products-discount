<?php

namespace App\Http\Controllers;

use App\Models\Category;
use App\Models\Product;
use Illuminate\Http\Request;

class CategoryController extends Controller
{
     public function listCategotyPage(){

        $categories = Category::all();

      //   dd($categories);
        return view('Admin.category.list',compact('categories'));

     }
     public function addCategotyformPage(){
        return view('Admin.category.form');

     }
     public function saveNewCategoty(Request $request){
        // dd($request);
        $request->validate([
            'title' => 'required',
            //  'category_id' => 'required'
        ]);

        $category = isset($request->category_id) ? Category::find($request->category_id) : new Category();    
        $category->title = $request->title;
        $category->description = isset($request->description)? $request->description: '';
        $category->save();

        return redirect()->route('category.admin.list.page');

     }
    
     public function editCategotyView($category){
        $category = Category::find($category);

        return view('Admin.category.form',compact('category'));

     }
     public function deleteCategoty($category){

        $category = Category::find($category);

        if (!$category) {
            return response()->json(['message' => 'Product not found'], 404);
        }


        $category->delete();
       
        return redirect()->route('category.admin.list.page');

     }
}
