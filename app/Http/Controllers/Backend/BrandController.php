<?php

namespace App\Http\Controllers\Backend;

use App\Http\Controllers\Controller;
use App\Models\Brand;
use Illuminate\Http\Request;
use Intervention\Image\ImageManager;

class BrandController extends Controller
{
    public function AllBrand() {
    $brands = Brand::latest()->get();
    return view('backend.brand.brand_all', compact('brands'));
}

    public function addBrand() {

    return view('backend.brand.addbrand');
}

    public function storeBrand(Request $request) {

    // ✅ تحقق من صحة البيانات
    $request->validate([
        'brand_name' => 'required|string|max:255',

        'brand_image' => 'nullable|image|mimes:jpg,png,jpeg,gif,svg|max:2048',
    ], [
    'brand_name.required' => 'Portfolio name is required',
    'brand_image.mimes' => 'jpg,png,jpeg,gif,svg  يجب ان تكون الصيغه ',

]);

    $uploadPath = public_path('upload/brand/');
    if (!file_exists($uploadPath)) {
        mkdir($uploadPath, 0755, true);
    }

    // ✅ إعداد مدير الصور
    $manager = new ImageManager(new \Intervention\Image\Drivers\Gd\Driver());

    // ✅ التعامل مع الصور المتعددة
        $image  =     $request->file('brand_image');
        $name_gen = hexdec(uniqid()) . '.' . $image->getClientOriginalExtension();

        $img = $manager->read($image->getRealPath())->resize(300, 300);
        $img->toJpeg()->save($uploadPath . $name_gen);

        $save_url = 'upload/brand/'. $name_gen;

        // ✅ حفظ الصورة في قاعدة البيانات
        Brand::create([
        'brand_name' => $request->brand_name,
        'brand_slug' => strtolower(str_replace(' ', '-',$request->brand_name)),
        'brand_image' => $save_url,

        ]);


    // ✅ إشعار نجاح
    $notification = [
        'message' => 'add brand done',
        'alert-type' => 'success'
    ];

    return redirect()->route('all.brand')->with($notification);

}

public function editBrand($id){
    $brand = Brand::findorFail($id);
    return view('backend.brand.editbrand',compact('brand'));

}

public function updateBrand(Request $request,$id){

$brand = Brand::findOrFail($id);

    $save_url = $brand->brand_image; // إذا لم يتم رفع صورة جديدة، نستخدم القديمة

    // ✅ إذا تم رفع صورة جديدة
    if ($request->hasFile('brand_image')) {
        $image = $request->file('brand_image');
        $name_gen = hexdec(uniqid()) . '.' . $image->getClientOriginalExtension();



        // ✅ حذف الصورة القديمة إن وُجدت
        if ($brand->photobrand_image && file_exists(public_path($brand->brand_image))) {
            unlink(public_path($brand->brand_image));
        }

        $uploadPath = public_path('upload/brand/');

        $manager = new ImageManager(new \Intervention\Image\Drivers\Gd\Driver());
        $img = $manager->read($image->getRealPath())->resize(300, 300);
        $img->toJpeg()->save($uploadPath . $name_gen);

          $image->move($uploadPath, $name_gen);

        $save_url = 'upload/brand/' . $name_gen;
    }

    // ✅ تحديث البيانات
    $brand->update([
        'brand_name' => $request->brand_name,
        'brand_slug' => strtolower(str_replace(' ', '-',$request->brand_name)),
        'brand_image' => $save_url,
    ]);

    // ✅ إشعار النجاح
    $notification = [
        'message' => 'تم تحديث  بنجاح',
        'alert-type' => 'success'
    ];

    return redirect()->route('all.brand')->with($notification);

}

   public function DeleteBrand($id){

        $brand = Brand::findOrFail($id);
        $img = $brand->brand_image;
        unlink($img);

        $brand->delete();

        $notification = array(
            'message' => 'Brand Deleted Successfully',
            'alert-type' => 'success'
        );

        return redirect()->back()->with($notification);

    }// End Method

}
