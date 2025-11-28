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
                  <div class="item-box mb-3">
                    <div class=" d-flex justify-content-between align-items-center mb-4 position-relative">
                    <div class="">
                      <img class="serv-icon p-0" src="https://media.wired.com/photos/63b8d0a771c6b526845f15a6/1:1/w_1800,h_1800,c_limit/CES-2023-PEUGEOT_INCEPTION_CONCEPT_2301CN202.jpg" alt="">
                    </div>
                    <div class="vehicle-detail ms-3">
                        <p>Current subscription</p>
                        <h6 class="mb-1 fw-bold d-flex">Gold Monthly Plan - <span class="mb-0 d-flex align-items-center fw-bold ms-2"><img class="currancy me-1" src="{{ asset('') }}front_end/images/UAE_Dirham01_Symbol_450806.svg" alt=""> 75.00</span></h6>
                        <ul class="ps-4 fs-6">
                          <li>4 x Interior & Exterior wash</li>
                          <li>Pressure wash and dry</li>
                          <li>Vacuum</li>
                        </ul>
                      
                    </div>
                    </div>
                    <div class="d-flex justify-content-between">
                        <a href="#"  data-bs-toggle="modal" data-bs-target="#subscriptionDetailsModal" class="mx-2 themeht-btn secondary-btn w-100  round-shape text-center">
                            <span>View more</span>
                        </a>
                    </div>
                  </div>
                </div>

                <div class="service-detals-wrap mb-4">

                  <h6 class="fw-bold">Other Subscriptions</h6>

                  <div class="item-box mb-3">
                    <div class=" d-flex justify-content-between align-items-center mb-4 position-relative">
                    <div class="">
                      <img class="serv-icon p-0" src="https://media.wired.com/photos/63b8d0a771c6b526845f15a6/1:1/w_1800,h_1800,c_limit/CES-2023-PEUGEOT_INCEPTION_CONCEPT_2301CN202.jpg" alt="">
                    </div>
                    <div class="vehicle-detail ms-3">
                        <h6 class="mb-1 fw-bold d-flex">Gold Monthly Plan - <span class="mb-0 d-flex align-items-center fw-bold ms-2"><img class="currancy me-1" src="{{ asset('') }}front_end/images/UAE_Dirham01_Symbol_450806.svg" alt=""> 75.00</span></h6>
                        <ul class="ps-4 fs-6">
                          <li>4 x Interior & Exterior wash</li>
                          <li>Pressure wash and dry</li>
                          <li>Vacuum</li>
                        </ul>
                      
                    </div>
                    </div>
                    <div class="d-flex justify-content-between">
                        <a href="#" data-bs-toggle="modal" data-bs-target="#subscriptionDetailsModal" class="mx-2 themeht-btn secondary-btn w-100  round-shape text-center">
                            <span>View more</span>
                        </a>
                        <a href="#" data-bs-toggle="modal" data-bs-target="#subscriptionBuyModal" class="mx-2 themeht-btn primary-btn w-100  round-shape text-center">
                            <span>Buy </span>
                        </a>
                    </div>
                  </div>

                  <div class="item-box mb-3">
                    <div class=" d-flex justify-content-between align-items-center mb-4 position-relative">
                    <div class="">
                      <img class="serv-icon p-0" src="https://media.wired.com/photos/63b8d0a771c6b526845f15a6/1:1/w_1800,h_1800,c_limit/CES-2023-PEUGEOT_INCEPTION_CONCEPT_2301CN202.jpg" alt="">
                    </div>
                    <div class="vehicle-detail ms-3">
                        <h6 class="mb-1 fw-bold d-flex">Gold Monthly Plan - <span class="mb-0 d-flex align-items-center fw-bold ms-2"><img class="currancy me-1" src="{{ asset('') }}front_end/images/UAE_Dirham01_Symbol_450806.svg" alt=""> 75.00</span></h6>
                        <ul class="ps-4 fs-6">
                          <li>4 x Interior & Exterior wash</li>
                          <li>Pressure wash and dry</li>
                          <li>Vacuum</li>
                        </ul>
                      
                    </div>
                    </div>
                    <div class="d-flex justify-content-between">
                        <a href="#" data-bs-toggle="modal" data-bs-target="#subscriptionDetailsModal" class="mx-2 themeht-btn secondary-btn w-100  round-shape text-center">
                            <span>View more</span>
                        </a>
                        <a href="#" data-bs-toggle="modal" data-bs-target="#subscriptionBuyModal" class="mx-2 themeht-btn primary-btn w-100  round-shape text-center">
                            <span>Buy </span>
                        </a>
                    </div>
                  </div>
                  <div class="item-box mb-3">
                    <div class=" d-flex justify-content-between align-items-center mb-4 position-relative">
                    <div class="">
                      <img class="serv-icon p-0" src="https://media.wired.com/photos/63b8d0a771c6b526845f15a6/1:1/w_1800,h_1800,c_limit/CES-2023-PEUGEOT_INCEPTION_CONCEPT_2301CN202.jpg" alt="">
                    </div>
                    <div class="vehicle-detail ms-3">
                        <h6 class="mb-1 fw-bold d-flex">Gold Monthly Plan - <span class="mb-0 d-flex align-items-center fw-bold ms-2"><img class="currancy me-1" src="{{ asset('') }}front_end/images/UAE_Dirham01_Symbol_450806.svg" alt=""> 75.00</span></h6>
                        <ul class="ps-4 fs-6">
                          <li>4 x Interior & Exterior wash</li>
                          <li>Pressure wash and dry</li>
                          <li>Vacuum</li>
                        </ul>
                      
                    </div>
                    </div>
                    <div class="d-flex justify-content-between">
                        <a href="#" data-bs-toggle="modal" data-bs-target="#subscriptionDetailsModal" class="mx-2 themeht-btn secondary-btn w-100  round-shape text-center">
                            <span>View more</span>
                        </a>
                        <a href="#" data-bs-toggle="modal" data-bs-target="#subscriptionBuyModal" class="mx-2 themeht-btn primary-btn w-100  round-shape text-center">
                            <span>Buy </span>
                        </a>
                    </div>
                  </div>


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
              <li class="active">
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

<!--body content end--> 


@stop

@section('script')
@stop