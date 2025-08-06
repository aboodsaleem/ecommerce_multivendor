<?php

namespace App\Http\Controllers\Backend;

use App\Http\Controllers\Controller;
use App\Models\Brand;
use App\Models\Category;
use App\Models\MultiImage;
use App\Models\Product;
use App\Models\SubCategory;
use App\Models\User;
use Carbon\Carbon;
use Faker\Core\File;
use Illuminate\Http\Request;
use Intervention\Image\ImageManager;

class ProductController extends Controller
{
public function AllProduct(){
        $products = Product::latest()->get();
        return view('backend.product.product_all',compact('products'));
    }
public function AddProduct()
{
        $activeVendor = User::where('status','active')->where('role','vendor')->latest()->get();
        $brands = Brand::latest()->get();
        $categories = Category::latest()->get();
    return view('backend.product.add_product',compact('brands','categories','activeVendor'));
}



public function StoreProduct(Request $request){

    // ========== 1. إعداد مسار الصورة المصغرة ==========
    $uploadPath = public_path('upload/product/thambnail/');


    $image = $request->file('product_thambnail');
    $name_gen = hexdec(uniqid()).'.'.$image->getClientOriginalExtension();

    $manager = new ImageManager(new \Intervention\Image\Drivers\Gd\Driver());
    $img = $manager->read($image->getRealPath())->resize(800,800);
    $img->toJpeg()->save($uploadPath . $name_gen);

    $save_url = 'upload/product/thambnail/' . $name_gen;

    // ========== 2. حفظ بيانات المنتج ==========
    $product_id = Product::insertGetId([
        'brand_id' => $request->brand_id,
        'category_id' => $request->category_id,
        'subcategory_id' => $request->subcategory_id,
        'product_name' => $request->product_name,
        'product_slug' => strtolower(str_replace(' ','-',$request->product_name)),
        'product_code' => $request->product_code,
        'product_qty' => $request->product_qty,
        'product_tags' => $request->product_tags,
        'product_size' => $request->product_size,
        'product_color' => $request->product_color,
        'selling_price' => $request->selling_price,
        'discount_price' => $request->discount_price,
        'short_descp' => $request->short_descp,
        'long_descp' => $request->long_descp,
        'hot_deals' => $request->hot_deals,
        'featured' => $request->featured,
        'special_offer' => $request->special_offer,
        'special_deals' => $request->special_deals,
        'product_thambnail' => $save_url,
        'vendor_id' => $request->vendor_id,
        'status' => 1,
        'created_at' => Carbon::now(),
    ]);

    // ========== 3. حفظ الصور المتعددة ==========
$multiImagePath = public_path('upload/product/multi-image/');


$images = $request->file('multi_image');

if ($images) {
    foreach ($images as $imgFile) {
        $make_name = hexdec(uniqid()).'.'.$imgFile->getClientOriginalExtension();

        $img = $manager->read($imgFile->getRealPath())->resize(800,800);
        $img->toJpeg()->save($multiImagePath . $make_name);

        $uploadMultiUrl = 'upload/product/multi-image/' . $make_name;

        MultiImage::insert([
            'product_id' => $product_id,
            'photo_name' => $uploadMultiUrl,
            'created_at' => Carbon::now(),
        ]);
    }
}


    // ========== 4. الإشعار ==========
    $notification = array(
        'message' => 'Product Inserted Successfully',
        'alert-type' => 'success'
    );

    return redirect()->route('all.product')->with($notification);
}

    public function EditProduct($id){
        $multiImgs = MultiImage::where('product_id',$id)->get();
        $activeVendor = User::where('status','active')->where('role','vendor')->latest()->get();
        $brands = Brand::latest()->get();
        $categories = Category::latest()->get();
        $subcategory = SubCategory::latest()->get();
        $products = Product::findOrFail($id);
        return view('backend.product.product_edit',compact('brands','categories','activeVendor','products','subcategory','multiImgs'));
    }// End Method

    public function UpdateProduct(Request $request, $id)
{
   $product= Product::findOrFail($id);
    $product->update([
        'brand_id' => $request->brand_id,
        'category_id' => $request->category_id,
        'subcategory_id' => $request->subcategory_id,
        'product_name' => $request->product_name,
        'product_slug' => strtolower(str_replace(' ','-',$request->product_name)),

        'product_code' => $request->product_code,
        'product_qty' => $request->product_qty,
        'product_tags' => $request->product_tags,
        'product_size' => $request->product_size,
        'product_color' => $request->product_color,

        'selling_price' => $request->selling_price,
        'discount_price' => $request->discount_price,
        'short_descp' => $request->short_descp,
        'long_descp' => $request->long_descp,

        'hot_deals' => $request->hot_deals,
        'featured' => $request->featured,
        'special_offer' => $request->special_offer,
        'special_deals' => $request->special_deals,

        'vendor_id' => $request->vendor_id,
        'status' => 1,
        'created_at' => Carbon::now(),
    ]);

    $notification = array(
        'message' => 'تم تحديث المنتج بنجاح بدون صورة',
        'alert-type' => 'success'
    );

    return redirect()->route('all.product')->with($notification);
}

public function UpdateProductThambnail(Request $request,$id){

$product = Product::findOrFail($id);

    $save_url = $product->product_thambnail; // إذا لم يتم رفع صورة جديدة، نستخدم القديمة

    // ✅ إذا تم رفع صورة جديدة
    if ($request->hasFile('product_thambnail')) {
        $image = $request->file('product_thambnail');
        $name_gen = hexdec(uniqid()) . '.' . $image->getClientOriginalExtension();



        // ✅ حذف الصورة القديمة إن وُجدت
        if ($product->product_thambnail && file_exists(public_path($product->product_thambnail))) {
            unlink(public_path($product->product_thambnail));
        }

        $uploadPath = public_path('upload/product/thambnail/');

        $manager = new ImageManager(new \Intervention\Image\Drivers\Gd\Driver());
        $img = $manager->read($image->getRealPath())->resize(300, 300);
        $img->toJpeg()->save($uploadPath . $name_gen);

          $image->move($uploadPath, $name_gen);

        $save_url = 'upload/product/thambnail/' . $name_gen;

           // ✅ تحديث البيانات
    $product->update([
         'product_thambnail' => $save_url,
            'updated_at' => Carbon::now(),
    ]);

    // ✅ إشعار النجاح
    $notification = [
        'message' =>  'Product Image Thambnail Updated Successfully',
        'alert-type' => 'success'
    ];

    return redirect()->back()->with($notification);
    }
}

public function UpdateProductMultiimage(Request $request)
{
    if (!$request->has('multi_image')) {
        return redirect()->back()->with([
            'message' => 'No Images Were Selected for Update',
            'alert-type' => 'warning'
        ]);
    }

    foreach ($request->multi_image as $id => $img) {
        $imgDel = MultiImage::findOrFail($id);

        // ✅ حذف الصورة القديمة بأمان
        $oldPath = public_path($imgDel->photo_name);
        if (file_exists($oldPath)) {
            unlink($oldPath);
        }

        // ✅ حفظ الصورة الجديدة
        $make_name = hexdec(uniqid()) . '.' . $img->getClientOriginalExtension();
        $save_path = 'upload/product/multi-image/' . $make_name;
        $manager = new ImageManager(new \Intervention\Image\Drivers\Gd\Driver());
        $image = $manager->read($img->getRealPath())->resize(800, 800);
        $image->toJpeg()->save('upload/product/multi-image/' . $make_name);


        // ✅ تحديث السجل في قاعدة البيانات
        $imgDel->update([
            'photo_name' => $save_path,
            'updated_at' => Carbon::now(),
        ]);
    }

    return redirect()->back()->with([
        'message' => 'Product Multi Images Updated Successfully',
        'alert-type' => 'success'
    ]);
}

 public function MulitImageDelelte($id){
        $oldImg = MultiImage::findOrFail($id);
        unlink($oldImg->photo_name);

        MultiImage::findOrFail($id)->delete();

        $notification = array(
            'message' => 'Product Multi Image Deleted Successfully',
            'alert-type' => 'success'
        );

        return redirect()->back()->with($notification);

    }// End Method


    public function ProductInactive($id){

        Product::findOrFail($id)->update(['status' => 0]);
        $notification = array(
            'message' => 'Product Inactive',
            'alert-type' => 'success'
        );

        return redirect()->back()->with($notification);

    }// End Method


      public function ProductActive($id){

        Product::findOrFail($id)->update(['status' => 1]);
        $notification = array(
            'message' => 'Product Active',
            'alert-type' => 'success'
        );

        return redirect()->back()->with($notification);

    }// End Method

        public function ProductDelete($id){

        $product = Product::findOrFail($id);
        unlink($product->product_thambnail);
        Product::findOrFail($id)->delete();

        $imges = MultiImage::where('product_id',$id)->get();
        foreach($imges as $img){
            unlink($img->photo_name);
            MultiImage::where('product_id',$id)->delete();
        }

        $notification = array(
            'message' => 'Product Deleted Successfully',
            'alert-type' => 'success'
        );

        return redirect()->back()->with($notification);

    }// End Method
}
