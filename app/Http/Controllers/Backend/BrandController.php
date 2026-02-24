<?php

namespace App\Http\Controllers\Backend;

use App\Http\Controllers\Controller;
use App\Models\Brand;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\File;
use Intervention\Image\Drivers\Gd\Driver;
use Intervention\Image\ImageManager;

class BrandController extends Controller
{
    public function allBrand()
    {
        $user = request()->user();

        if (!$user->hasPermissionTo('all.brand')) {
            abort(403, 'Unauthorized Action');
        }
        $brands = Brand::latest()->get();

        return view('admin.backend.brand.all_brand', compact('brands'));
    }

    private function deleteOldImage($oldImagePath)
    {
        $fullPath = public_path($oldImagePath);

        if (file_exists($fullPath)) {
            unlink($fullPath);
        }
    }

    public function addBrand()
    {
        return view('admin.backend.brand.add_brand');
    }

    public function storeBrand(Request $request)
    {
        $request->validate([
            'name' => 'required|unique:brands,name',
            'image' => 'required|image|mimes:jpeg,png,jpg,gif,svg|max:2048',
        ]);

        $brand = new Brand;
        $brand->name = $request->name;

        if ($request->hasFile('image')) {
            $path = public_path('upload/brand_images');

            // Create directory if it doesn't exist
            if (! File::exists($path)) {
                File::makeDirectory($path, 0755, true);
            }

            $image = $request->file('image');
            $manager = new ImageManager(new Driver);
            $imageName = hexdec(uniqid()).'.'.$image->getClientOriginalExtension();
            $imageResized = $manager->read($image)->resize(100, 100);
            $imageResized->save($path.'/'.$imageName);

            $brand->image = 'upload/brand_images/'.$imageName;
        }

        $brand->save();

        $notification = [
            'message' => 'Brand Created Successfully',
            'alert-type' => 'success',
        ];

        return redirect()->route('brand.all')->with($notification);
    }

    public function editBrand(Brand $brand)
    {
        return view('admin.backend.brand.edit_brand', compact('brand'));
    }

    public function updateBrand(Request $request)
    {
        $brand = Brand::findOrFail($request->id);
        $request->validate([
            'name' => 'required',
            'image' => 'image|mimes:jpeg,png,jpg,gif,svg|max:2048',
        ]);

        $brand->name = $request->name;
        $oldImagePath = $brand->image;

        if ($request->hasFile('image')) {
            $path = public_path('upload/brand_images');

            // Create directory if it doesn't exist
            if (! File::exists($path)) {
                File::makeDirectory($path, 0755, true);
            }

            $image = $request->file('image');
            $manager = new ImageManager(new Driver);
            $imageName = hexdec(uniqid()).'.'.$image->getClientOriginalExtension();
            $imageResized = $manager->read($image)->resize(100, 100);
            $imageResized->save($path.'/'.$imageName);

            $brand->image = 'upload/brand_images/'.$imageName;

            if ($oldImagePath && $oldImagePath !== $imageName) {
                $this->deleteOldImage($oldImagePath);
            }
        }

        $brand->save();

        $notification = [
            'message' => 'Brand Updated Successfully',
            'alert-type' => 'success',
        ];

        return redirect()->back()->with($notification);
    }

    public function deleteBrand(Request $request)
    {
        $brand = Brand::findOrFail($request->id);
        $imagePath = $brand->image;
        if ($imagePath) {
            $this->deleteOldImage($imagePath);
        }

        $brand->delete();

        $notification = [
            'message' => 'Brand Deleted Successfully',
            'alert-type' => 'success',
        ];

        return redirect()->route('brand.all')->with($notification);
    }
}
