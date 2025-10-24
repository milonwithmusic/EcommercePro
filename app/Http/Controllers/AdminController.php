<?php
namespace App\Http\Controllers;

use App\Models\Category;
use App\Models\Product;
use Illuminate\Http\Request;

class AdminController extends Controller
{
    //
    public function view_category()
    {
        $data = Category::all();
        return view('admin.category', compact('data'));
    }

    // app/Http/Controllers/AdminController.php

    public function add_category(Request $request)
    {
        // ADD THIS VALIDATION BLOCK:
        $request->validate([
            'category' => 'required|string|max:255', // Checks if the field is present and a string
        ]);
        // END VALIDATION BLOCK

        $data                = new Category;
        $data->category_name = $request->category;
        $data->save();

        return redirect()->back()->with('message', 'Category has been added successfully');
    }

    public function delete_category($id)
    {
        // 1. Find the category by its ID
        $data = Category::find($id);

        // 2. Check if the category exists before attempting to delete
        if ($data) {
            $data->delete();
            // Redirect back with a success message
            return redirect()->back()->with('message', 'Category deleted successfully!');
        }

        // Redirect back with an error if the category was not found
        return redirect()->back()->with('error', 'Category not found.');
    }

    public function view_product()
    {
        $category = Category::all();
        return view('admin.product', compact('category'));
    }

    public function add_product(Request $request)
    {
        // ✅ Step 1: Validate first
        $request->validate([
            'title'       => 'required|string|max:255',
            'description' => 'required|string',
            'price'       => 'required|numeric',
            'dis_price'   => 'nullable|numeric',
            'quantity'    => 'required|integer',
            'category'    => 'required|string',
            'image'       => 'image|mimes:jpeg,png,jpg,gif|max:2048',
        ]);
// ✅ Step 2: Create product instance
        $product                 = new Product();
        $product->title          = $request->title;
        $product->description    = $request->description;
        $product->price          = $request->price;
        $product->discount_price = $request->dis_price;
        $product->quantity       = $request->quantity;
        $product->category       = $request->category;

// ✅ Step3:Handle imageupload;

        if ($request->hasFile('image')) {
            $image     = $request->file('image');
            $imagename = time() . '.' . $image->getClientOriginalExtension();
            $image->move(public_path('product'), $imagename);
            $product->image = $imagename;
        }

// ✅ Step 4: Save product
        $product->save();

        //return view('admin.product');
        return redirect()->back()->with('message', 'product added successfully');
    }

    public function show_product()
    {
        $product = Product::all();
        return view('admin.show_product', compact('product'));
    }

    public function delete_product($id)
    {
        $product = Product::find($id);
        $product->delete();

        return redirect()->back()->with('message', 'Product has been deleted');
    }

    public function update_product($id)
    {
        $product = Product::find($id);
        $category = Category::all();

        return view('admin.update_product', compact('product','category'));
    }

    public function update_product_confirm(Request $request, $id)
    {
        $product = Product::find($id);
       
        $product->title          = $request->title;
        $product->description    = $request->description;
        $product->price          = $request->price;
        $product->discount_price = $request->dis_price;
        $product->category       = $request->category;
        $product->quantity       = $request->quantity;
        $image                   = $request->image;

        if ($request->hasFile('image')) {
            $image     = $request->image;
            $imagename = time() . '.' . $image->getClientOriginalExtension();
            $image->move('product', $imagename);
            $product->image = $imagename;
        }
        $product->save();
        return redirect()->back()->with('message','Product has been updated');

    }
}
