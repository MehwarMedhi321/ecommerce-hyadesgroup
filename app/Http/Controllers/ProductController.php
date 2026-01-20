<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Product;
use App\Models\Category;
use App\Models\Brand;
use Illuminate\Support\Str;
use Illuminate\Support\Facades\File;

class ProductController extends Controller
{
    /**
     * Display a listing of the products.
     */
    public function index()
    {
        $products = Product::getAllProduct();
        return view('backend.product.index', compact('products'));
    }

    /**
     * Show the form for creating a new product.
     */
     
     
public function create()
{
    $categories = Category::all();
    $brands = Brand::all();

    return view('backend.product.create', compact('categories', 'brands'));
}



public function show($id)
{
    $product = Product::findOrFail($id);
    return view('backend.product.edit', compact('product'));
}

    public function edit($id)
    {
        $brands = Brand::get();
        $product = Product::findOrFail($id);
        $categories = Category::where('is_parent', 1)->get();
        return view('backend.product.edit', compact('product', 'brands', 'categories'));
    }



// public function edit($id)
// {
//     $product = Product::findOrFail($id);
//     $categories = Category::all();
//     $brands = Brand::all();

//     return view('backend.product.edit', compact('product', 'categories', 'brands'));
// }


    /**
     * Store a newly created product in storage.
     */
    public function store(Request $request)
    {
        $validatedData = $request->validate([
            'title' => 'required|string',
            'summary' => 'required|string',
            'description' => 'nullable|string',
            'photo' => 'required|image|mimes:jpeg,png,jpg,gif|max:2048',
            'size' => 'nullable',
            'stock' => 'required|numeric',
            'cat_id' => 'required|exists:categories,id',
            'brand_id' => 'nullable|exists:brands,id',
            'child_cat_id' => 'nullable|exists:categories,id',
            'is_featured' => 'sometimes|in:1',
            'status' => 'required|in:active,inactive',
            'condition' => 'required|in:default,new,hot',
            'price' => 'required|numeric',
            'discount' => 'nullable|numeric',
        ]);

        $validatedData['slug'] = Str::slug($request->title . '-' . time());
        $validatedData['is_featured'] = $request->input('is_featured', 0);
        $validatedData['size'] = $request->has('size') ? implode(',', $request->input('size')) : '';

        // ✅ Handle photo upload
        if ($request->hasFile('photo')) {
            $file = $request->file('photo');
            $filename = time() . '_' . $file->getClientOriginalName();

            $storagePath = public_path('storage/products');
            if (!File::exists($storagePath)) {
                File::makeDirectory($storagePath, 0755, true);
            }

            $file->move($storagePath, $filename);
            $validatedData['photo'] = 'storage/products/' . $filename;
        }

        $product = Product::create($validatedData);

        return redirect()->route('product.index')->with(
            $product ? 'success' : 'error',
            $product ? 'Product successfully added' : 'Please try again!!'
        );
    }

    /**
     * Show the form for editing the specified product.
     */



    /**
     * Update the specified product in storage.
     */
   public function update(Request $request, $id)
{
    $product = Product::findOrFail($id);

    $validatedData = $request->validate([
        'title' => 'required|string',
        'summary' => 'required|string',
        'description' => 'nullable|string',
        'photo' => 'nullable|image|mimes:jpeg,png,jpg,gif|max:2048',
        'size' => 'nullable|array',
        'stock' => 'required|numeric',
        'cat_id' => 'required|exists:categories,id',
        'child_cat_id' => 'nullable|exists:categories,id',
        'is_featured' => 'nullable|boolean',
        'brand_id' => 'nullable|exists:brands,id',
        'status' => 'required|in:active,inactive',
        'condition' => 'required|in:default,new,hot',
        'price' => 'required|numeric',
        'discount' => 'nullable|numeric',
    ]);

    // Fix for is_featured checkbox
    $validatedData['is_featured'] = $request->has('is_featured') ? 1 : 0;

    // Fix for size (convert array to string if multiple selected)
    if ($request->filled('size')) {
        $validatedData['size'] = implode(',', (array)$request->input('size'));
    }

    // ✅ Handle photo upload
    if ($request->hasFile('photo')) {
        // Delete old image if exists
        if (!empty($product->photo) && file_exists(public_path($product->photo))) {
            unlink(public_path($product->photo));
        }

        $file = $request->file('photo');
        $filename = time() . '_' . $file->getClientOriginalName();
        $path = 'storage/products/';

        // Ensure directory exists
        if (!file_exists(public_path($path))) {
            mkdir(public_path($path), 0755, true);
        }

        $file->move(public_path($path), $filename);
        $validatedData['photo'] = $path . $filename;
    }

    // ✅ Update product
    $status = $product->update($validatedData);

    return redirect()->route('product.index')->with(
        $status ? 'success' : 'error',
        $status ? 'Product successfully updated!' : 'Please try again!'
    );
}

    /**
     * Remove the specified product from storage.
     */
    public function destroy($id)
    {
        $product = Product::findOrFail($id);

        // Delete photo file if exists
        if ($product->photo && file_exists(public_path($product->photo))) {
            unlink(public_path($product->photo));
        }

        $status = $product->delete();

        return redirect()->route('product.index')->with(
            $status ? 'success' : 'error',
            $status ? 'Product successfully deleted' : 'Error while deleting product'
        );
    }
}
