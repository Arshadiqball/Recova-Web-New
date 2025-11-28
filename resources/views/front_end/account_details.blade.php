@extends('front_end.template.layout')
@section('header')
   
@stop

@section('content')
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
                
                  <form class="form-edit-account" enctype="multipart/form-data">

                    <div class="bg-bgblue promo-code-section mb-4">

                      <div class="mb-3 d-flex justify-content-center">
                        <label for="profilePic" class="form-label custom-profile-pic d-flex justify-content-center align-items-center">
                          <svg width="24" height="24" viewBox="0 0 24 24" fill="none" xmlns="http://www.w3.org/2000/svg">
                            <path d="M6.76005 22H17.24C20 22 21.1 20.31 21.23 18.25L21.75 9.99C21.89 7.83 20.17 6 18 6C17.39 6 16.83 5.65 16.55 5.11L15.83 3.66C15.37 2.75 14.17 2 13.15 2H10.86C9.83005 2 8.63005 2.75 8.17005 3.66L7.45005 5.11C7.17005 5.65 6.61005 6 6.00005 6C3.83005 6 2.11005 7.83 2.25005 9.99L2.77005 18.25C2.89005 20.31 4.00005 22 6.76005 22Z" stroke="white" stroke-width="1.5" stroke-linecap="round" stroke-linejoin="round"/>
                            <path opacity="0.4" d="M10.5 8H13.5" stroke="white" stroke-width="1.5" stroke-linecap="round" stroke-linejoin="round"/>
                            <path opacity="0.4" d="M12 18C13.79 18 15.25 16.54 15.25 14.75C15.25 12.96 13.79 11.5 12 11.5C10.21 11.5 8.75 12.96 8.75 14.75C8.75 16.54 10.21 18 12 18Z" stroke="white" stroke-width="1.5" stroke-linecap="round" stroke-linejoin="round"/>
                          </svg>
                          <input type="file" class="w-100 form-control round-shape custom-img-upload" placeholder="First name" name="user_image" id="profilePic">
                          <img src="{{ $user->user_image ? asset($user->user_image) : '' }}" class="img-preview w-100 h-100 round-shape" style="object-fit: cover; display: {{ $user->user_image ? 'block' : 'none' }}">
                        </label>
                      </div>

                    </div>

                    <div class="mb-3">
                      <!-- <label for="mobileNumber" class="form-label">Mobile Number</label> -->
                      <input type="text" class="w-100 form-control round-shape" placeholder="First name" name="firstname" id="firstName" value="{{ $user->first_name }}">
                    </div>
                    <div class="mb-3">
                      <!-- <label for="mobileNumber" class="form-label">Mobile Number</label> -->
                      <input type="text" class="w-100 form-control round-shape" placeholder="Last name" name="lastname" id="lastName" value="{{ $user->last_name }}">
                    </div>
                    <div class="mb-3">
                      <!-- <label for="mobileNumber" class="form-label">Mobile Number</label> -->
                      <input type="email" class="w-100 form-control round-shape" placeholder="Email address" name="email" id="emailAddress" value="{{ $user->email }}" readonly>
                    </div>
                    <div class="mb-3">
                      
                        
                        <button type="submit" class="themeht-btn primary-btn w-100 round-shape">
                            <span>Save Changes</span>
                        </button>
                      </a>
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
              <li class="active">
                <a href="{{ route('accountDetails') }}">Edit Profile</a>
              </li>
              <li>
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

@stop

@section('script')


@stop
