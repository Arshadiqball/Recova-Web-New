@extends('front_end.template.layout')
@section('header')
   
@stop

@section('content')
<!--page title start-->

<section class="dark-bg pb-3">
    <div class="container">
        <div class="row justify-content-center mt-4 mt-lg-5">
            <div class="col-lg-8 text-center">
                <h1 class="text-white mb-0 fs-1">My Account</h1>
            </div>
        </div>
    </div>
</section>

<!--page title end-->


<!--body content start-->

<div class="page-content">

<section class="pt-5 pb-2">
  <div class="container">
    <div class="row">
      <div class="col-12 col-lg-8 mb-3 mb-lg-0 order-lg-1">

        <div class="booking-wrap cart-page my-oder-page">

                <div class="service-detals-wrap mb-4">

                <div class="top-heading-area">
                  <h3 class="main-title">Change
                  <span class="fw-bold">Mobile Number</span></h3> 
                  <p class="text-gray text-small">Enter your mobile number, registered number</p>
                </div>
                  <form class="change-phone-edit-account">
                    @php
                      $dialCode = Auth::user()->dial_code ?? '971'; // default UAE
                      $phone = Auth::user()->phone ?? ''; // user’s number without dial code
                    @endphp

                    <div class="mb-3">
                      <!-- <label for="mobileNumber" class="form-label">Mobile Number</label> -->
                      <input type="tel" class="w-100 find-service-input form-control round-shape" placeholder="Mobile number" id="mobileNumberchange" maxlength="9" value="{{ $phone }}" data-dial="{{ $dialCode }}">
                    </div>
                    <input type="hidden" name="dial_code" id="dialCode">
                    <div class="mb-3">
                      <!-- <a href="#" data-bs-toggle="modal" data-bs-target="#otpModal" class="themeht-btn primary-btn w-100 text-center round-shape">
                        <span>Submit</span>
                      </a> -->
                      <button type="submit" class="themeht-btn primary-btn w-100 text-center round-shape">
                          <span>Submit</span>
                        </button>
                    </div>
                  </form>

                </div>




            </div>

      </div>
      <div class="col-12 col-lg-4 pe-lg-8">
        <div class="service-sidebar js-sticky">
          <div class="service-widget">
            <h5 class="widget-title">{{ Auth::user()->first_name }} {{ Auth::user()->last_name }}</h5>
            <ul class="service-menu list-unstyled mb-0">
              <li>
                <a href="{{ route('userdashboard') }}">My Orders</a>
              </li>
              <li>
                <a href="{{ route('myAddresses') }}">My Address</a>
              </li>
              <li>
                <a href="{{ route('myvehicles') }}">My Vehicles</a>
              </li>
              <li>
                <a href="{{ route('subscritptions') }}">Subscription</a>
              </li>
              <!--<li>
                <a href="#">Wishlist</a>
              </li>-->
              <li>
                <a href="{{ route('accountDetails') }}">Edit Profile</a>
              </li>
              <li class="active">
                <a href="{{ route('changenumber') }}">Change Mobile Number</a>
              </li>
              <li>
                <a href="{{ route('deleteaccount') }}">Delete Account</a>
              </li>
              <li>
                <a class="red-clr" href="{{ route('logoutuser') }}">Logout</a>
              </li>
            </ul>
          </div>
        </div>
      </div>
    </div>
  </div>
</section>

</div>

<!--body content end--> 

@stop

@section('script')
@stop