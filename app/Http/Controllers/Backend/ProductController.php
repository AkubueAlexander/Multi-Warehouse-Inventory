<?php

namespace App\Http\Controllers\Backend;

use App\Models\Brand;
use App\Models\Product;
use App\Models\Supplier;
use App\Models\WareHouse;
use App\Models\ProductImage;
use Illuminate\Http\Request;
use App\Models\ProductCategory;
use App\Http\Controllers\Controller;
use Illuminate\Support\Facades\File;
use Intervention\Image\ImageManager;
use Intervention\Image\Drivers\Gd\Driver;

class ProductController extends Controller
{
    public function allCategory()
    {
        $categories = ProductCategory::latest()->get();
        return view('admin.backend.category.all_category', compact('categories'));
    }

    public function storeCategory(Request $request)
    {
        $request->validate([
            'category_name' => 'required',
        ]);

        $category = new ProductCategory();
        $category->category_name = $request->category_name;
        $category->category_slug = strtolower(str_replace(' ', '-', $request->category_name));

        $category->save();

        $notification = array(
            'message' => 'Product Category Created Successfully',
            'alert-type' => 'success'
        );

        return redirect()->back()->with($notification);
    }


    public function updateCategory(Request $request)
    {
        $category = ProductCategory::findOrFail($request->id);
        $request->validate([
            'category_name' => 'required',
        ]);

        $category->category_name = $request->category_name;
        $category->category_slug = strtolower(str_replace(' ', '-', $request->category_name));

        $category->save();

        $notification = array(
            'message' => 'Product Category Updated Successfully',
            'alert-type' => 'success'
        );

        return redirect()->back()->with($notification);
    }

    public function deleteCategory(Request $request)
    {
        $category = ProductCategory::findOrFail($request->id);

        $category->delete();

        $notification = array(
            'message' => 'Product Category Deleted Successfully',
            'alert-type' => 'success'
        );

        return redirect()->route('category.all')->with($notification);
    }




    // All Products

    public function allProduct()
    {
        $products = Product::latest()->get();
        return view('admin.backend.product.all_product', compact('products'));
    }

    public function addProduct()
    {
        $categories = ProductCategory::all();
        $brands = Brand::all();
        $suppliers = Supplier::all();
        $warehouses = WareHouse::all();

        return view('admin.backend.product.add_product', compact('categories', 'brands', 'suppliers', 'warehouses'));
    }

    public function storeProduct(Request $request)
    {
        $request->validate([
            'name' => 'required',
            'category_id' => 'required',
            'code' => 'required|unique:products,code',
            'note' => 'required',
            'brand_id' => 'required',
            'supplier_id' => 'required',
            'warehouse_id' => 'required',
            'price' => 'required|numeric',
            'stock_alert' => 'required|numeric',
            'product_qty' => 'required',
            'status' => 'required',
        ]);

        $product = new Product();

        $product->name = $request->name;
        $product->category_id = $request->category_id;
        $product->code = $request->code;
        $product->note = $request->note;
        $product->brand_id = $request->brand_id;
        $product->supplier_id = $request->supplier_id;
        $product->warehouse_id = $request->warehouse_id;
        $product->price = $request->price;
        $product->stock_alert = $request->stock_alert;
        $product->product_qty = $request->product_qty;
        $product->status = $request->status;

        $product->save();

        $product_id = $product->id;

        if ($request->hasFile('image')) {
            $path = public_path('upload/product_images');

            // Create directory if it doesn't exist
            if (!File::exists($path)) {
                File::makeDirectory($path, 0755, true);
            }

            foreach ($request->file('image') as $image) {
                $manager = new ImageManager(new Driver());
                $imageName = hexdec(uniqid()) . '.' . $image->getClientOriginalExtension();
                $imageResized = $manager->read($image)->resize(100, 100);
                $imageResized->save($path . '/' . $imageName);

                // Save each image path to the database
                ProductImage::create([
                    'product_id' => $product_id,
                    'image' => 'upload/product_images/' . $imageName,
                ]);
            }
        }
        $notification = array(
            'message' => 'Product Created Successfully',
            'alert-type' => 'success'
        );

        return redirect()->route('product.all')->with($notification);
    }


    public function editProduct(Product $product)
    {
        $categories = ProductCategory::all();
        $brands = Brand::all();
        $suppliers = Supplier::all();
        $warehouses = WareHouse::all();

        $mulipleImages = ProductImage::where('product_id', $product->id)->get();

        return view('admin.backend.product.edit_product', compact('categories', 'brands', 'suppliers', 'warehouses', 'product', 'mulipleImages'));
    
        }

    public function updateProduct(Request $request)
    {
        $product_id = $request->id;
        $product = Product::findOrFail($product_id);

        $request->validate([
            'name' => 'required|string|max:255',
            'code' => 'required|string|max:50|unique:products,code,' . $product->id,
            'category_id' => 'required|exists:product_categories,id',
            'brand_id' => 'required|exists:brands,id',
            'price' => 'nullable|numeric|min:0',
            'stock_alert' => 'required|integer|min:0',
            'note' => 'nullable|string|max:1000',
            'image.*' => 'nullable|image|mimes:png,jpg,jpeg|max:2048',
            'warehouse_id' => 'required|exists:ware_houses,id',
            'supplier_id' => 'required|exists:suppliers,id',
            'product_qty' => 'required|integer|min:1',
            'status' => 'required|in:Received,Pending',
        ]);

        $product->name = $request->name;
        $product->code = $request->code;
        $product->category_id = $request->category_id;
        $product->brand_id = $request->brand_id;
        $product->price = $request->price;
        $product->stock_alert = $request->stock_alert;
        $product->note = $request->note;
        $product->warehouse_id = $request->warehouse_id;
        $product->supplier_id = $request->supplier_id;
        $product->product_qty = $request->product_qty;
        $product->status = $request->status;

        $product->save();

        if ($request->hasFile('image')) {
            $path = public_path('upload/product_images');

            // Create directory if it doesn't exist
            if (!File::exists($path)) {
                File::makeDirectory($path, 0755, true);
            }

            foreach ($request->file('image') as $image) {
                $manager = new ImageManager(new Driver());
                $imageName = hexdec(uniqid()) . '.' . $image->getClientOriginalExtension();
                $imageResized = $manager->read($image)->resize(100, 100);
                $imageResized->save($path . '/' . $imageName);

                $product->images()->create([
                    'image' => 'upload/product_images/' . $imageName,
                ]);
            }
        }

        if ($request->has('remove_image')) {
            foreach ($request->remove_image as $imageId) {
                $img = ProductImage::findOrFail($imageId);
                if ($img) {
                    if (file_exists(public_path($img->image))) {
                        unlink(public_path($img->image));
                    }

                    $img->delete();
                }
            }
        }

        $notification = array(
            'message' => 'Product Updated Successfully',
            'alert-type' => 'success'
        );

        return redirect()->route('product.all')->with($notification);
    }

    public function deleteProduct(Request $request)
    {
        $id = $request->id;
        $product = Product::findOrFail($id);

        $mulipleImages = ProductImage::where('product_id', $id)->get();

        foreach ($mulipleImages as $image) {
            if ($image) {
                $imagePath = $image->image;
                if (file_exists(public_path($imagePath))) {
                    unlink(public_path($imagePath));
                }

                $image->delete();
            }
        }

        $product->delete();

        $notification = array(
            'message' => 'Product  Deleted Successfully',
            'alert-type' => 'success'
        );

        return redirect()->route('product.all')->with($notification);
    }

    public function detailProduct(Product $product)
    {
       

        $mulipleImages = ProductImage::where('product_id', $product->id)->get();

        return view('admin.backend.product.detail_product', compact( 'product' ));
    
    }
}
