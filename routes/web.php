<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\ContactController;
use App\Http\Controllers\BlogController;
use App\Http\Controllers\HomeController;
use App\Http\Controllers\OrderController;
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

Route::get('/clear', function () {
    Artisan::call('route:cache');
    Artisan::call('config:cache');
    Artisan::call('view:clear');
    Artisan::call('cache:clear');
    
    return "clear";
});
Auth::routes();

Route::get('/' , [HomeController::class , 'index'])->name('home');

Route::get('/free-instant-quote' , [HomeController::class , 'free_instant'])->name('get-quote');
Route::get('/reviews' , [HomeController::class , 'reviews'])->name('reviews');
Route::post('/order_submit' , [OrderController::class , 'order_submit'])->name('order');
Route::post('/patch-type' , [OrderController::class , 'order_service'])->name('order-service');
Route::get('/invoice',        [OrderController::class, 'invoice' ])->name('invoice');
Route::post('/service_order' , [OrderController::class , 'service_order']);
Route::get('/sitemap' , [HomeController::class , 'sitemap'])->name('sitemap');
Route::get('/order-cancellation' , [HomeController::class , 'order_cancellation'])->name('order-cancellation');
Route::get('/privacy-policy' , [HomeController::class , 'privacy_policy'])->name('privacy-policy');
Route::get('/terms-and-conditions' , [HomeController::class , 'terms_and_condition'])->name('terms-and-condition');
Route::get('/return-and-exchange-policy' , [HomeController::class , 'return_and_exchange'])->name('return-and-exchange');
Route::get('/refund-policy' , [HomeController::class , 'refund'])->name('refund');
Route::get('/about-us' , [HomeController::class , 'about_us'])->name('about-us');

//services

Route::get('/iron-on-patches', [HomeController::class, 'iron_patches'])->name('iron-patches');
Route::get('/hat-patches', [HomeController::class, 'custom_hat_patches'])->name('custom-hat-patches');
Route::get('/pvc-patches', [HomeController::class, 'pvc_patches'])->name('pvc-patches');
Route::get('/military-patches', [HomeController::class, 'military_patches'])->name('military-patches');
Route::get('/uniform-patches', [HomeController::class, 'uniform_patches'])->name('uniform-patches');
Route::get('/name-patches', [HomeController::class, 'name_patches'])->name('name-patches');
Route::get('/jacket-patches', [HomeController::class, 'jacket_patches'])->name('jacket-patches');
Route::get('/logo-patches', [HomeController::class, 'logo_patches'])->name('logo-patches');
Route::get('/velcro-patches', [HomeController::class, 'velcro_patches'])->name('velcro-patches');
Route::get('/morale-patches', [HomeController::class, 'morale_patches'])->name('morale-patches');
Route::get('/police-patches', [HomeController::class, 'police_patches'])->name('police-patches');
Route::get('/soccer-patches', [HomeController::class, 'soccer_patches'])->name('soccer-patches');
Route::get('/motorcycle-patches', [HomeController::class, 'motorcycle_patches'])->name('motorcycle-patches');
Route::get('/fire-department-patches', [HomeController::class, 'fire_department_patches'])->name('fire-department-patches');
Route::get('/business-patches', [HomeController::class, 'business_patches'])->name('business-patches');
Route::get('/vector-art', [HomeController::class, 'vector_art'])->name('vector-art');

//digitizing 
Route::get('/logo-digitizing', [HomeController::class, 'logo_digitizing'])->name('logo-digitizing');
Route::get('/cap-digitizing', [HomeController::class, 'cap_digitizing'])->name('cap-digitizing');
Route::get('/3d-puff-digitizing', [HomeController::class, 'puff_digitizing'])->name('puff-digitizing');
Route::get('/chenille-digitizing', [HomeController::class, 'chenille_digitizing'])->name('chenille-digitizing');
Route::get('/applique-digitizing', [HomeController::class, 'applique_digitizing'])->name('applique-digitizing');
Route::get('/jacket-back-digitizing', [HomeController::class, 'jacket_back_digitizing'])->name('jacket-back-digitizing');
Route::get('/vector-artwork-conversion', [HomeController::class, 'vector_artwork_conversion'])->name('vector-artwork-conversion');
Route::get('/tshirt-embroidery-digitizing', [HomeController::class, 'tshirt_embroidery_digitizing'])->name('tshirt-embroidery-digitizing');
Route::get('/sleeve-digitizing', [HomeController::class, 'sleeve_digitizing'])->name('sleeve-digitizing');

//labels

Route::get('/clothing-labels', [HomeController::class, 'clothing_labels'])->name('clothing-labels');
Route::get('/woven-labels', [HomeController::class, 'woven_labels'])->name('woven-labels');
Route::get('/woven-cotton-labels', [HomeController::class, 'woven_cotton_labels'])->name('woven-cotton-labels');
Route::get('/satin-woven-labels', [HomeController::class, 'satin_woven_labels'])->name('satin-woven-labels');
Route::get('/printed-satin-labels', [HomeController::class, 'printed_satin_labels'])->name('printed-satin-labels');
Route::get('/screen-printed-labels', [HomeController::class, 'screen_printed_labels'])->name('screen-printed-labels');
Route::get('/cotton-labels', [HomeController::class, 'cotton_labels'])->name('cotton-labels');
Route::get('/dye-sublimation-labels', [HomeController::class, 'dye_sublimation_labels'])->name('dye-sublimation-labels');
Route::get('/tyvek-labels', [HomeController::class, 'tyvek_labels'])->name('tyvek-labels');
Route::get('/tpu-labels', [HomeController::class, 'tpu_labels'])->name('tpu-labels');
Route::get('/heat-transfer-labels', [HomeController::class, 'heat_transfer_labels'])->name('heat-transfer-labels');
Route::get('/woven-ribbon', [HomeController::class, 'woven_ribbon'])->name('woven-ribbon');
Route::get('/stock-woven-labels', [HomeController::class, 'stock_woven_labels'])->name('stock-woven-labels');
Route::get('/raised-silicone-labels', [HomeController::class, 'raised_silicone_labels'])->name('raised-silicone-labels');

//hang tags

Route::get('/cardstock-hang-tags', [HomeController::class, 'cardstock_hang_tags'])->name('cardstock-hang-tags');
Route::get('/exclusive-hang-tags', [HomeController::class, 'exclusive_hang_tags'])->name('exclusive-hang-tags');
Route::get('/hang-tag-string', [HomeController::class, 'hang_tag_string'])->name('hang-tag-string');

//pins

Route::get('/hard-enamel-pins', [HomeController::class, 'hard_enamel_pins'])->name('hard-enamel-pins');
Route::get('/soft-enamel-pins', [HomeController::class, 'soft_enamel_pins'])->name('soft-enamel-pins');
Route::get('/die-struck-pins', [HomeController::class, 'die_struck_pins'])->name('die-struck-pins');
Route::get('/printed-metal-pins', [HomeController::class, 'printed_metal_pins'])->name('printed-metal-pins');
Route::get('/safety-pins', [HomeController::class, 'safety_pins'])->name('safety-pins');


 // Contacts
Route::post('contacts', [ContactController::class, 'store'])->name('contact.store');
Route::get('/contact-us' , [HomeController::class , 'contact_us'])->name('contact-us');

Route::get('/samples' , [HomeController::class , 'samples'])->name('samples');
Route::get('test', function () {
        return view('test');
    })->name('test');
Route::group(['prefix' => 'admin', 'as' => 'admin.', 'namespace' => 'App\Http\Controllers\Admin', 'middleware' => ['auth', 'verified', 'admin']], function () {
    Route::get('/', 'HomeController@index')->name('home');
    // Permissions
    // Route::delete('permissions/destroy', 'PermissionsController@massDestroy')->name('permissions.massDestroy');
    // Route::resource('permissions', 'PermissionsController');

    // Roles
    // Route::delete('roles/destroy', 'RolesController@massDestroy')->name('roles.massDestroy');
    // Route::resource('roles', 'RolesController');

    // Users
    // Route::delete('users/destroy', 'UsersController@massDestroy')->name('users.massDestroy');
    // Route::resource('users', 'UsersController');

    // Orders
    Route::get('get-orders', 'OrdersController@getOrders')->name('orders.get');
    Route::resource('orders', 'OrdersController');

    // Invoices
    Route::post('generate-invoice/{id}', 'InvoicesController@invoice')->name('invoice');
    Route::resource('invoices', 'InvoicesController');

    // Contacts
    Route::get('get-contacts', 'ContactController@getContacts')->name('contacts.get');
    Route::resource('contacts', 'ContactController');

    // Services
    Route::get('get-services', 'ServicesController@getServices')->name('services.get');
    Route::resource('services', 'ServicesController')->except('show');

    // Blogs
    Route::get('get-blogs', 'BlogsController@getBlogs')->name('blogs.get');
    Route::resource('blogs', 'BlogsController');

    // Customers
    Route::resource('setting', 'WebSettingController');

    // Customers
    Route::resource('customers', 'CustomersController');
    //Change Password
    Route::get('/change-password', 'ProfileController@changePassword')->name('change.password');
    Route::post('/change-password', 'ProfileController@changePasswordUpdate')->name('change.password.update');
});

Route::group(['prefix' => 'customer', 'as' => 'customer.', 'namespace' => 'App\Http\Controllers\Customer', 'middleware' => [ 'auth', 'verified', 'customer']], function () {
    
    Route::get('/', 'HomeController@index')->name('home');

    // Orders
    Route::resource('orders', 'OrdersController');

    // Invoices
    Route::resource('invoices', 'InvoicesController');

    // Profile
    Route::resource('profile', 'ProfileController')->only(['index', 'update']);
    // Change
    Route::get('change-password', 'ProfileController@changePassword')->name('profile.change-password');
    Route::post('change-password', 'ProfileController@changePasswordUpdate')->name('profile.change-password.change');
});

Route::group(['prefix' => 'profile', 'as' => 'profile.', 'namespace' => 'App\Http\Controllers\Auth', 'middleware' => ['auth']], function () {
    // Change password
    if (file_exists(app_path('Http/Controllers/Auth/ChangePasswordController.php'))) {
        Route::get('password', 'ChangePasswordController@edit')->name('password.edit');
        Route::post('password', 'ChangePasswordController@update')->name('password.update');
        Route::post('profile', 'ChangePasswordController@updateProfile')->name('password.updateProfile');
        Route::post('profile/destroy', 'ChangePasswordController@destroy')->name('password.destroyProfile');
    }
    
});

// Blogs
Route::get('/blogs',      [BlogController::class, 'index'])->name('blogs');
Route::get('{slug}',      [BlogController::class, 'show'])->name('blogs.show');
Route::get('blogs/category/{slug}', [BlogController::class, 'category'])->name('blogs.category');
Route::get('blogs/s', [BlogController::class, 'search'])->name('blogs.search');
