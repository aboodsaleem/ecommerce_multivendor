<?php

use App\Http\Controllers\AdminController;
use App\Http\Controllers\Backend\BrandController;
use App\Http\Controllers\Backend\CategoryController;
use App\Http\Controllers\Backend\ProductController;
use App\Http\Controllers\Backend\SubCategoryController;
use App\Http\Controllers\ProfileController;
use App\Http\Controllers\UserController;
use App\Http\Controllers\VendorController;
use App\Http\Middleware\RedirectIfAuthenticated;
use Illuminate\Support\Facades\Route;

/*
|--------------------------------------------------------------------------
| Web Routes
|--------------------------------------------------------------------------
|
| Here is where you can register web routes for your application. These
| routes are loaded by the RouteServiceProvider and all of them will
| be assigned to the "web" middleware group. Make something great!
|
*/

Route::get('/', function () {
    return view('frontend.index');
})->name('ecommerce');

Route::middleware(['auth', 'role:admin'])->controller(AdminController::class)->group(function () {
   Route::get('/admin/dashboard', 'adminDashboard')->name('admin.dashboard');
   Route::get('/admin/logout',  'AdminDestroy')->name('admin.logout');
   Route::get('/admin/profile','adminProfile')->name('admin.profile');
   Route::post('/admin/update/','updateProfile')->name('admin.update');
   Route::get('admin/change/password', 'AdminChangePassword')->name('admin.change.password');
   Route::post('/admin/update-password' , 'AdminUpdatePassword')->name('admin.update.password');
   Route::get('/inactive/vendor' , 'InactiveVendor')->name('inactive.vendor');
   Route::get('/active/vendor' , 'activeVendor')->name('active.vendor');
   Route::get('/inactive/vendor/details/{id}',  'InactiveVendorDetails')->name('inactive.vendor.details');
   Route::post('/active/vendor/{id}', [AdminController::class, 'ActiveVendorApprove'])->name('active.vendor.approve');
      Route::get('/active/vendor/details/{id}',  'activeVendorDetails')->name('active.vendor.details');
   Route::post('/inactive/vendor/{id}', [AdminController::class, 'inActiveVendorApprove'])->name('inactive.vendor.approve');


});
Route::get('/admin/login',  [AdminController::class , 'AdminLogin'])->name('admin.login')->middleware(RedirectIfAuthenticated::class);;

Route::middleware(['auth', 'role:vendor'])->controller(VendorController::class)->group(function () {
    Route::get('/vendor/dashboard', 'vendorDashboard')->name('vendor.dashboard');
    Route::get('/vendor/profile','vendorProfile')->name('vendor.profile');
    Route::post('/vendor/update/','updateProfile')->name('vendor.update');
    Route::get('vendor/change/password', 'vendorChangePassword')->name('vendor.change.password');
    Route::post('/vendor/update-password' , 'vendorUpdatePassword')->name('vendor.update.password');
    Route::get('/vendor/logout',  'vendorDestroy')->name('vendor.logout');
});
Route::get('/vendor/login',  [VendorController::class , 'vendorlogin'])->name('vendor.login')->middleware(RedirectIfAuthenticated::class);;
Route::get('/register/vendor', [VendorController::class, 'registerVendor'])->name('register.vendor');
Route::post('/register/vendor', [VendorController::class, 'VendorRegister'])->name('register.vendor');


Route::middleware(['auth', 'role:user'])->controller(UserController::class)->group(function () {
    Route::get('/user/dashboard', 'userDashboard')->name('user.dashboard');

    Route::post('/user/update/','userProfileupdate')->name('user.update');
    Route::post('user/update-password' , 'userUpdatePassword')->name('user.update.password');
    Route::get('/user/logout',  'userDestroy')->name('user.logout');
});

Route::controller(BrandController::class)->middleware(['auth','role:admin'])->group(function () {
    Route::get('/all/brand', 'AllBrand')->name('all.brand');
    Route::get('/add/brand', 'addBrand')->name('add.brand');
    Route::post('/store/brand', 'storeBrand')->name('store.brand');
    Route::get('/edit/brand/{id}', 'editBrand')->name('edit.brand');
    Route::post('/update/brand/{id}', 'updateBrand')->name('update.brand');
    Route::get('/delete/brand/{id}', 'DeleteBrand')->name('delete.brand');
});

Route::controller(CategoryController::class)->middleware(['auth','role:admin'])->group(function () {
    Route::get('/all/category', 'Allcategory')->name('all.category');
    Route::get('/add/category', 'addcategory')->name('add.category');
    Route::post('/store/category', 'storecategory')->name('store.category');
    Route::get('/edit/category/{id}', 'editcategory')->name('edit.category');
    Route::post('/update/category/{id}', 'updatecategory')->name('update.category');
    Route::get('/delete/category/{id}', 'Deletecategory')->name('delete.category');
});

Route::controller(SubCategoryController::class)->middleware(['auth','role:admin'])->group(function(){
    Route::get('/all/subcategory' , 'AllSubCategory')->name('all.subcategory');
    Route::get('/add/subcategory' , 'AddsubCategory')->name('add.subcategory');
    Route::post('/store/subcategory' , 'StoreSubCategory')->name('store.subcategory');
    Route::get('/edit/subcategory/{id}' , 'EditsubCategory')->name('edit.subcategory');
    Route::post('/update/subcategory/{id}' , 'UpdatesubCategory')->name('update.subcategory');
    Route::get('/delete/subcategory/{id}' , 'DeletesubCategory')->name('delete.subcategory');
    Route::get('/subcategory/ajax/{category_id}' , 'GetSubCategory');
});

Route::controller(ProductController::class)->group(function(){
    Route::get('/all/product' , 'AllProduct')->name('all.product');
    Route::get('/add/product' , 'Addproduct')->name('add.product');
    Route::post('/store/product' , 'StoreProduct')->name('store.product');
    Route::get('/edit/product/{id}' , 'EditProduct')->name('edit.product');
    Route::post('/update/product/{id}' , 'UpdateProduct')->name('update.product');
    Route::post('/update/Thambnail/{id}' , 'UpdateProductThambnail')->name('update.Thambnail');
    Route::post('/update/multiimage' , 'UpdateProductMultiimage')->name('update.multiimage');
    Route::get('/product/multiimg/delete/{id}' , 'MulitImageDelelte')->name('product.multiimg.delete');
    Route::get('/product/inactive/{id}' , 'ProductInactive')->name('product.inactive');
    Route::get('/product/active/{id}' , 'ProductActive')->name('product.active');
    Route::get('/delete/product/{id}' , 'ProductDelete')->name('delete.product');







});


Route::get('/dashboard', function () {
    return view('dashboard');
})->middleware(['auth', 'verified'])->name('dashboard');

Route::middleware('auth')->group(function () {
    Route::get('/profile', [ProfileController::class, 'edit'])->name('profile.edit');
    Route::patch('/profile', [ProfileController::class, 'update'])->name('profile.update');
    Route::delete('/profile', [ProfileController::class, 'destroy'])->name('profile.destroy');
});

require __DIR__.'/auth.php';
