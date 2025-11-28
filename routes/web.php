<?php

use Illuminate\Support\Facades\Route;

/*
|--------------------------------------------------------------------------
| Web Routes
|--------------------------------------------------------------------------
|
| Here is where you can register web routes for your application. These
| routes are loaded by the RouteServiceProvider within a group which
| contains the "web" middleware group. Now create something great!
|
 */

// Route::get('/', function () {
//     //broadcast(new DemoEvent('karthik'));
//     return view('welcome');
// });


Route::get('/', [App\Http\Controllers\front\HomeController::class, 'index'])->name('home');
Route::get('/book-carwash', [App\Http\Controllers\front\HomeController::class, 'bookcarwash'])->name('book-carwash');

Route::get('/pay_order_amount', [App\Http\Controllers\PaymentController::class, 'pay_order_amount'])->name('pay_order_amount');
Route::get('/payment_success', [App\Http\Controllers\PaymentController::class, 'payment_success'])->name('payment_success');
Route::get('/payment_success_order', [App\Http\Controllers\PaymentController::class, 'payment_success_order'])->name('payment_success_order');
Route::get('/payment_cancel', [App\Http\Controllers\PaymentController::class, 'payment_cancel'])->name('payment_cancel');
Route::get('/pay_success', [App\Http\Controllers\PaymentController::class, 'pay_success'])->name('pay_success');
Route::get('/pay_fail', [App\Http\Controllers\PaymentController::class, 'pay_fail'])->name('pay_fail');

Route::get('/privacy-policy', [App\Http\Controllers\front\HomeController::class, 'privacypolicy'])->name('privacy-policy');
Route::get('/terms-and-conditions', [App\Http\Controllers\front\HomeController::class, 'termsandconditions'])->name('terms-and-conditions');
Route::get('/faqs', [App\Http\Controllers\front\HomeController::class, 'get_faq'])->name('faqs');
Route::get('/delete-account', [App\Http\Controllers\front\HomeController::class, 'delete_account'])->name('delete-account');

Route::get('/clear', 'App\Http\Controllers\admin\LoginController@clear')->name('clear');

Route::post('/sendLoginOtp', 'App\Http\Controllers\front\UserController@sendLoginOtp')->name('sendLoginOtp');
Route::post('/confirmLoginOtp', 'App\Http\Controllers\front\UserController@confirmLoginOtp')->name('confirmLoginOtp');

Route::post('/sendRegisterOtp', 'App\Http\Controllers\front\UserController@sendRegisterOtp')->name('sendRegisterOtp');
Route::post('/confirmRegisterOtp', 'App\Http\Controllers\front\UserController@confirmRegisterOtp')->name('confirmRegisterOtp');
Route::get('/userdashboard', 'App\Http\Controllers\front\UserController@dashboard')->name('userdashboard');
Route::get('/logoutuser', 'App\Http\Controllers\front\UserController@logout')->name('logoutuser'); 
Route::post('/update-profile','App\Http\Controllers\front\UserController@updateProfile')->name('update-profile');
Route::post('/request-phone-change', 'App\Http\Controllers\front\UserController@requestPhoneChange')->name('request-phone-change');
Route::post('/verify-phone-otp', 'App\Http\Controllers\front\UserController@verifyPhoneOtp')->name('verify-phone-otp');


Route::get('/myAddresses', [App\Http\Controllers\front\UserController::class, 'myAddresses'])->name('myAddresses');
Route::get('/accountDetails', [App\Http\Controllers\front\UserController::class, 'accountDetails'])->name('accountDetails');
Route::get('/changenumber', [App\Http\Controllers\front\UserController::class, 'changenumber'])->name('changenumber');
Route::get('/deleteaccount', [App\Http\Controllers\front\UserController::class, 'deleteaccount'])->name('deleteaccount');
Route::get('/myvehicles', [App\Http\Controllers\front\UserController::class, 'myvehicles'])->name('myvehicles');
Route::get('/subscritptions', [App\Http\Controllers\front\UserController::class, 'subscritptions'])->name('subscritptions');


Route::get('/create-mc-client', 'App\Http\Controllers\MediaConverterController@createClient');
Route::get('/reset_password_auth', 'App\Http\Controllers\AjaxContoller@reset_password');
Route::get('/reset_password_auth/{id}', 'App\Http\Controllers\AjaxContoller@reset_password');
Route::post('/submit_reset_request', 'App\Http\Controllers\AjaxContoller@submit_reset_request')->name('submit_reset_request');
// Route::get('/', 'App\Http\Controllers\front\HomeController@index');
Route::get('/register', 'App\Http\Controllers\front\HomeController@register');
Route::post('/save_vendor', 'App\Http\Controllers\front\HomeController@save_vendor');
Route::post('/checkAvailability', 'App\Http\Controllers\front\HomeController@checkAvailability');
Route::post("common/states/get_by_country", "App\Http\Controllers\admin\StatesController@get_by_country");
Route::post("common/cities/get_by_state", "App\Http\Controllers\admin\CitiesController@get_by_state");
Route::get('/reset_password', 'App\Http\Controllers\front\HomeController@reset_password');
Route::get('/reset_password/{id}', 'App\Http\Controllers\front\HomeController@reset_password');
Route::post('/new_password', 'App\Http\Controllers\front\HomeController@new_password')->name('vendor.new_password');
Route::any('/update_location', 'App\Http\Controllers\front\HomeController@update_location')->name('update_location');
//Auth::routes();
Route::post("get_moda_sub_category_by_category", "App\Http\Controllers\admin\ModaCategories@moda_sub_category_by_category");

Route::get('/admin', 'App\Http\Controllers\admin\LoginController@login')->name('admin.login');
Route::get('/admin/login', 'App\Http\Controllers\admin\LoginController@login')->name('admin.alogin');
Route::post('admin/check_login', 'App\Http\Controllers\admin\LoginController@check_login')->name('admin.check_login');
Route::get("get_category", "App\Http\Controllers\admin\LoginController@get_category")->name('new_get_category');
Route::namespace('App\Http\Controllers\admin')->prefix('admin')->middleware('admin')->name('admin.')->group(function () {

    Route::get('polygon_map/create', 'PolygonMapController@create')->name('polygon_map.create')->middleware('permission:location_on_map-create');
    Route::post("polygon_map_rates", "PolygonMapController@store")->name("polygon_map.store")->middleware('permission:location_on_map-save');
    Route::get('polygon_map', 'PolygonMapController@index')->name('polygon_map')->middleware('permission:location_on_map');
    Route::get("polygon_map/edit/{id}", "PolygonMapController@create")->name("polygon_map.edit")->middleware('permission:location_on_map-edit');
    Route::get("polygon_map/list", "PolygonMapController@list")->name("polygon_map.list")->middleware('permission:location_on_map');
    Route::post("polygon_map/change_status", "PolygonMapController@changeStatus")->name("polygon_map.status")->middleware('permission:location_on_map-save');
    Route::delete("polygon_map/delete/{id}", "PolygonMapController@destroy")->name("polygon_map.destroy")->middleware('permission:location_on_map-delete');

    Route::get('roles', 'RoleController@index')->name('roles.index')->middleware('permission:roles');
    Route::get('roles/create', 'RoleController@create')->name('roles.create')->middleware('permission:roles-create');
    Route::post('roles', 'RoleController@store')->name('roles.store')->middleware('permission:roles-create');
    Route::get('roles/edit/{id}', 'RoleController@edit')->name('roles.edit')->middleware('permission:roles-edit');
    Route::put('roles/update/{id}', 'RoleController@update')->name('roles.update')->middleware('permission:roles-save');
    Route::delete('roles/delete/{id}', 'RoleController@destroy')->name('roles.destroy')->middleware('permission:roles-delete');
    

    Route::post('check_exciting_event', 'DoggyPlayTimeDatesController@check_exciting_event')->name('check_exciting_event');
    Route::get('vendor/dates/{vendor_id}', 'DoggyPlayTimeDatesController@getDiningDates')->name('vendor.doggy.dates');
    Route::post('vendor/add-dates', 'DoggyPlayTimeDatesController@addDateToService')->name('vendor.add-dates');
    Route::get('vendor_update_dates_data', 'DoggyPlayTimeDatesController@dining_update_dates_data')->name('dining_update_dates_data');
    Route::post('vendor/delete-date', 'DoggyPlayTimeDatesController@deleteDates')->name('vendor.delete-date');
    Route::post('vendor/delete-date-request', 'DoggyPlayTimeDatesController@deleteDateRequest')->name('vendor.delete-date-request');


    Route::get('change-password', 'AdminController@changePassword')->name('change.password');
    Route::post('change-password', 'AdminController@changePasswordSave')->name('change.password.save');
    Route::get('logout', 'LoginController@logout')->name('logout');
    Route::get('dashboard', 'DashboardController@dashboard')->name('dashboard');
    Route::get('import_data', 'ProductImportExport@importData')->name('import_data');
    Route::get('import_export', 'ProductImportExport@import_export')->name('import_export');
    Route::post('Excel/upload_file', 'ProductImportExport@upload_file')->name('upload_file');
    Route::get('start_import', 'ProductImportExport@start_import')->name('start_import');
    Route::post('Excel/upload_zip_file', 'ProductImportExport@upload_zip_file')->name('upload_zip_file');
    Route::post('Excel/startUnzipImage', 'ProductImportExport@startUnzipImage')->name('startUnzipImage');
    Route::post('Excel/export', 'ProductImportExport@export_product')->name('export_product_post');
    Route::get('Excel/export', 'ProductImportExport@export_product')->name('export_product');

    Route::get('report/customers', 'CustomersController@index')->name('customer_report')->middleware('permission:customer_report');
    Route::get('report/vendors', 'TechnicianController@index')->name('vendor_report')->middleware('permission:vendor_report');
    Route::get('report/stores', 'ReportController@stores')->name('store_report');
    Route::get('report/orders', 'OrderController@index')->name('order_report')->middleware('permission:order_report');
    Route::get('report/commission', 'ReportController@commission')->name('commission_report');
    Route::get('report/out_of_stock', 'ReportController@outofstock')->name('out_of_stock');
    
    Route::get("contact_us", "ContactUs@index");
    
    Route::get("ratings", "Review@index")->middleware('permission:order_ratings');
    Route::get("product_ratings", "Review@product_ratings")->middleware('permission:product_ratings');

    Route::get("category", "Category@index")->middleware('permission:services');
    Route::get("category/create", "Category@create")->middleware('permission:services-create');
    Route::post("category/change_status", "Category@change_status");
    Route::get("category/edit/{id}", "Category@edit")->middleware('permission:services-edit');
    Route::get("category/time_slote/{id}", "TechnicianController@time_slote");
    Route::delete("category/delete/{id}", "Category@destroy")->middleware('permission:services-delete');
    Route::post("save_category", "Category@store")->middleware('permission:services-save');
    Route::match(array('GET', 'POST'), 'category/sort', 'Category@sort');
    Route::get("category/get_category", "Category@get_category")->name('get_category');
    //Division Routes
    Route::get("division", "Division@index");
    Route::get("division/create", "Division@create");
    Route::post("save_division", "Division@store");
    Route::post("division/change_status", "Category@change_status");
    Route::get("division/edit/{id}", "Division@edit");
    Route::delete("division/delete/{id}", "Division@destroy");
    // food category routes
    Route::get("food_category", "FoodCategoryController@index");
    Route::get("food_category/create", "FoodCategoryController@create");
    Route::post("food_category/change_status", "FoodCategoryController@change_status");
    Route::get("food_category/edit/{id}", "FoodCategoryController@edit");
    Route::delete("food_category/delete/{id}", "FoodCategoryController@destroy");
    Route::post("save_food_category", "FoodCategoryController@store");
    Route::match(array('GET', 'POST'), 'food_category/sort', 'FoodCategoryController@sort');

    Route::get("brand", "Brand@index")->middleware('permission:brand');
    Route::get("brand/create", "Brand@create")->middleware('permission:brand-create');
    Route::post("brand/change_status", "Brand@change_status");
    Route::get("brand/edit/{id}", "Brand@edit")->middleware('permission:brand-edit');
    Route::delete("brand/delete/{id}", "Brand@destroy")->middleware('permission:brand-delete');
    Route::post("save_brand", "Brand@store")->middleware('permission:brand-save');
    Route::match(array('GET', 'POST'), 'brand/sort', 'Brand@sort');
    
    
    Route::get("product_categories", "ProductCategories@index")->middleware('permission:product_category');
    Route::get("product_categories/create", "ProductCategories@create")->middleware('permission:product_category-create');
    Route::post("product_categories/change_status", "ProductCategories@change_status");
    Route::get("product_categories/edit/{id}", "ProductCategories@edit")->middleware('permission:product_category-edit');
    Route::delete("product_categories/delete/{id}", "ProductCategories@destroy")->middleware('permission:product_category-delete');
    Route::post("save_product_categories", "ProductCategories@store")->middleware('permission:product_category-save');
    Route::match(array('GET', 'POST'), 'brand/sort', 'ProductCategories@sort');

    Route::get("deligates", "DeligateController@index");
    Route::get("deligate/create", "DeligateController@create");
    Route::post("deligates/change_status", "DeligateController@change_status");
    Route::get("deligates/edit/{id}", "DeligateController@edit");
    Route::delete("deligates/delete/{id}", "DeligateController@destroy");
    Route::post("save_deligate", "DeligateController@store");
    Route::match(array('GET', 'POST'), 'brand/sort', 'Brand@sort');



    Route::get("account_type", "AccountTypeController@index");
    Route::get("account_type/create", "AccountTypeController@create");
    Route::get("account_type/edit/{id}", "AccountTypeController@edit");
    Route::delete("account_type/delete/{id}", "AccountTypeController@destroy");
    Route::post("save_account_type", "AccountTypeController@store");

    Route::get("activity_type", "ActivityTypeController@index");
    Route::get("activity_type/create", "ActivityTypeController@create");
    Route::get("activity_type/edit/{id}", "ActivityTypeController@edit");
    Route::delete("activity_type/delete/{id}", "ActivityTypeController@destroy");
    Route::post("save_activity_type", "ActivityTypeController@store");
    Route::post("get_activities", "ActivityTypeController@get_activities")->name('get_activities');


    Route::get("industry_type", "IndustryTypesController@index");
    Route::get("industry_type/create", "IndustryTypesController@create");
    Route::post("industry_type/change_status", "IndustryTypesController@change_status");
    Route::get("industry_type/edit/{id}", "IndustryTypesController@edit");
    Route::delete("industry_type/delete/{id}", "IndustryTypesController@destroy");
    Route::post("save_industry_type", "IndustryTypesController@store");
    Route::match(array('GET', 'POST'), 'industry_type/sort', 'IndustryTypesController@sort');



    Route::resource("store_type", "StoreTypeController");
    Route::post("store_type/change_status", "StoreTypeController@change_status");
    Route::get("store_type/edit/{id}", "StoreTypeController@edit");
    Route::delete("store_type/delete/{id}", "StoreTypeController@destroy");


    Route::post("products/loadProductAttribute", "ProductController@loadProductAttribute");
    Route::post("products/loadProductVariations", "ProductController@loadProductVariations");
    Route::post("products/linkNewAttrForProduct", "ProductController@linkNewAttrForProduct");

    Route::get("products", "ProductController@index");
    Route::get("product/create/{store_id?}", "ProductController@create");
    Route::post("product/add_product", "ProductController@add_product");
    Route::get("products/edit/{id}", "ProductController@create");
    Route::delete("products/delete/{id}", "ProductController@delete_product");
    Route::delete("products/delete_doc/{id}", "ProductController@delete_document");
    Route::post("products/change_status", "ProductController@change_status");

    Route::post("products/get_by_category", "ProductController@get_by_category");

    Route::get("products_requests", "ProductController@products_requests");
    Route::get("products/add_to_product/{id}", "ProductController@add_to_product");
    Route::delete("products/delete_prd_req_doc/{id}", "ProductController@delete_prd_req_doc");
    Route::post("product/req_to_prd", "ProductController@req_to_prd");

    Route::post("products/unlinkAttrFromProduct", "ProductController@unlinkAttrFromProduct");
    Route::post("products/removeProductImage", "ProductController@removeProductImage");

    Route::get('product/export', 'ProductController@export')->name('product.export');
    Route::post('product/import', 'ProductController@import')->name('product.import');
    Route::post('product/image_upload', 'ProductController@unzip_image')->name('product.image_upload');
    Route::get('product/download_format', 'ProductController@download_format')->name('product.download_format');

    Route::get("products/store/{store_id}", "ProductController@index")->name('store.products');

    // food products 
    Route::get("food_products", "FoodProductController@index")->name('food_products');
    Route::get("food_product/create/{store_id?}", "FoodProductController@create");
    Route::post("food_product/add_product", "FoodProductController@add_product")->name('food_product.add_product');
    Route::get("food_products/edit/{id}", "FoodProductController@create");
    Route::delete("food_products/delete/{id}", "FoodProductController@delete_product");
    Route::delete("food_products/delete_doc/{id}", "FoodProductController@delete_document");
    Route::post("food_products/change_status", "FoodProductController@change_status");
    Route::post("food_products/removeProductImage", "FoodProductController@removeProductImage");

    //food heading
    Route::get('food_product/comboRow', 'FoodProductController@comboRow')->name('food_product.combo.row');
    Route::get('food_product/itemRow', 'FoodProductController@itemRow')->name('food_product.item.row');
    Route::post('food_product/heading', 'FoodItemsController@storeHeading')->name('food_product.heading.store');
    Route::post('food_product/items', 'FoodItemsController@storeItems')->name('food_product.items.store');


    Route::resource("coupons", "CouponsController")->middleware('permission:coupons');

    Route::resource("country", "CountryController")->middleware('permission:country');

    Route::resource("project_purpose", "ProjectPurposeController");
    Route::resource("room", "RoomController");
    Route::resource("square_footage", "SquareFootageController");
    Route::resource("aspect_of_room", "AspectofRoomController");
    Route::resource("type_of_property", "TypeofPropertyController");
    Route::resource("current_project_status", "CurrentProjectStatusController");

    Route::resource("bank", "BankController");

    Route::resource("admin_user_designation", "AdminUserDesignation");

    Route::resource("admin_users", "AdminUserController")->middleware('permission:adminusers');
    Route::post("admin_users/change_status", "AdminUserController@change_status");
    Route::post("admin_users/verify", "AdminUserController@verify");
    Route::get("admin_users/update_permission/{id}", "AdminUserController@update_permission");
    Route::post("save_privilege", "AdminUserController@save_privilege");


    Route::resource("vendors", "VendorsController");
    Route::post("vendors/change_status", "VendorsController@change_status");
    Route::post("vendors/verify", "VendorsController@verify");


    Route::get("customers/blocked_users", "CustomersController@blocked_users");
    Route::get("customers/reported_users", "CustomersController@reported_users");
    Route::resource("customers", "CustomersController")->middleware('permission:customers');
    Route::post("customers/change_status", "CustomersController@change_status");
    Route::post("customers/verify", "CustomersController@verify");
    Route::get("customer/member_ships", "CustomersController@memberShips");

    Route::get("technician/blocked_users", "TechnicianController@blocked_users");
    Route::get("technician/reported_users", "TechnicianController@reported_users");
    Route::resource("technician", "TechnicianController")->middleware('permission:technician');
    Route::post("technician/change_status", "TechnicianController@change_status");
    Route::get("technician/time_slote/{id}", "TechnicianController@time_slote");
    Route::post("technician/verify", "TechnicianController@verify");
    Route::post("technician/time_slote_save", "TechnicianController@time_slote_save");

    Route::resource("wholeSellers", "WholeSellersController");
    Route::get("all", "WholeSellersController@all");
    Route::post("wholeSellers/change_status", "WholeSellersController@change_status");
    Route::post("wholeSellers/verify", "WholeSellersController@verify");
    Route::get("menu", "MenuController@menu");
    Route::post("menu/update", "MenuController@updateMenu");
    Route::get("menu/{id}/add-item", "MenuController@addItem")->name('menu.add-item');
    Route::get("menu/edit-item/{id}", "MenuController@editItem")->name('menu.edit-item');
    Route::post("menu/save-item", "MenuController@saveItem")->name('menu.save-item');

    Route::resource("delivery_representative", "DeliveryRepresentativeController");
    Route::post("delivery_representative/change_status", "DeliveryRepresentativeController@change_status");
    Route::post("delivery_representative/verify", "DeliveryRepresentativeController@verify");

    Route::resource("services_providers", "ServicesProvidersController");
    Route::post("services_providers/change_status", "ServicesProvidersController@change_status");
    Route::post("services_providers/verify", "ServicesProvidersController@verify");
    Route::get('service-requests', 'ServicesProvidersController@serviceRequests')->name('service-requests');

    Route::resource("individuals", "IndividualsController");
    Route::post("individuals/change_status", "IndividualsController@change_status");
    Route::post("individuals/verify", "IndividualsController@verify");

    Route::resource("reservations", "ReservationsController");
    Route::post("reservations/change_status", "ReservationsController@change_status");
    Route::post("reservations/verify", "ReservationsController@verify");

    Route::resource("commercial_centers", "CommercialCentersController");
    Route::post("commercial_centers/change_status", "CommercialCentersController@change_status");
    Route::post("commercial_centers/verify", "CommercialCentersController@verify");
    Route::post("commercial_centers/verify", "CommercialCentersController@verify");


    Route::resource("store_managers_type", "StoremanagersTypeController");

    Route::resource("store_managers", "StoremanagersController");
    Route::post("store_managers/change_status", "StoremanagersController@change_status");


    Route::get('product_attribute', 'AttributeController@index');
    Route::post('attribute_save', 'AttributeController@save');
    Route::post('attribute_value_save', 'AttributeController@save_atr_values');
    Route::get('attribute_edit/{id}', 'AttributeController@edit');
    Route::post("attribute/change_status", "AttributeController@change_status");

    Route::delete("attribute/delete/{id}", "AttributeController@delete_attribute");
    Route::get("attribute_values/{id}", "AttributeController@attribute_values");
    Route::delete("attribute_values/delete/{id}", "AttributeController@delete_attribute_value");
    Route::get('attribute_values_edit/{id}', 'AttributeController@edit_attribute_value');


    // Route::get("attributes","AttributeController@index");
    // Route::get("attributes/create","AttributeController@create");
    // Route::post("attributes/change_status","AttributeController@change_status");
    // Route::get("attributes/edit/{id}","AttributeController@edit");
    // Route::delete("attributes/delete/{id}","AttributeController@destroy");
    // Route::post("save_attributes","AttributeController@store");

    Route::get("attribute_values/{id}", "AttributeController@attribute_values");
    Route::post('attribute_value_save', 'AttributeController@save_atr_values');
    Route::delete("attribute_values/delete/{id}", "AttributeController@delete_attribute_value");
    Route::get('attribute_values_edit/{id}', 'AttributeController@edit_attribute_value');

    Route::get("states", "StatesController@index")->middleware('permission:states');
    Route::get("states/create", "StatesController@create")->middleware('permission:states-create');
    Route::post("states/change_status", "StatesController@change_status")->middleware('permission:states-save');
    Route::get("states/edit/{id}", "StatesController@edit")->middleware('permission:states-edit');
    Route::delete("states/delete/{id}", "StatesController@destroy")->middleware('permission:states-delete');
    Route::post("save_states", "StatesController@store")->middleware('permission:states-save');
    Route::post("states/get_by_country", "StatesController@get_by_country");

    Route::get("cities", "CitiesController@index")->middleware('permission:cities');
    Route::get("cities/create", "CitiesController@create")->middleware('permission:cities-create');
    Route::post("cities/change_status", "CitiesController@change_status");
    Route::get("cities/edit/{id}", "CitiesController@edit")->middleware('permission:cities-edit');
    Route::delete("cities/delete/{id}", "CitiesController@destroy")->middleware('permission:cities-delete');
    Route::post("save_cities", "CitiesController@store")->middleware('permission:cities-save');
    Route::post("cities/get_by_state", "CitiesController@get_by_state");

    Route::get("manufacturer", "ManufacturerController@index")->name('manufacturer.index')->middleware('permission:manufacturer');
    Route::get("manufacturer/create", "ManufacturerController@create")->name('manufacturer.create')->middleware('permission:manufacturer-create');
    Route::post("manufacturer/change_status", "CitiesController@change_status")->name('manufacturer.change_status');
    Route::get("manufacturer/edit/{id}", "ManufacturerController@edit")->name('manufacturer.edit')->middleware('permission:manufacturer-edit');
    Route::post("manufacturer/update/{id}", "ManufacturerController@update")->name('manufacturer.update')->middleware('permission:manufacturer-save');
    Route::delete("manufacturer/delete/{id}", "ManufacturerController@delete")->name('manufacturer.delete')->middleware('permission:manufacturer-delete');
    Route::post("manufacturer_save", "ManufacturerController@store")->name('manufacturer.store')->middleware('permission:manufacturer-save');

    Route::post("booking/get_vehicles", "BookingController@get_vehicle_by_user_id");
    Route::post("booking/time_slote", "BookingController@time_slote");
    
    Route::get("booking/pay_order_amount", "BookingController@pay_order_amount");
    Route::get("carwashbookings", "BookingController@index")->name('carwashbookings.index');
    Route::get("createbookings", "BookingController@create")->name('createbookings.create');
    Route::get("createdetailingbooking", "BookingController@createdetailing")->name('createdetailingbooking.createdetailing');
    Route::post("storebookings", "BookingController@store")->name('storebookings.store');

    Route::get("manualbooking", "BookingController@manualOrderCreate")->name('manualbooking.create');
    Route::get("order_delete/{id}", "BookingController@order_delete")->name('order_delete.create');
    Route::post("storemanualbooking", "BookingController@manualOrderStore")->name('storemanualbooking.store');

    Route::get("bookings_details/{id}", "BookingController@details");
    Route::get("detailingbookings", "BookingController@Detailing")->name('detailingbookings.Detailing');
    Route::get("recoverybookings", "BookingController@Recovery")->name('recoverybookings.Recovery');
    Route::get("createrecoverybookings", "BookingController@createrecovery")->name('createrecoverybookings.createrecovery');
    Route::get("tintingbookings", "BookingController@Tinting")->name('tintingbookings.Tinting');
    Route::get("createtintingbookings", "BookingController@createtinting")->name('createtintingbookings.createtinting');
    Route::get("repairingbookings", "BookingController@Repairing")->name('repairingbookings.Repairing');
    Route::get("createrepairingbookings", "BookingController@createrepairing")->name('createrepairingbookings.createrepairing');
    Route::get("maidbookings", "BookingController@maidbookings")->name('carwashbookings.maidbookings');
    Route::get('/cancel-booking/{id}',"BookingController@cancel_booking")->name('cancel.booking');

    Route::get("booking/get_price_detils", "BookingController@get_price_detils");
    Route::get("booking/get_price_detils_rep_booking", "BookingController@get_price_detils_rep_booking");

    Route::get("vehilce/model/create", "VehicleModelController@create")->middleware('permission:model-create');
    Route::get("vehilce/model", "VehicleModelController@index")->middleware('permission:model');
    Route::get("vehilce/model/edit/{id}", "VehicleModelController@edit")->middleware('permission:model-edit');
    Route::post("vehilce/model/update/{id}", "VehicleModelController@update")->middleware('permission:model-save');
    Route::delete("vehilce/model/delete/{id}", "VehicleModelController@destroy")->middleware('permission:model-delete');
    Route::post("vehilce/model/store", "VehicleModelController@store")->middleware('permission:model-save');

    Route::get("vehilce/type/create", "VehicleTypeController@create")->middleware('permission:vehicle_type-create');
    Route::get("vehilce/type", "VehicleTypeController@index")->middleware('permission:vehicle_type');
    Route::get("vehilce/type/edit/{id}", "VehicleTypeController@edit")->middleware('permission:vehicle_type-edit');
    Route::post("vehilce/type/update/{id}", "VehicleTypeController@update")->middleware('permission:vehicle_type-save');
    Route::delete("vehilce/type/delete/{id}", "VehicleTypeController@destroy")->middleware('permission:vehicle_type-delete');
    Route::post("vehilce/type/store", "VehicleTypeController@store")->middleware('permission:vehicle_type-save');

    Route::get("vehicle/create", "VehicleController@create");
    Route::get("vehicle", "VehicleController@index");
    Route::post("vehicle/save", "VehicleController@store");
    Route::get("vehicle/edit/{id}", "VehicleController@edit");
    Route::post("vehicle/update", "VehicleController@update");
    Route::delete("vehicle/delete/{id}", "VehicleController@destroy");
    Route::get("vehicle/get_model", "VehicleController@getmodel");


    Route::get("requests", "ManufacturerController@inspectionRequest");
    Route::get("qoutation-requests", "ManufacturerController@qoutationList");

    Route::get("pictures", "PicturesController@index");
    Route::post("pictures/change_status", "PicturesController@change_status");
    Route::delete("pictures/delete/{id}", "PicturesController@destroy");

    Route::get("videos", "VideosController@index");
    Route::post("videos/change_status", "VideosController@change_status");
    Route::delete("videos/delete/{id}", "VideosController@destroy");

    Route::get("store", "StoreController@index");
    Route::get("store/create", "StoreController@create");
    Route::post("store/change_status", "StoreController@change_status");
    Route::post("store/verify", "StoreController@verify");
    Route::get("store/edit/{id}", "StoreController@edit");
    Route::delete("store/delete/{id}", "StoreController@destroy");
    Route::delete("store/delete_image/{id}", "StoreController@delete_image");
    Route::post("save_store", "StoreController@store");
    Route::post("store/get_by_vendor", "StoreController@get_by_vendor");
    Route::match(array('GET', 'POST'), 'store/sort', 'StoreController@sort');

    Route::get("orders", "OrderController@index")->middleware('permission:bookings');
    
    Route::get("order_details/{id}", "OrderController@details");
    Route::post("order/change_status", "OrderController@change_status");
    Route::post("order/cancel_order", "OrderController@cancel_order");
    Route::post("order/assign_ninja", "OrderController@assign_ninja");
    Route::post('order/update-slot', "OrderController@update_slot")->name('order.update-slot');
    Route::get("order_edit/{id}", "OrderController@edit_order");
    Route::get('calendar', 'OrderController@calendar')->name('calendar');
    Route::get('calendar/data', 'OrderController@calendarData')->name('calendar.data');



    Route::get("inspection_requests", "InspectionRequestsController@index");
    Route::get("inspection_requests_details/{id}", "InspectionRequestsController@details");
    Route::post("inspection_requests/change_status", "InspectionRequestsController@change_status");
    Route::post("inspection_requests/change_status_accept", "InspectionRequestsController@change_status_accept");
    Route::post("inspection_requests/cancel_order", "InspectionRequestsController@cancel_order");
    Route::get('/download/{filename}', 'InspectionRequestsController@downloadFile')->name('download.file');


    Route::get("quotation", "QuotationController@index");
    Route::get("quotation_details/{id}", "QuotationController@details");
    Route::post("quotation_requests/change_status", "QuotationController@change_status");
    Route::post("quotation_requests/change_status_accept", "QuotationController@change_status_accept");
    Route::post("quotation_requests/cancel_order", "QuotationController@cancel_order");
    Route::post('store-quotation', 'QuotationController@storeQuotation')->name('store.quotation');
    Route::post('store-inspection', 'InspectionRequestsController@storeInspection')->name('store.inspection');
    

    Route::get("wholesaler/orders", "WholesaleOrderController@index");
    Route::get("wholesaler/order_details/{id}", "WholesaleOrderController@details");
    Route::post("wholesaler/order_change_status", "WholesaleOrderController@order_change_status");
    //Banner
    Route::get("banners", "BannerController@index")->middleware('permission:app_banners');
    Route::match(array('GET', 'POST'), 'banner/create', 'BannerController@create')->middleware('permission:app_banners-create');
    Route::get("banner/edit/{id}", "BannerController@edit")->middleware('permission:app_banners-edit');
    Route::post("banner/update", "BannerController@update")->middleware('permission:app_banners-save');
    Route::delete("banner/delete/{id}", "BannerController@delete")->middleware('permission:app_banners-delete');

    Route::get("banner/get_category", "BannerController@get_category");


    Route::get('cms_pages', 'PagesController@index')->name('cms_pages')->middleware('permission:cms');
    Route::get('page/create', 'PagesController@create')->name('cms_pages.add')->middleware('permission:cms-create');
    Route::get('page/edit/{id}', 'PagesController@edit')->name('cms_pages.edit')->middleware('permission:cms-edit');
    Route::post('page/save', 'PagesController@save')->name('cms_pages.save')->middleware('permission:cms-save');
    Route::delete('page/delete/{id}', 'PagesController@delete')->name('cms_pages.delete')->middleware('permission:cms-delete');
    Route::get('contact_details', 'PagesController@contact_details')->name('contact_details')->middleware('permission:contact_settings');
    Route::post("contact_us_setting_store", "PagesController@contact_us_setting_store")->name('contact_us_setting_store')->middleware('permission:contact_settings-save');
    Route::get('settings', 'PagesController@settings')->middleware('permission:settings');
    Route::post("setting_store", "PagesController@setting_store")->name('setting_store')->middleware('permission:settings-save');

    Route::match(array('GET', 'POST'), 'questions/sort', 'QuestionsController@sort');
    Route::resource("questions", "QuestionsController");
    Route::resource("enquiry", "EnquiryController");
    Route::get("enquiry/details/{id}", "EnquiryController@details");
    

    //FAQ
    Route::get("faq", "FaqController@index")->middleware('permission:faq');
    Route::match(array('GET', 'POST'), 'faq/create', 'FaqController@create')->middleware('permission:faq-create');
    Route::get("faq/edit/{id}", "FaqController@edit")->middleware('permission:faq-edit');
    Route::post("faq/update", "FaqController@update")->middleware('permission:faq-save');
    Route::delete("faq/delete/{id}", "FaqController@delete")->middleware('permission:faq-delete');

    Route::get("help", "HelpController@index");
    Route::match(array('GET', 'POST'), 'help/create', 'HelpController@create');
    Route::get("help/edit/{id}", "HelpController@edit");
    Route::post("help/update", "HelpController@update");
    Route::delete("help/delete/{id}", "HelpController@delete");

    Route::post('load_vendor', 'StoreController@load_vendor');

    Route::get('notifications/list','NotificationController@index')->name('notification.list')->middleware('permission:notification');
Route::get('notifications/create','NotificationController@create')->name('notification.create')->middleware('permission:notification-create');
Route::get('notifications/edit/{id}','NotificationController@edit')->name('notification.edit')->middleware('permission:notification-edit');
Route::delete('notifications/delete/{id}','NotificationController@delete')->name('notification.delete')->middleware('permission:notification-delete');


Route::post('notifications/submit','NotificationController@submit')->name('notification.submit');
Route::post('notifications/update','NotificationController@update')->name('notification.update');
Route::post('notifications/list/data','NotificationController@getNotiList')->name('getNotiList');
Route::get('notifications/getListUser','NotificationController@getListUser')->name('getListUser');
Route::get('notifications/getSearchUser','NotificationController@getSearchUser')->name('getSearchUser');
Route::post('notifications/status_change/{id}','NotificationController@change_status')->name('notification.status_change');


    Route::match(array('GET', 'POST'), 'change_password', 'UsersController@change_password');
    Route::match(array('GET', 'POST'), 'change_user_password', 'UsersController@change_user_password');

    Route::get("moda_category", "ModaCategories@index");
    Route::get("moda_category/create", "ModaCategories@create");
    Route::post("moda_category/change_status", "ModaCategories@change_status");
    Route::get("moda_category/edit/{id}", "ModaCategories@edit");
    Route::delete("moda_category/delete/{id}", "ModaCategories@destroy");
    Route::post("save_moda_category", "ModaCategories@store");
    Route::match(array('GET', 'POST'), 'moda_category/sort', 'ModaCategories@sort');

    Route::post("moda_sub_category_by_category", "ModaCategories@moda_sub_category_by_category");
    Route::resource("skin_color", "SkinColor")->middleware('permission:skin_color');
    Route::post("skin_color/change_status", "SkinColor@change_status");

    Route::resource("hair_color", "HairColor");
    Route::post("hair_color/change_status", "HairColor@change_status");

    Route::resource("public_business_infos", "PublicBusinessInfo");
    Route::post("public_business_infos/change_status", "PublicBusinessInfo@change_status");
    Route::resource("hash_tags", "HashTag");





    //irfan
    Route::get("breed", "Breed@index");
    Route::get("breed/create", "Breed@create");
    Route::post("breed/change_status", "Breed@change_status");
    Route::get("breed/edit/{id}", "Breed@edit");
    Route::delete("breed/delete/{id}", "Breed@destroy");
    Route::post("save_breed", "Breed@store");
    Route::post("breed/get_by_species", "Breed@get_by_species");

    Route::get("insurance_provider", "InsuranceProvider@index");
    Route::get("insurance_provider/create", "InsuranceProvider@create");
    Route::post("insurance_provider/change_status", "InsuranceProvider@change_status");
    Route::get("insurance_provider/edit/{id}", "InsuranceProvider@edit");
    Route::delete("insurance_provider/delete/{id}", "InsuranceProvider@destroy");
    Route::post("save_insurance_provider", "InsuranceProvider@store");


    Route::resource("pets", "Pets");
    Route::post("pets/change_status", "Pets@change_status");

    Route::get("species", "PetSpecies@index");
    Route::get("species/create", "PetSpecies@create");
    Route::post("species/change_status", "PetSpecies@change_status");
    Route::get("species/edit/{id}", "PetSpecies@edit");
    Route::delete("species/delete/{id}", "PetSpecies@destroy");
    Route::post("save_species", "PetSpecies@store");
    

    Route::resource("doctors", "Doctor");
    Route::post("doctors/change_status", "Doctor@change_status");
    Route::post("doctors/get_events", "Doctor@get_events")->name('get_events');
    Route::post("doctors/add_event", "Doctor@add_event")->name('add_event');
    Route::post("doctors/remove_event", "Doctor@remove_event")->name('remove_event');

    Route::resource("groomers", "Groomer");
    Route::post("groomers/change_status", "Groomer@change_status");

    Route::post("groomers/get_events", "Groomer@get_events")->name('groomer_get_events');
    Route::post("groomers/add_event", "Groomer@add_event")->name('groomer_add_event');
    Route::post("groomers/remove_event", "Groomer@remove_event")->name('groomer_remove_event');
    
    Route::resource("appointment_types", "AppointmentType");
    Route::post("appointment_types/change_status", "AppointmentType@change_status");

    Route::resource("appointment_times", "AppointmentTime");
    Route::post("appointment_times/change_status", "AppointmentTime@change_status");

    Route::resource("room_types", "RoomType");
    Route::post("room_types/change_status", "RoomType@change_status");

    Route::resource("feeding_schedules", "FeedingSchedule");
    Route::post("feeding_schedules/change_status", "FeedingSchedule@change_status");

    Route::resource("services", "Service");
    Route::post("services/change_status", "Service@change_status");


    Route::resource("pricing", "PricingController");
    Route::get("get_services", "PricingController@getservices");
    Route::get("get_model", "PricingController@getModel");

    Route::resource("tintingbrands", "TintingBrandController");
    Route::post("tintingbrands/change_status", "TintingBrandController@change_status");

    Route::resource("maidpricing", "MaidPricingController");

    Route::resource("memberships", "MembershipController")->middleware('permission:subscriptions');
    Route::post("memberships/change_status", "MembershipController@change_status");

    Route::resource("recoverytype", "RecoveryTypes");
    Route::post("recoverytype/change_status", "RecoveryTypes@change_status");

    Route::resource("service_quotes", "ServiceQuote");
    Route::post("service_quotes/change_status", "ServiceQuote@change_status");
    Route::get("service_quotes/view/{id}", "ServiceQuote@view");
    Route::post("service_quotes/change_quote_status", "ServiceQuote@change_quote_status");

    Route::resource("grooming_types", "GroomingType");
    Route::post("grooming_types/change_status", "GroomingType@change_status");

    Route::resource("playtime_staffs", "PlaytimeStaff");
    Route::post("playtime_staffs/change_status", "PlaytimeStaff@change_status");

    Route::resource("foods", "Food");
    Route::post("foods/change_status", "Food@change_status");
});

/***Vendors***/

Route::get('/vendor', 'App\Http\Controllers\vendor\LoginController@login')->name('vendor.login');
Route::post('vendor/check_login', 'App\Http\Controllers\vendor\LoginController@check_login')->name('vendor.check_login');
Route::get('/forgot-password', 'App\Http\Controllers\vendor\LoginController@forgotpassword')->name('vendor.forgot');
Route::post('vendor/check_user', 'App\Http\Controllers\vendor\LoginController@check_user')->name('vendor.check_user');

Route::namespace('App\Http\Controllers\vendor')->prefix('vendor_sign_up')->name('vendor_sign_up.')->group(function () {
    Route::resource("vendors", "VendorsController");
});

Route::namespace('App\Http\Controllers\vendor')->prefix('vendor')->middleware('vendor')->name('vendor.')->group(function () {

    Route::get('change-password', 'AdminController@changePassword')->name('change.password');
    Route::post('change-password', 'AdminController@changePasswordSave')->name('change.password.save');
    Route::get('logout', 'LoginController@logout')->name('logout');
    Route::get('dashboard', 'DashboardController@dashboard')->name('dashboard');
    Route::resource("vendors", "VendorsController");

    Route::post("states/get_by_country", "StatesController@get_by_country");
    Route::post("cities/get_by_state", "CitiesController@get_by_state");
    

    /***Stores***/
    Route::get("store", "StoreController@index");
    Route::get("store/create", "StoreController@create");
    Route::post("store/change_status", "StoreController@change_status");
    Route::post("store/verify", "StoreController@verify");
    Route::get("store/edit/{id}", "StoreController@edit");
    Route::delete("store/delete/{id}", "StoreController@destroy");
    Route::delete("store/delete_image/{id}", "StoreController@delete_image");
    Route::post("save_store", "StoreController@store");
    Route::post("store/get_by_vendor", "StoreController@get_by_vendor");

    /***storeManager***/
    Route::resource("store_managers", "StoremanagersController");
    Route::post("store_managers/change_status", "StoremanagersController@change_status");

    Route::get("privilege", "PrivilegeController@privilege");
    Route::post("save_privilege", "PrivilegeController@save_privilege");

    Route::resource("store_managers_type", "StoremanagersTypeController");

    //designation
    Route::resource("designation", "DesignationController");

    /***Products***/
    Route::post("products/loadProductAttribute", "ProductController@loadProductAttribute");
    Route::post("products/loadProductVariations", "ProductController@loadProductVariations");
    Route::post("products/linkNewAttrForProduct", "ProductController@linkNewAttrForProduct");

    Route::get("products", "ProductController@index")->middleware('permission:product');

    Route::get("product/create", "ProductController@create")->middleware('permission:product-create');
    Route::post("product/add_product", "ProductController@add_product")->middleware('permission:save');
    Route::get("products/edit/{id}", "ProductController@create")->middleware('permission:product-edit');
    Route::delete("products/delete/{id}", "ProductController@delete_product")->middleware('permission:product-delete');
    Route::delete("products/delete_doc/{id}", "ProductController@delete_document");
    Route::post("products/change_status", "ProductController@change_status");
    Route::get("products_requests", "ProductController@products_requests");
    Route::get("products/add_to_product/{id}", "ProductController@add_to_product");
    Route::delete("products/delete_prd_req_doc/{id}", "ProductController@delete_prd_req_doc");
    Route::post("product/req_to_prd", "ProductController@req_to_prd");

    Route::post("products/unlinkAttrFromProduct", "ProductController@unlinkAttrFromProduct");
    Route::post("products/removeProductImage", "ProductController@removeProductImage");

    Route::get('product/export', 'ProductController@export')->name('product.export');
    Route::post('product/import', 'ProductController@import')->name('product.import');
    Route::post('product/image_upload', 'ProductController@unzip_image')->name('product.image_upload');
    Route::get('product/download_format', 'ProductController@download_format')->name('product.download_format');


    Route::get("orders", "OrderController@index");
    Route::get("order_details/{id}", "OrderController@details");
    Route::post("order/change_status", "OrderController@change_status");
    Route::post("order/change_return_status", "OrderController@change_return_status");
    Route::post("order/cancel_order", "OrderController@cancel_order");
    Route::get("order_edit/{id}", "OrderController@edit_order");

    

    /***VendorProfile***/
    Route::get('my_profile', 'VendorsController@MyProfile');

    Route::match(array('GET', 'POST'), 'change_password', 'UsersController@change_password');

    Route::get('import_export', 'ProductImportExport@import_export')->name('import_export');
    Route::post('Excel/export', 'ProductImportExport@export_product')->name('export_product_post');
    Route::get('Excel/export', 'ProductImportExport@export_product')->name('export_product');
    Route::post('Excel/upload_file', 'ProductImportExport@upload_file')->name('upload_file');
    Route::get('start_import', 'ProductImportExport@start_import')->name('start_import');
    Route::post('Excel/upload_zip_file', 'ProductImportExport@upload_zip_file')->name('upload_zip_file');
    Route::post('Excel/startUnzipImage', 'ProductImportExport@startUnzipImage')->name('startUnzipImage');



    Route::get("pictures", "PicturesController@index");
    Route::post("pictures/change_status", "PicturesController@change_status");
    Route::delete("pictures/delete/{id}", "PicturesController@destroy");

    Route::get("videos", "VideosController@index");
    Route::post("videos/change_status", "VideosController@change_status");
    Route::delete("videos/delete/{id}", "VideosController@destroy");
});

/***StoreManager***/

Route::get('/store', 'App\Http\Controllers\vendor\LoginController@login')->name('store.login');
//Route::get('/store', 'App\Http\Controllers\store\LoginController@login')->name('store.login');
Route::post('store/check_login', 'App\Http\Controllers\store\LoginController@check_login')->name('store.check_login');
Route::namespace('App\Http\Controllers\store')->prefix('store')->middleware('store')->name('store.')->group(function () {

    Route::get('change-password', 'AdminController@changePassword')->name('change.password');
    Route::post('change-password', 'AdminController@changePasswordSave')->name('change.password.save');
    Route::get('logout', 'LoginController@logout')->name('logout');
    Route::get('dashboard', 'DashboardController@dashboard')->name('dashboard');
    Route::resource("vendors", "VendorsController");

    /***Stores***/
    Route::get("store", "StoreController@index");
    Route::get("store/create", "StoreController@create");
    Route::post("store/change_status", "StoreController@change_status");
    Route::post("store/verify", "StoreController@verify");
    Route::get("store/edit/{id}", "StoreController@edit");
    Route::delete("store/delete/{id}", "StoreController@destroy");
    Route::delete("store/delete_image/{id}", "StoreController@delete_image");
    Route::post("save_store", "StoreController@store");
    Route::post("store/get_by_vendor", "StoreController@get_by_vendor");

    Route::resource("store_manager", "StoreManagerController");

    /***StoreManagerProfile***/
    Route::get('my_profile', 'StoreManagerController@MyProfile');
});
