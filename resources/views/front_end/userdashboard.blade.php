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
                  <div class="item-box d-flex justify-content-between align-items-center mb-4 position-relative">
                    <div class="">
                      <img class="serv-icon" src="{{ asset('') }}front_end/images/1504548087853680.png" alt="">
                      <span class="service-badge">Car Wash</span>
                    </div>
                    <div class="vehicle-detail ms-3">
                      <div class="d-flex justify-content-between">
                        <h6 class="mb-1 fw-bold">#20120125</h6>
                        <p class="mb-0 d-flex align-items-center fw-bold"><img class="currancy me-1" src="{{ asset('') }}front_end/images/UAE_Dirham01_Symbol_450806.svg" alt=""> 75.00</p>
                      </div>
                      <p class="mb-0 d-flex align-items-center">Al Rashidiya, Sheikh Khalifa Bin Za...</p>
                      <p class="mb-0 d-flex align-items-center Cancelled-text">Cancelled</p>
                      
                    </div>
                    <a href="order-details.html" class="link-overlay"></a>
                  </div>

                  <div class="item-box d-flex justify-content-between align-items-center mb-4 position-relative">
                    <div class="">
                      <img class="serv-icon" src="{{ asset('') }}front_end/images/1504548087853680.png" alt="">
                      <span class="service-badge">Car Wash</span>
                    </div>
                    <div class="vehicle-detail ms-3">
                      <div class="d-flex justify-content-between">
                        <h6 class="mb-1 fw-bold">#20120125</h6>
                        <p class="mb-0 d-flex align-items-center fw-bold"><img class="currancy me-1" src="{{ asset('') }}front_end/images/UAE_Dirham01_Symbol_450806.svg" alt=""> 75.00</p>
                      </div>
                      <p class="mb-0 d-flex align-items-center">Al Rashidiya, Sheikh Khalifa Bin Za...</p>
                      <p class="mb-0 d-flex align-items-center Cancelled-text">Cancelled</p>
                      
                    </div>
                    <a href="order-details.html" class="link-overlay"></a>
                  </div>
                  <div class="item-box d-flex justify-content-between align-items-center mb-4 position-relative">
                    <div class="">
                      <img class="serv-icon" src="{{ asset('') }}front_end/images/1504548087853680.png" alt="">
                      <span class="service-badge">Car Wash</span>
                    </div>
                    <div class="vehicle-detail ms-3">
                      <div class="d-flex justify-content-between">
                        <h6 class="mb-1 fw-bold">#20120125</h6>
                        <p class="mb-0 d-flex align-items-center fw-bold"><img class="currancy me-1" src="{{ asset('') }}front_end/images/UAE_Dirham01_Symbol_450806.svg" alt=""> 75.00</p>
                      </div>
                      <p class="mb-0 d-flex align-items-center">Al Rashidiya, Sheikh Khalifa Bin Za...</p>
                      <p class="mb-0 d-flex align-items-center Cancelled-text">Cancelled</p>
                      
                    </div>
                    <a href="order-details.html" class="link-overlay"></a>
                  </div>
                  <div class="item-box d-flex justify-content-between align-items-center mb-4 position-relative">
                    <div class="">
                      <img class="serv-icon" src="{{ asset('') }}front_end/images/1504548087853680.png" alt="">
                      <span class="service-badge">Car Wash</span>
                    </div>
                    <div class="vehicle-detail ms-3">
                      <div class="d-flex justify-content-between">
                        <h6 class="mb-1 fw-bold">#20120125</h6>
                        <p class="mb-0 d-flex align-items-center fw-bold"><img class="currancy me-1" src="{{ asset('') }}front_end/images/UAE_Dirham01_Symbol_450806.svg" alt=""> 75.00</p>
                      </div>
                      <p class="mb-0 d-flex align-items-center">Al Rashidiya, Sheikh Khalifa Bin Za...</p>
                      <p class="mb-0 d-flex align-items-center Cancelled-text">Cancelled</p>
                      
                    </div>
                    <a href="order-details.html" class="link-overlay"></a>
                  </div>


              </div>




            </div>


      </div>
      <div class="col-12 col-lg-4 pe-lg-8">
        <div class="service-sidebar js-sticky">
          <div class="service-widget">
            <h5 class="widget-title">{{ Auth::user()->first_name }} {{ Auth::user()->last_name }}</h5>
            <ul class="service-menu list-unstyled mb-0">
              <li class="active">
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