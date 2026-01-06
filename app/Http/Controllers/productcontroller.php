<?php

namespace App\Http\Controllers;

use App\Models\Product;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\File;
use Illuminate\Support\Facades\Validator;

class productcontroller extends Controller
{
    // this method will show product page
    public function index(){
        $products = Product::orderBy('created_at','DESC')->get();
        return view('products.list',[
           'products' =>$products
        ]);

        
    }
//this method will show creat product page

    public function create(){
     return view('products.create');
        
    }

//this method will store a product in db
    public function store(Request $request){
        $rules =[
          'name'=> 'required|min:3',
           'category'=> 'required|min:3',
            'price'=> 'required|numeric'
        ];
         
         if ($request->image != "") {
            $rules[ 'image'] = 'image';
         }



     $validator =  Validator::make($request->all(),$rules);

        if ($validator->fails()) {
            return redirect()->route("products.create")->withInput()->withErrors($validator);
        }
        
        // Here will be insert product in db
        $product =new Product();
        $product->name =$request->name;
         $product->category =$request->category;
          $product->price =$request->price;
           $product->description =$request->description;
           $product->save();
         
        if ($request->hasFile("image")) {  

      //here we will store image
      $image =$request->file('image');
      $ext =$image->getClientOriginalExtension();
      $imageName = time().'.'.$ext;


      // save image to products direcatory
       $image->move(public_path('uploads\products'),$imageName);
      
      //save image name in database
      $product->image = $imageName;
      $product->save();
        }

           return redirect()->route('products.index')->with('success','Product added successfully.');
    
    }

    //this method will show edit product page
    public function edit($id){
        $product = Product::findOrFail($id);
      return view('products.edit',[
             'product' =>$product
      ]);
        
    }

    //this method will update a product
    public function update($id, Request $request){

            $product = Product::findOrFail($id);

      $rules =[
          'name'=> 'required|min:5',
           'category'=> 'required|min:3',
            'price'=> 'required|numeric'
        ];
         
         if ($request->image != "") {
            $rules[ 'image'] = 'image';
         }



     $validator =  Validator::make($request->all(),$rules);

        if ($validator->fails()) {
            return redirect()->route("products.edit",$product->id)->withInput()->withErrors($validator);
        }
        
        // Here will be update  product in db
        
        $product->name =$request->name;
         $product->category =$request->category;
          $product->price =$request->price;
           $product->description =$request->description;
           $product->save();
         
        if ($request->hasFile("image")) { 
        
        // delete old image
        File::delete(public_path('uplode/products/'.$product->image));

      //here we will store image
      $image =$request->file('image');
      $ext =$image->getClientOriginalExtension();
      $imageName = time().'.'.$ext;


      // save image to products direcatory
       $image->move(public_path('uploads\products'),$imageName);
      
      //save image name in database
      $product->image = $imageName;
      $product->save();
        }

          return redirect()->route('products.index')->with('success','Product updateed successfully.');

   
    }


    //this method will delete a product
    public function destroy($id){
         $product = Product::findOrFail($id);

        //delete image

       File::delete(public_path('uplods/products/'.$product->image));

       //delete product from database
       $product->delete();

        return redirect()->route('products.index')->with('success','Product deleted  successfully.');


    }
}
