<?php

namespace App\Http\Controllers\Backend;

use App\Http\Controllers\Controller;
use App\Models\Category;
use Illuminate\Http\Request;
use Intervention\Image\ImageManager;

class CategoryController extends Controller
{
    public function Allcategory() {
    $categories = Category::latest()->get();
    return view('backend.category.category_all', compact('categories'));
}

    public function addcategory() {

    return view('backend.category.addcategory');
}

    public function storecategory(Request $request) {

    // ✅ تحقق من صحة البيانات
    $request->validate([
        'category_name' => 'required|string|max:255',

        'category_image' => 'nullable|image|mimes:jpg,png,jpeg,gif,svg|max:2048',
    ], [
    'category_name.required' => 'Portfolio name is required',
    'category_image.mimes' => 'jpg,png,jpeg,gif,svg  يجب ان تكون الصيغه ',

]);

    $uploadPath = public_path('upload/category/');
    if (!file_exists($uploadPath)) {
        mkdir($uploadPath, 0755, true);
    }

    // ✅ إعداد مدير الصور
    $manager = new ImageManager(new \Intervention\Image\Drivers\Gd\Driver());

    // ✅ التعامل مع الصور المتعددة
        $image  =     $request->file('category_image');
        $name_gen = hexdec(uniqid()) . '.' . $image->getClientOriginalExtension();

        $img = $manager->read($image->getRealPath())->resize(300, 300);
        $img->toJpeg()->save($uploadPath . $name_gen);

        $save_url = 'upload/category/'. $name_gen;

        // ✅ حفظ الصورة في قاعدة البيانات
        Category::create([
        'category_name' => $request->category_name,
        'category_slug' => strtolower(str_replace(' ', '-',$request->category_name)),
        'category_image' => $save_url,

        ]);


    // ✅ إشعار نجاح
    $notification = [
        'message' => 'add brand done',
        'alert-type' => 'success'
    ];

    return redirect()->route('all.category')->with($notification);

}

public function editcategory($id){
    $category = Category::findorFail($id);
    return view('backend.category.editcategory',compact('category'));

}

public function updatecategory(Request $request,$id){

$category = Category::findOrFail($id);

    $save_url = $category->brand_image; // إذا لم يتم رفع صورة جديدة، نستخدم القديمة

    // ✅ إذا تم رفع صورة جديدة
    if ($request->hasFile('category_image')) {
        $image = $request->file('category_image');
        $name_gen = hexdec(uniqid()) . '.' . $image->getClientOriginalExtension();



        // ✅ حذف الصورة القديمة إن وُجدت
        if ($category->category_image && file_exists(public_path($category->category_image))) {
            unlink(public_path($category->category_image));
        }

        $uploadPath = public_path('upload/category/');

        $manager = new ImageManager(new \Intervention\Image\Drivers\Gd\Driver());
        $img = $manager->read($image->getRealPath())->resize(300, 300);
        $img->toJpeg()->save($uploadPath . $name_gen);

          $image->move($uploadPath, $name_gen);

        $save_url = 'upload/category/' . $name_gen;
    }

    // ✅ تحديث البيانات
    $category->update([
        'category_name' => $request->category_name,
        'category_slug' => strtolower(str_replace(' ', '-',$request->category_name)),
        'category_image' => $save_url,
    ]);

    // ✅ إشعار النجاح
    $notification = [
        'message' => 'تم تحديث  بنجاح',
        'alert-type' => 'success'
    ];

    return redirect()->route('all.category')->with($notification);

}

   public function Deletecategory($id){

        $category = Category::findOrFail($id);
        $img = $category->category_image;
        unlink($img);

        $category->delete();

        $notification = array(
            'message' => 'Brand Deleted Successfully',
            'alert-type' => 'success'
        );

        return redirect()->back()->with($notification);

    }// End Method

}
