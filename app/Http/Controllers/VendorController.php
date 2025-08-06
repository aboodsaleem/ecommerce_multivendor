<?php

namespace App\Http\Controllers;

use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Hash;

class VendorController extends Controller
{
    public function vendorDashboard(){

        return view('vendor.index');
    }
    public function vendorlogin(){

        return view('vendor.vendor_login');
    }

        public function vendorProfile(){
        $id = Auth::user()->id;
        $vendor = User::find($id);

        return view('vendor.vendor_profile_view',compact('vendor'));
    }

    public function updateProfile(Request $request){


    $id = Auth::user()->id;
    $vendor = User::findOrFail($id);

    $save_url = $vendor->photo; // إذا لم يتم رفع صورة جديدة، نستخدم القديمة

    // ✅ إذا تم رفع صورة جديدة
    if ($request->hasFile('photo')) {
        $image = $request->file('photo');
        $name_gen = hexdec(uniqid()) . '.' . $image->getClientOriginalExtension();

        $uploadPath = public_path('upload/vendor_images/');
        if (!file_exists($uploadPath)) {
            mkdir($uploadPath, 0755, true);
        }

        // ✅ حذف الصورة القديمة إن وُجدت
        if ($vendor->photo && file_exists(public_path($vendor->photo))) {
            unlink(public_path($vendor->photo));
        }

        // ✅ تعديل حجم الصورة وحفظها


          $image->move($uploadPath, $name_gen);

        $save_url = 'upload/vendor_images/' . $name_gen;
    }

    // ✅ تحديث البيانات
    $vendor->update([
        'name' => $request->name,
        'username' => $request->username,
        'email' => $request->email,
        'phone' =>$request->phone,
        'address' =>$request->address,
        'photo' => $save_url,
    ]);

    // ✅ إشعار النجاح
    $notification = [
        'message' => 'تم تحديث  بنجاح',
        'alert-type' => 'success'
    ];

    return redirect()->back()->with($notification);
}

public function vendorChangePassword() {
    return view('vendor.vendor_change_password');
}

public function vendorUpdatePassword(Request $request)
{
    $id = Auth::user()->id;
    $vendor = User::findOrFail($id);
    $request->validate([
        'old_password' => 'required',
        'new_password' => 'required|confirmed|min:8|different:old_password',
    ], [
        'old_password.required' => 'يرجى إدخال كلمة المرور القديمة.',
        'new_password.required' => 'يرجى إدخال كلمة المرور الجديدة.',
        'new_password.confirmed' => 'تأكيد كلمة المرور غير مطابق.',
        'new_password.min' => 'كلمة المرور يجب أن تكون 8 أحرف على الأقل.',
        'new_password.different' => 'كلمة المرور الجديدة يجب أن تختلف عن القديمة.',
    ]);

    if (!Hash::check($request->old_password, Auth::user()->password)) {
        return back()->with('error', 'كلمة المرور القديمة غير صحيحة.');
    }

    $vendor->update([
        'password' => Hash::make($request->new_password),
    ]);

    return back()->with('status', 'تم تغيير كلمة المرور بنجاح.');
}
public function registerVendor(){
    return view('vendor.registervendor');
}


    public function vendorDestroy(Request $request){
        Auth::guard('web')->logout();

        $request->session()->invalidate();

        $request->session()->regenerateToken();

        return redirect()->route('vendor.login');
}

public function VendorRegister(Request $request) {

        $request->validate([
            'name' => ['required', 'string', 'max:255'],
            'email' => ['required', 'string', 'email', 'max:255', 'unique:users'],
            'password' => ['required', 'confirmed'],
        ]);

        User::create([   
            'name' => $request->name,
            'username' => $request->username,
            'email' => $request->email,
            'phone' => $request->phone,
            'vendor_join' => $request->vendor_join,
            'password' => Hash::make($request->password),
            'role' => 'vendor',
            'status' => 'inactive',
        ]);

          $notification = array(
            'message' => 'Vendor Registered Successfully',
            'alert-type' => 'success'
        );

        return redirect()->route('vendor.login')->with($notification);

    }// End Mehtod
}
