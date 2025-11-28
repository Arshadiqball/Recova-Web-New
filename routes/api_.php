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
    Route::post('social_login', 'AuthController@social_login')->name('social_login');
    Route::post('resend_code', 'AuthController@resend_code')->name('resend_code');
    Route::post('verify_otp', 'AuthController@verify_otp')->name('verify_otp');
    Route::post('logout', 'AuthController@logout')->name('logout');
    Route::post('delete_user', 'AuthController@delete_account')->name('delete_user');
  });


  Route::namespace('App\Http\Controllers\Api\v1')->prefix("v1")->name("api.v1.")->group(function () {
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

    Route::post('/recovery_type', 'RecoveryController@recovery_type')->name('recovery_type');

    Route::post('/hourly_rate', 'MaidController@hourly_rate')->name('hourly_rate');
    
    Route::post('/home', 'CMS@home')->name('home');
    Route::post('/ninjas', 'CMS@ninjas')->name('ninjas');
    Route::post('/pricing', 'CMS@pricing')->name('pricing');
    Route::post('/price_settings', 'CMS@price_settings')->name('price_settings');
    Route::post('/get_page', 'CMS@get_page');
    Route::post('/get_faq', 'CMS@get_faq');
    Route::post('/get_help', 'CMS@gethelp');
    
    Route::post('/booking_create', 'BookingController@carwashbooking')->name('carwashbooking');
    Route::post('/payment_success', 'BookingController@payment_success')->name('payment_success');
    Route::post('/my_bookings', 'BookingController@my_bookings')->name('my_bookings');
    Route::post('/my_booking_details', 'BookingController@my_booking_details')->name('my_booking_details');
    Route::post('/time_slote', 'BookingController@time_slote')->name('time_slote');


    Route::post('/states', 'CMS@states')->name('states');
    Route::post('/cities', 'CMS@cities')->name('cities');
    Route::get('/countries', 'CMS@countrylist')->name('countries');
    Route::post('/category', 'CMS@category')->name('category');
    Route::post('/services', 'CMS@services')->name('category');
    Route::post('/submit_contact_us', 'CMS@submit_contact_us');
    Route::post('/update_location', 'BookingController@update_location')->name('update_location');
    Route::post('/cancel_order', 'BookingController@cancel_order')->name('cancel_order');
    Route::post('/reschedule_booking', 'BookingController@reschedule_booking')->name('reschedule_booking');
  });
  

  Route::namespace('App\Http\Controllers\Api\v1\staff')->prefix("v1/staff")->group(function () {
    Route::post('login', 'AuthController@login')->name('login');
    Route::post('bookings', 'StaffBookingController@bookings')->name('bookings');
    Route::post('booking_details', 'StaffBookingController@booking_details')->name('booking_details');
    Route::post('change_status', 'StaffBookingController@change_status')->name('change_status');
    Route::post('mute_order', 'StaffBookingController@mute_order')->name('mute_order');
    Route::post('/my_profile', 'UsersController@my_profile')->name('my_profile');
    Route::post('/update_user_profile', 'UsersController@update_user_profile');
    Route::post('reject_order', 'StaffBookingController@reject_order')->name('reject_order');
  });
  