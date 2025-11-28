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
                  <div class="item-box mb-4">
                    <iframe src="https://www.google.com/maps/embed?pb=!1m17!1m12!1m3!1d1805.0304202426146!2d55.27870654402985!3d25.201170664603243!2m3!1f0!2f0!3f0!3m2!1i1024!2i768!4f13.1!3m2!1m1!2zMjXCsDEyJzA0LjIiTiA1NcKwMTYnNDYuNSJF!5e0!3m2!1sen!2sth!4v1761650960515!5m2!1sen!2sth" width="100%" height="160" style="border:0;" allowfullscreen="" loading="lazy" referrerpolicy="no-referrer-when-downgrade"></iframe>
                    <div class="d-flex justify-content-between align-items-center ">
                      <div class="vehicle-detail ms-3">
                        <h6 class="mb-1 fw-bold prime-color">Other</h6>
                        <p class="mb-0">Sector, Al Mustaqbal Steet, Dubai, United Arab Emirates</p>
                      </div>
                      <div class="action-wrap">
                          <a class="link-icon ms-2" href="#"><img class="sevicn" src="{{ asset('') }}front_end/images/trash-535047.svg" alt=""></a>
                          <a class="link-icon ms-2" href="#"><img class="sevicn" src="{{ asset('') }}front_end/images/edit-535047.svg" alt=""></a>
                        </div>  
                    </div>
                  </div>

                  <div class="item-box mb-4">
                    <div class="d-flex justify-content-between align-items-center ">
                      <div class="vehicle-detail ms-3">
                        <h6 class="mb-1 fw-bold prime-color">Other</h6>
                        <p class="mb-0">Sector, Al Mustaqbal Steet, Dubai, United Arab Emirates</p>
                      </div>
                      <div class="d-flex flex-column align-items-end">
                        <a href="#" class="link-makedefault prime-color">Make default</a>
                      <div class="action-wrap">
                          <a class="link-icon ms-2" href="#"><img class="sevicn" src="{{ asset('') }}front_end/images/trash-535047.svg" alt=""></a>
                          <a class="link-icon ms-2" href="#"><img class="sevicn" src="{{ asset('') }}front_end/images/edit-535047.svg" alt=""></a>
                        </div>  
                      </div>
                    </div>
                  </div>

                  <div class="item-box mb-4">
                    <div class="d-flex justify-content-between align-items-center ">
                      <div class="vehicle-detail ms-3">
                        <h6 class="mb-1 fw-bold prime-color">Other</h6>
                        <p class="mb-0">Sector, Al Mustaqbal Steet, Dubai, United Arab Emirates</p>
                      </div>
                      <div class="d-flex flex-column align-items-end">
                        <a href="#" class="link-makedefault prime-color">Make default</a>
                      <div class="action-wrap">
                          <a class="link-icon ms-2" href="#"><img class="sevicn" src="{{ asset('') }}front_end/images/trash-535047.svg" alt=""></a>
                          <a class="link-icon ms-2" href="#"><img class="sevicn" src="{{ asset('') }}front_end/images/edit-535047.svg" alt=""></a>
                        </div>  
                      </div>
                    </div>
                  </div>

                  <div class="item-box mb-4">
                    <div class="d-flex justify-content-between align-items-center ">
                      <div class="vehicle-detail ms-3">
                        <h6 class="mb-1 fw-bold prime-color">Other</h6>
                        <p class="mb-0">Sector, Al Mustaqbal Steet, Dubai, United Arab Emirates</p>
                      </div>
                      <div class="d-flex flex-column align-items-end">
                        <a href="#" class="link-makedefault prime-color">Make default</a>
                      <div class="action-wrap">
                          <a class="link-icon ms-2" href="#"><img class="sevicn" src="{{ asset('') }}front_end/images/trash-535047.svg" alt=""></a>
                          <a class="link-icon ms-2" href="#"><img class="sevicn" src="{{ asset('') }}front_end/images/edit-535047.svg" alt=""></a>
                        </div>  
                      </div>
                    </div>
                  </div>


                      <div class="row justify-content-center">
                        <div class="col-lg-4 col-md-6">
                              <a href="#" data-bs-toggle="modal" data-bs-target="#changeLocationModal" class="themeht-btn primary-btn w-100  round-shape text-center">
                                <span>Add New Address</span>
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
              <li class="active">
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

<!--body content end--> 


@stop

@section('script')
@stop