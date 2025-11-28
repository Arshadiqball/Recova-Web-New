<?php

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Route;
use App\Http\Controllers;

/*
|--------------------------------------------------------------------------
| API Routes
|--------------------------------------------------------------------------
|
| Here is where you can register API routes for your application. These
| routes are loaded by the RouteServiceProvider within a group which
| is assigned the "api" middleware group. Enjoy building your API!
|
*/

Route::namespace('App\Http\Controllers\Api\v1')->prefix("v1/auth")->name("api.v1.auth")->group(function () {
    Route::post('email_login', 'AuthController@email_login')->name('email_login');
    Route::post('phone_login', 'AuthController@phone_login')->name('phone_login');
    Route::post('signup', 'AuthController@signup')->name('signup');
    Route::post('confirm_phone_code', 'AuthController@confirm_phone_code')->name('confirm_phone_code');
    Route::post('add_user_profile', 'AuthController@add_user_profile')->name('add_user_profile');
    Route::post('social_login', 'AuthController@social_login')->name('social_login');
    Route::post('resend_code', 'AuthController@resend_code')->name('resend_code');
    Route::post('verify_otp', 'AuthController@verify_otp')->name('verify_otp');
    Route::post('logout', 'AuthController@logout')->name('logout');
    Route::post('delete_user', 'AuthController@delete_account')->name('delete_user');
  });


  Route::namespace('App\Http\Controllers\Api\v1')->prefix("v1")->name("api.v1.")->group(function () {
      
      Route::post('/cancel_booking', 'BookingController@cancel_booking')->name('cancel_booking');
    Route::post('/my_profile', 'UsersController@my_profile')->name('my_profile');
    Route::post('/update_user_profile', 'UsersController@update_user_profile');

    Route::post('get_mobile_otp', 'ChangeMobileController@get_mobile_otp')->name('get_mobile_otp');
  Route::post('resend_mobile_otp',  'ChangeMobileController@resend_mobile_otp')->name('resend_mobile_otp');
  Route::post('change_mobile', 'ChangeMobileController@change_mobile')->name('change_mobile');


    Route::post('/vehicle_make', 'VehicleController@vehicle_make')->name('vehicle_make');
    Route::post('/vehicle_model', 'VehicleController@vehicle_model')->name('vehicle_model');
    Route::post('/year', 'VehicleController@year')->name('year');
    Route::post('/vehicle_type', 'VehicleController@vehicle_type')->name('vehicle_type');
    Route::post('/vehicle_color', 'VehicleController@vehicle_color')->name('vehicle_color');


    Route::post('/add_a_car', 'VehicleController@add_a_car')->name('add_a_car');
    Route::post('/edit_car', 'VehicleController@edit_car')->name('edit_car');
    Route::post('/delete_car', 'VehicleController@delete_car')->name('delete_cars');
    Route::post('/my_vehicles', 'VehicleController@my_vehicles')->name('my_vehicles');
    Route::post('/my_vehicle_details', 'VehicleController@my_vehicle_details')->name('my_vehicle_details');

    Route::post('/add_card', 'CardController@add_card')->name('add_card');
    Route::post('/my_cards', 'CardController@my_cards')->name('my_cards');
    Route::post('/my_card_details', 'CardController@my_card_details')->name('my_card_details');
    Route::post('/delete_card', 'CardController@delete_card')->name('delete_card');
    Route::post('/set_card_default', 'CardController@set_card_default')->name('set_card_default');
    
    Route::post('/brand', 'TintingController@brand')->name('brand');
    Route::post('/tinting_price', 'TintingController@tinting_price')->name('tinting_price');
    Route::post('/apply_coupon_tinting', 'TintingController@apply_coupon_tinting')->name('apply_coupon_tinting');

    Route::post('/recovery_type', 'RecoveryController@recovery_type')->name('recovery_type');
    Route::post('/apply_coupon_recovery', 'RecoveryController@apply_coupon_recovery')->name('apply_coupon_recovery');

    Route::post('/hourly_rate', 'MaidController@hourly_rate')->name('hourly_rate');
    Route::post('/apply_coupon_maid', 'MaidController@apply_coupon_maid')->name('apply_coupon_maid');

    Route::post('/subscriptions', 'SubscriptionController@subscriptions')->name('subscriptions');
    Route::post('/subscription_place_order', 'SubscriptionController@subscription_place_order')->name('subscription_place_order');
    Route::post('/subscription_payment_success', 'SubscriptionController@subscription_payment_success')->name('subscription_payment_success');
    Route::post('/my_subscriptions', 'SubscriptionController@my_subscriptions')->name('my_subscriptions');
    Route::post('/my_subscription_details', 'SubscriptionController@my_subscription_details')->name('my_subscription_details');

    
    Route::post('/home', 'CMS@home')->name('home');
    Route::post('/home_ios', 'CMS@home_ios')->name('home_ios');
    Route::post('/ninjas', 'CMS@ninjas')->name('ninjas');
    Route::post('/pricing', 'CMS@pricing')->name('pricing');
    Route::post('/pricing_checkout', 'CMS@pricing_checkout')->name('pricing_checkout');
    
    Route::post('/pricing_old', 'CMS@pricing_old')->name('pricing_old');
    Route::post('/price_settings', 'CMS@price_settings')->name('price_settings');
    Route::post('/get_page', 'CMS@get_page');
    Route::post('/get_faq', 'CMS@get_faq');
    Route::post('/get_help', 'CMS@gethelp');
    Route::post('/get_discount_info', 'CMS@getDiscountInfo');
    
    Route::post('/cancel_reasons', 'CMS@cancel_reasons');
    
    Route::post('/booking_create', 'BookingController@carwashbooking')->name('carwashbooking');
    Route::post('/payment_success', 'BookingController@payment_success')->name('payment_success');
    Route::post('/my_bookings', 'BookingController@my_bookings')->name('my_bookings');
    Route::post('/my_booking_details', 'BookingController@my_booking_details')->name('my_booking_details');
    Route::post('/add_rating', 'BookingController@add_rating')->name('add_rating');
    Route::post('/time_slote', 'BookingController@time_slote')->name('time_slote');
    Route::post('/booking_animation', 'BookingController@booking_animation')->name('booking_animation');
    Route::post('/add_to_cart', 'BookingController@add_to_cart')->name('add_to_cart');
    Route::post('/remove_cart', 'BookingController@remove_cart')->name('remove_cart');
    Route::post('/get_user_cart', 'BookingController@get_user_cart')->name('get_user_cart');
    Route::post('/place_order', 'BookingController@place_order')->name('place_order');
    Route::post('/d7_place_order', 'BookingController@d7_place_order')->name('d7_place_order');
    Route::post('/complete_order', 'BookingController@complete_order')->name('complete_order');
    Route::post('/updated_cart_address', 'BookingController@updated_cart_address')->name('updated_cart_address');
    Route::post('/get_checkout', 'BookingController@get_checkout')->name('get_checkout');
    Route::post('/get_user_orders', 'BookingController@get_user_orders')->name('get_user_orders');
    Route::post('/get_order_detail', 'BookingController@get_order_detail')->name('get_order_detail');
    
    
    Route::post('/add_address', 'UsersController@add_address')->name('add_address');
    Route::post('/edit_address', 'UsersController@edit_address')->name('edit_address');
    Route::post('/delete_address', 'UsersController@delete_address')->name('delete_address');
    Route::post('/list_address', 'UsersController@list_address')->name('list_address');
    Route::post('/set_default', 'UsersController@setdefault')->name('set_default');
    Route::post('/get_default', 'UsersController@getdefault')->name('getdefault');


    Route::post('/states', 'CMS@states')->name('states');
    Route::post('/cities', 'CMS@cities')->name('cities');
    Route::get('/countries', 'CMS@countrylist')->name('countries');
    Route::post('/category', 'CMS@category')->name('category');
    Route::post('/services', 'CMS@services')->name('category');
    Route::post('/submit_contact_us', 'CMS@submit_contact_us');
    Route::post('/update_location', 'BookingController@update_location')->name('update_location');
    Route::post('/cancel_order', 'BookingController@cancel_order')->name('cancel_order');
    Route::post('/reschedule_booking', 'BookingController@reschedule_booking')->name('reschedule_booking');
    Route::post('/apply_coupon', 'CMS@apply_coupon')->name('apply_coupon');

    //packages list and payment routes
    Route::post('/package_list', 'MembershipController@getPackagesList')->name('package_list');
    Route::post('package_checkout', 'MembershipController@checkout')->name('package_checkout');
    Route::post('package_payment_init', 'MembershipController@paymentInit')->name('package_payment_init');
    Route::post('package_payment_success', 'MembershipController@paymentSuccess')->name('package_payment_success'); 
    
    
    Route::post('/product_list', 'Products@getProductList')->name('product_list');
    Route::post('/get_brand_list', 'Products@getBrandsList')->name('get_brand_list');
    Route::post('/product_like_dislike', 'Products@product_like_dislike')->name('product_like_dislike');
   // Route::post('/complete_order', 'Products@complete_order')->name('complete_order');
    Route::post('/mark_complete_order', 'Products@change_status')->name('mark_complete_order');
    Route::post('/product_you_may_like', 'Products@productYouMayList')->name('product_you_may_like');
    
    
    Route::post('/product_detail', 'Products@getProductDetail')->name('product_detail');
    
    
  });
  

  Route::namespace('App\Http\Controllers\Api\v1\staff')->prefix("v1/staff")->group(function () {
    Route::post('login', 'AuthController@login')->name('login');
    Route::post('phone_login', 'AuthController@phone_login')->name('phone_login');
    Route::post('verify_otp', 'AuthController@verify_otp')->name('verify_otp');
    
    Route::post('bookings', 'StaffBookingController@get_driver_orders')->name('bookings');
    Route::post('booking_details', 'StaffBookingController@get_order_detail')->name('booking_details');
    Route::post('change_status', 'StaffBookingController@change_status')->name('change_status');
    Route::post('mute_order', 'StaffBookingController@mute_order')->name('mute_order');
    Route::post('/my_profile', 'UsersController@my_profile')->name('my_profile');
    Route::post('/update_user_profile', 'UsersController@update_user_profile');
    Route::post('reject_order', 'StaffBookingController@reject_order')->name('reject_order');
  });
  
  Route::namespace('App\Http\Controllers\Api\v2')->middleware(['check.api.token'])->prefix("v2")->name("api.v2")->group(function () {
        Route::post('check_user','D7AuthController@get_user');
        Route::post('/states', 'CMS@states')->name('states');
        Route::post('/cities', 'CMS@cities')->name('cities');
        Route::get('/countries', 'CMS@countrylist')->name('countries');
        Route::post('/category', 'CMS@category')->name('category');
        Route::post('/services', 'CMS@services')->name('services');
        Route::post('/vehicle_make', 'VehicleController@vehicle_make')->name('vehicle_make');
        Route::post('/vehicle_model', 'VehicleController@vehicle_model')->name('vehicle_model');
        Route::post('/year', 'VehicleController@year')->name('year');
        Route::post('/vehicle_type', 'VehicleController@vehicle_type')->name('vehicle_type');
        Route::post('/vehicle_color', 'VehicleController@vehicle_color')->name('vehicle_color');
    
    
        Route::post('/add_a_car', 'VehicleController@add_a_car')->name('add_a_car');
        Route::post('/add_address', 'UsersController@add_address')->name('add_address');
        Route::post('/edit_address', 'UsersController@edit_address')->name('edit_address');
        Route::post('/delete_address', 'UsersController@delete_address')->name('delete_address');
        Route::post('/list_address', 'UsersController@list_address')->name('list_address');
        Route::post('/my_vehicles', 'VehicleController@my_vehicles')->name('my_vehicles');
        Route::post('/time_slote', 'BookingController@time_slote')->name('time_slote');
        
        Route::post('/d7_place_order', 'BookingController@d7_place_order')->name('d7_place_order');
        Route::post('/get_checkout', 'BookingController@get_checkout')->name('get_checkout');
        Route::post('/add_to_cart', 'BookingController@add_to_cart')->name('add_to_cart');
  });
  