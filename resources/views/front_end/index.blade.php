@extends('front_end.template.layout')
@section('header')
   
@stop

@section('content')

<!--hero section start-->

<div class="banner-5" id="home">
  <div class="container">
    <div class="row align-items-center">
      <div class="col-lg-6 col-md-12 order-lg-1">
        <div class="banner-img animate__animated animate__fadeInRight animate__slow">
          <img class="img-fluid" src="{{ asset('') }}front_end/images/banner/120154405208705908317.png" alt="">
        </div>
      </div>
      <div class="col-lg-6 col-md-12 pe-lg-5">
        <h1 class="mb-4 animate__animated animate__shakeX animate__slow">Skip the Line, Shine Online – Book a Car Wash in Seconds!</h1>
        <div class="mb-5 animate__animated animate__zoomIn animate__slow">
          <p>Tired of long lines at the car wash or forgetting to clean your car? With AutoSplash, getting a spotless, showroom-ready shine has never been easier!</p>
        </div>
        <div class="animate__animated animate__fadeInUp animate__slow hero-btn-wrapper">
          <a class="themeht-btn dark-btn scan-qr-btn only-desktop" href="#">
            <span>Scan to Download</span>
            <img src="{{ asset('') }}front_end/images/qr-code.png" alt="">
            <!-- <i class="bi bi-arrow-right"></i> -->
          </a>
          <a class="themeht-btn primary-btn ms-3" href="{{route('book-carwash')}}">
            <span>Book Car Wash</span>
            <i class="bi bi-arrow-right"></i>
          </a>
          
                      <div class="btns-wrp only-mobile">
                        <a target="_blank"  href="https://apps.apple.com/in/app/autosplash/id6747923124" class="btn">
                          <img src="{{ asset('') }}front_end/images/5a902db97f96951c82922874.png" alt="">
                        </a>
                        <a target="_blank"  href="https://play.google.com/store/apps/details?id=com.app.autosplashuser" class="btn">
                          <img src="{{ asset('') }}front_end/images/5a902dbf7f96951c82922875.png" alt="">
                        </a>
                      </div>
        </div>
      </div>
    </div>
  </div>
  <!-- <svg class="wave-animation" xmlns="http://www.w3.org/2000/svg" xmlns:xlink="http://www.w3.org/1999/xlink" viewBox="0 24 150 28" preserveAspectRatio="none">
    <defs>
      <path id="gentle-wave" d="M-160 44c30 0 
    58-18 88-18s
    58 18 88 18 
    58-18 88-18 
    58 18 88 18
    v44h-352z"></path>
    </defs>
    <g class="wave-bg">
      <use xlink:href="#gentle-wave" x="50" y="0" fill="rgba(237,251,233,0.2)"></use>
      <use xlink:href="#gentle-wave" x="50" y="3" fill="rgba(255,204,112,0.2)"></use>
      <use xlink:href="#gentle-wave" x="50" y="6" fill="#ffffff"></use>
    </g>
  </svg> -->
</div>

<!--hero section end-->


<!--body content start-->

<!-- <div class="page-content"> -->


<!--blog start-->

<section class="service-list-section" id="feature">
  <div class="container">
    <!-- <div class="row align-items-end mb-8">
      <div class="col-lg-6 col-md-12">
        <div class="theme-title mb-0">
          <h6>Recent News</h6>
          <h2>Read articles</h2>
        </div>
      </div>
      <div class="col-lg-6 col-md-12 text-end">
        <a class="themeht-btn primary-btn" href="#">
          <span>See All Blogs</span>
          <i class="bi bi-arrow-right"></i>
        </a>
      </div>
    </div> -->
     <div class="swiper portfolio-swiper">
          <div class="swiper-wrapper">

            <div class="swiper-slide">
              <div class="post-card">
                <div class="post-image mt-0 mb-0">
                  <img class="img-fluid w-100" src="{{ asset('') }}front_end/images/5045045054870.jpg" alt="">
                  <!-- <a class="post-btn" href="#">
                    <i class="bi bi-arrow-down-right"></i>
                  </a> -->
                </div>
                <div class="post-desc">
                  <div class="post-title  mt-0">
                    <h4>Basic Carwash</h4>
                    <!--<h3 class="price">AED 55</h3>-->
                    <h3 class="price d-flex align-items-center" >
                        <svg version="1.2" xmlns="http://www.w3.org/2000/svg" style="height: 26px; margin-right: 3px;" viewBox="0 0 1000 870" class="img-fluid">
                        	<title>Layer copy</title>
                        	<style>
                        		.s0 { fill: #182A7A } 
                        	</style>
                        	<path id="Layer copy" class="s0" d="m88.3 1c0.4 0.6 2.6 3.3 4.7 5.9 15.3 18.2 26.8 47.8 33 85.1 4.1 24.5 4.3 32.2 4.3 125.6v87h-41.8c-38.2 0-42.6-0.2-50.1-1.7-11.8-2.5-24-9.2-32.2-17.8-6.5-6.9-6.3-7.3-5.9 13.6 0.5 17.3 0.7 19.2 3.2 28.6 4 14.9 9.5 26 17.8 35.9 11.3 13.6 22.8 21.2 39.2 26.3 3.5 1 10.9 1.4 37.1 1.6l32.7 0.5v43.3 43.4l-46.1-0.3-46.3-0.3-8-3.2c-9.5-3.8-13.8-6.6-23.1-14.9l-6.8-6.1 0.4 19.1c0.5 17.7 0.6 19.7 3.1 28.7 8.7 31.8 29.7 54.5 57.4 61.9 6.9 1.9 9.6 2 38.5 2.4l30.9 0.4v89.6c0 54.1-0.3 94-0.8 100.8-0.5 6.2-2.1 17.8-3.5 25.9-6.5 37.3-18.2 65.4-35 83.6l-3.4 3.7h169.1c101.1 0 176.7-0.4 187.8-0.9 19.5-1 63-5.3 72.8-7.4 3.1-0.6 8.9-1.5 12.7-2.1 8.1-1.2 21.5-4 40.8-8.9 27.2-6.8 52-15.3 76.3-26.1 7.6-3.4 29.4-14.5 35.2-18 3.1-1.8 6.8-4 8.2-4.7 3.9-2.1 10.4-6.3 19.9-13.1 4.7-3.4 9.4-6.7 10.4-7.4 4.2-2.8 18.7-14.9 25.3-21 25.1-23.1 46.1-48.8 62.4-76.3 2.3-4 5.3-9 6.6-11.1 3.3-5.6 16.9-33.6 18.2-37.8 0.6-1.9 1.4-3.9 1.8-4.3 2.6-3.4 17.6-50.6 19.4-60.9 0.6-3.3 0.9-3.8 3.4-4.3 1.6-0.3 24.9-0.3 51.8-0.1 53.8 0.4 53.8 0.4 65.7 5.9 6.7 3.1 8.7 4.5 16.1 11.2 9.7 8.7 8.8 10.1 8.2-11.7-0.4-12.8-0.9-20.7-1.8-23.9-3.4-12.3-4.2-14.9-7.2-21.1-9.8-21.4-26.2-36.7-47.2-44l-8.2-3-33.4-0.4-33.3-0.5 0.4-11.7c0.4-15.4 0.4-45.9-0.1-61.6l-0.4-12.6 44.6-0.2c38.2-0.2 45.3 0 49.5 1.1 12.6 3.5 21.1 8.3 31.5 17.8l5.8 5.4v-14.8c0-17.6-0.9-25.4-4.5-37-7.1-23.5-21.1-41-41.1-51.8-13-7-13.8-7.2-58.5-7.5-26.2-0.2-39.9-0.6-40.6-1.2-0.6-0.6-1.1-1.6-1.1-2.4 0-0.8-1.5-7.1-3.5-13.9-23.4-82.7-67.1-148.4-131-197.1-8.7-6.7-30-20.8-38.6-25.6-3.3-1.9-6.9-3.9-7.8-4.5-4.2-2.3-28.3-14.1-34.3-16.6-3.6-1.6-8.3-3.6-10.4-4.4-35.3-15.3-94.5-29.8-139.7-34.3-7.4-0.7-17.2-1.8-21.7-2.2-20.4-2.3-48.7-2.6-209.4-2.6-135.8 0-169.9 0.3-169.4 1zm330.7 43.3c33.8 2 54.6 4.6 78.9 10.5 74.2 17.6 126.4 54.8 164.3 117 3.5 5.8 18.3 36 20.5 42.1 10.5 28.3 15.6 45.1 20.1 67.3 1.1 5.4 2.6 12.6 3.3 16 0.7 3.3 1 6.4 0.7 6.7-0.5 0.4-100.9 0.6-223.3 0.5l-222.5-0.2-0.3-128.5c-0.1-70.6 0-129.3 0.3-130.4l0.4-1.9h71.1c39 0 78 0.4 86.5 0.9zm297.5 350.3c0.7 4.3 0.7 77.3 0 80.9l-0.6 2.7-227.5-0.2-227.4-0.3-0.2-42.4c-0.2-23.3 0-42.7 0.2-43.1 0.3-0.5 97.2-0.8 227.7-0.8h227.2zm-10.2 171.7c0.5 1.5-1.9 13.8-6.8 33.8-5.6 22.5-13.2 45.2-20.9 62-3.8 8.6-13.3 27.2-15.6 30.7-1.1 1.6-4.3 6.7-7.1 11.2-18 28.2-43.7 53.9-73 72.9-10.7 6.8-32.7 18.4-38.6 20.2-1.2 0.3-2.5 0.9-3 1.3-0.7 0.6-9.8 4-20.4 7.8-19.5 6.9-56.6 14.4-86.4 17.5-19.3 1.9-22.4 2-96.7 2h-76.9v-129.7-129.8l220.9-0.4c121.5-0.2 221.6-0.5 222.4-0.7 0.9-0.1 1.8 0.5 2.1 1.2z"/>
                        </svg> 55</h3>
                  </div>
                  <!-- <p class="txt">When picking a website theme suited for legal work</p> -->
                   <div class="price-list">
                  <ul class="features-list list-unstyled">
                    <li><i class="flaticon flaticon-check"></i>Exterior wash and dry</li>
                  </ul>
                  
                  <a class="themeht-btn primary-btn mt-3" href="book-wash.html">
                    <span>Book Car Wash</span>
                    <i class="bi bi-arrow-right"></i>
                  </a>

                </div>
                </div>
              </div>
            </div>

            <div class="swiper-slide">
              <div class="post-card">
                <div class="post-image mt-0 mb-0">
                  <img class="img-fluid w-100" src="{{ asset('') }}front_end/images/50454050870238.jpg" alt="">
                  <!-- <a class="post-btn" href="#">
                    <i class="bi bi-arrow-down-right"></i>
                  </a> -->
                </div>
                <div class="post-desc">
                  <div class="post-title  mt-0">
                    <h4>Blue Carwash</h4>
                    <!--<h3 class="price">AED 65</h3>-->
                    <h3 class="price d-flex align-items-center" >
                        <svg version="1.2" xmlns="http://www.w3.org/2000/svg" style="height: 26px; margin-right: 3px;" viewBox="0 0 1000 870" class="img-fluid">
                        	<title>Layer copy</title>
                        	<style>
                        		.s0 { fill: #182A7A } 
                        	</style>
                        	<path id="Layer copy" class="s0" d="m88.3 1c0.4 0.6 2.6 3.3 4.7 5.9 15.3 18.2 26.8 47.8 33 85.1 4.1 24.5 4.3 32.2 4.3 125.6v87h-41.8c-38.2 0-42.6-0.2-50.1-1.7-11.8-2.5-24-9.2-32.2-17.8-6.5-6.9-6.3-7.3-5.9 13.6 0.5 17.3 0.7 19.2 3.2 28.6 4 14.9 9.5 26 17.8 35.9 11.3 13.6 22.8 21.2 39.2 26.3 3.5 1 10.9 1.4 37.1 1.6l32.7 0.5v43.3 43.4l-46.1-0.3-46.3-0.3-8-3.2c-9.5-3.8-13.8-6.6-23.1-14.9l-6.8-6.1 0.4 19.1c0.5 17.7 0.6 19.7 3.1 28.7 8.7 31.8 29.7 54.5 57.4 61.9 6.9 1.9 9.6 2 38.5 2.4l30.9 0.4v89.6c0 54.1-0.3 94-0.8 100.8-0.5 6.2-2.1 17.8-3.5 25.9-6.5 37.3-18.2 65.4-35 83.6l-3.4 3.7h169.1c101.1 0 176.7-0.4 187.8-0.9 19.5-1 63-5.3 72.8-7.4 3.1-0.6 8.9-1.5 12.7-2.1 8.1-1.2 21.5-4 40.8-8.9 27.2-6.8 52-15.3 76.3-26.1 7.6-3.4 29.4-14.5 35.2-18 3.1-1.8 6.8-4 8.2-4.7 3.9-2.1 10.4-6.3 19.9-13.1 4.7-3.4 9.4-6.7 10.4-7.4 4.2-2.8 18.7-14.9 25.3-21 25.1-23.1 46.1-48.8 62.4-76.3 2.3-4 5.3-9 6.6-11.1 3.3-5.6 16.9-33.6 18.2-37.8 0.6-1.9 1.4-3.9 1.8-4.3 2.6-3.4 17.6-50.6 19.4-60.9 0.6-3.3 0.9-3.8 3.4-4.3 1.6-0.3 24.9-0.3 51.8-0.1 53.8 0.4 53.8 0.4 65.7 5.9 6.7 3.1 8.7 4.5 16.1 11.2 9.7 8.7 8.8 10.1 8.2-11.7-0.4-12.8-0.9-20.7-1.8-23.9-3.4-12.3-4.2-14.9-7.2-21.1-9.8-21.4-26.2-36.7-47.2-44l-8.2-3-33.4-0.4-33.3-0.5 0.4-11.7c0.4-15.4 0.4-45.9-0.1-61.6l-0.4-12.6 44.6-0.2c38.2-0.2 45.3 0 49.5 1.1 12.6 3.5 21.1 8.3 31.5 17.8l5.8 5.4v-14.8c0-17.6-0.9-25.4-4.5-37-7.1-23.5-21.1-41-41.1-51.8-13-7-13.8-7.2-58.5-7.5-26.2-0.2-39.9-0.6-40.6-1.2-0.6-0.6-1.1-1.6-1.1-2.4 0-0.8-1.5-7.1-3.5-13.9-23.4-82.7-67.1-148.4-131-197.1-8.7-6.7-30-20.8-38.6-25.6-3.3-1.9-6.9-3.9-7.8-4.5-4.2-2.3-28.3-14.1-34.3-16.6-3.6-1.6-8.3-3.6-10.4-4.4-35.3-15.3-94.5-29.8-139.7-34.3-7.4-0.7-17.2-1.8-21.7-2.2-20.4-2.3-48.7-2.6-209.4-2.6-135.8 0-169.9 0.3-169.4 1zm330.7 43.3c33.8 2 54.6 4.6 78.9 10.5 74.2 17.6 126.4 54.8 164.3 117 3.5 5.8 18.3 36 20.5 42.1 10.5 28.3 15.6 45.1 20.1 67.3 1.1 5.4 2.6 12.6 3.3 16 0.7 3.3 1 6.4 0.7 6.7-0.5 0.4-100.9 0.6-223.3 0.5l-222.5-0.2-0.3-128.5c-0.1-70.6 0-129.3 0.3-130.4l0.4-1.9h71.1c39 0 78 0.4 86.5 0.9zm297.5 350.3c0.7 4.3 0.7 77.3 0 80.9l-0.6 2.7-227.5-0.2-227.4-0.3-0.2-42.4c-0.2-23.3 0-42.7 0.2-43.1 0.3-0.5 97.2-0.8 227.7-0.8h227.2zm-10.2 171.7c0.5 1.5-1.9 13.8-6.8 33.8-5.6 22.5-13.2 45.2-20.9 62-3.8 8.6-13.3 27.2-15.6 30.7-1.1 1.6-4.3 6.7-7.1 11.2-18 28.2-43.7 53.9-73 72.9-10.7 6.8-32.7 18.4-38.6 20.2-1.2 0.3-2.5 0.9-3 1.3-0.7 0.6-9.8 4-20.4 7.8-19.5 6.9-56.6 14.4-86.4 17.5-19.3 1.9-22.4 2-96.7 2h-76.9v-129.7-129.8l220.9-0.4c121.5-0.2 221.6-0.5 222.4-0.7 0.9-0.1 1.8 0.5 2.1 1.2z"/>
                        </svg> 65</h3>
                  </div>
                  <!-- <p class="txt">When picking a website theme suited for legal work</p> -->
                   <div class="price-list">
                  <ul class="features-list list-unstyled">
                    <li><i class="flaticon flaticon-check"></i>Exterior wash and dry</li>
                    <li><i class="flaticon flaticon-check"></i>Interior wash and vacuuming</li>
                  </ul>
                  
                  <a class="themeht-btn primary-btn mt-3" href="book-wash.html">
                    <span>Book Car Wash</span>
                    <i class="bi bi-arrow-right"></i>
                  </a>
                </div>
                </div>
              </div>
            </div>

            <div class="swiper-slide">
              <div class="post-card">
                <div class="post-image mt-0 mb-0">
                  <img class="img-fluid w-100" src="{{ asset('') }}front_end/images/45450887702321.jpg" alt="">
                  <!-- <a class="post-btn" href="#">
                    <i class="bi bi-arrow-down-right"></i>
                  </a> -->
                </div>
                <div class="post-desc">
                  <div class="post-title mt-0">
                    <h4>Gold Carwash</h4>
                    <!--<h3 class="price">AED 75</h3>-->
                    <h3 class="price d-flex align-items-center" >
                        <svg version="1.2" xmlns="http://www.w3.org/2000/svg" style="height: 26px; margin-right: 3px;" viewBox="0 0 1000 870" class="img-fluid">
                        	<title>Layer copy</title>
                        	<style>
                        		.s0 { fill: #182A7A } 
                        	</style>
                        	<path id="Layer copy" class="s0" d="m88.3 1c0.4 0.6 2.6 3.3 4.7 5.9 15.3 18.2 26.8 47.8 33 85.1 4.1 24.5 4.3 32.2 4.3 125.6v87h-41.8c-38.2 0-42.6-0.2-50.1-1.7-11.8-2.5-24-9.2-32.2-17.8-6.5-6.9-6.3-7.3-5.9 13.6 0.5 17.3 0.7 19.2 3.2 28.6 4 14.9 9.5 26 17.8 35.9 11.3 13.6 22.8 21.2 39.2 26.3 3.5 1 10.9 1.4 37.1 1.6l32.7 0.5v43.3 43.4l-46.1-0.3-46.3-0.3-8-3.2c-9.5-3.8-13.8-6.6-23.1-14.9l-6.8-6.1 0.4 19.1c0.5 17.7 0.6 19.7 3.1 28.7 8.7 31.8 29.7 54.5 57.4 61.9 6.9 1.9 9.6 2 38.5 2.4l30.9 0.4v89.6c0 54.1-0.3 94-0.8 100.8-0.5 6.2-2.1 17.8-3.5 25.9-6.5 37.3-18.2 65.4-35 83.6l-3.4 3.7h169.1c101.1 0 176.7-0.4 187.8-0.9 19.5-1 63-5.3 72.8-7.4 3.1-0.6 8.9-1.5 12.7-2.1 8.1-1.2 21.5-4 40.8-8.9 27.2-6.8 52-15.3 76.3-26.1 7.6-3.4 29.4-14.5 35.2-18 3.1-1.8 6.8-4 8.2-4.7 3.9-2.1 10.4-6.3 19.9-13.1 4.7-3.4 9.4-6.7 10.4-7.4 4.2-2.8 18.7-14.9 25.3-21 25.1-23.1 46.1-48.8 62.4-76.3 2.3-4 5.3-9 6.6-11.1 3.3-5.6 16.9-33.6 18.2-37.8 0.6-1.9 1.4-3.9 1.8-4.3 2.6-3.4 17.6-50.6 19.4-60.9 0.6-3.3 0.9-3.8 3.4-4.3 1.6-0.3 24.9-0.3 51.8-0.1 53.8 0.4 53.8 0.4 65.7 5.9 6.7 3.1 8.7 4.5 16.1 11.2 9.7 8.7 8.8 10.1 8.2-11.7-0.4-12.8-0.9-20.7-1.8-23.9-3.4-12.3-4.2-14.9-7.2-21.1-9.8-21.4-26.2-36.7-47.2-44l-8.2-3-33.4-0.4-33.3-0.5 0.4-11.7c0.4-15.4 0.4-45.9-0.1-61.6l-0.4-12.6 44.6-0.2c38.2-0.2 45.3 0 49.5 1.1 12.6 3.5 21.1 8.3 31.5 17.8l5.8 5.4v-14.8c0-17.6-0.9-25.4-4.5-37-7.1-23.5-21.1-41-41.1-51.8-13-7-13.8-7.2-58.5-7.5-26.2-0.2-39.9-0.6-40.6-1.2-0.6-0.6-1.1-1.6-1.1-2.4 0-0.8-1.5-7.1-3.5-13.9-23.4-82.7-67.1-148.4-131-197.1-8.7-6.7-30-20.8-38.6-25.6-3.3-1.9-6.9-3.9-7.8-4.5-4.2-2.3-28.3-14.1-34.3-16.6-3.6-1.6-8.3-3.6-10.4-4.4-35.3-15.3-94.5-29.8-139.7-34.3-7.4-0.7-17.2-1.8-21.7-2.2-20.4-2.3-48.7-2.6-209.4-2.6-135.8 0-169.9 0.3-169.4 1zm330.7 43.3c33.8 2 54.6 4.6 78.9 10.5 74.2 17.6 126.4 54.8 164.3 117 3.5 5.8 18.3 36 20.5 42.1 10.5 28.3 15.6 45.1 20.1 67.3 1.1 5.4 2.6 12.6 3.3 16 0.7 3.3 1 6.4 0.7 6.7-0.5 0.4-100.9 0.6-223.3 0.5l-222.5-0.2-0.3-128.5c-0.1-70.6 0-129.3 0.3-130.4l0.4-1.9h71.1c39 0 78 0.4 86.5 0.9zm297.5 350.3c0.7 4.3 0.7 77.3 0 80.9l-0.6 2.7-227.5-0.2-227.4-0.3-0.2-42.4c-0.2-23.3 0-42.7 0.2-43.1 0.3-0.5 97.2-0.8 227.7-0.8h227.2zm-10.2 171.7c0.5 1.5-1.9 13.8-6.8 33.8-5.6 22.5-13.2 45.2-20.9 62-3.8 8.6-13.3 27.2-15.6 30.7-1.1 1.6-4.3 6.7-7.1 11.2-18 28.2-43.7 53.9-73 72.9-10.7 6.8-32.7 18.4-38.6 20.2-1.2 0.3-2.5 0.9-3 1.3-0.7 0.6-9.8 4-20.4 7.8-19.5 6.9-56.6 14.4-86.4 17.5-19.3 1.9-22.4 2-96.7 2h-76.9v-129.7-129.8l220.9-0.4c121.5-0.2 221.6-0.5 222.4-0.7 0.9-0.1 1.8 0.5 2.1 1.2z"/>
                        </svg> 75</h3>
                  </div>
                  <!-- <p class="txt">When picking a website theme suited for legal work</p> -->
                   <div class="price-list">
                  <ul class="features-list list-unstyled">
                    <li><i class="flaticon flaticon-check"></i>Exterior wash and dry</li>
                    <li><i class="flaticon flaticon-check"></i>Interior wash and vacuuming</li>
                    <li><i class="flaticon flaticon-check"></i>Pressure wash</li>
                    <li><i class="flaticon flaticon-check"></i>Waxing the tires</li>
                  </ul>
                  
                  <a class="themeht-btn primary-btn mt-3" href="book-wash.html">
                    <span>Book Car Wash</span>
                    <i class="bi bi-arrow-right"></i>
                  </a>
                </div>
                </div>
              </div>
            </div>

            <div class="swiper-slide">
              <div class="post-card">
                <div class="post-image mt-0 mb-0">
                  <img class="img-fluid w-100" src="{{ asset('') }}front_end/images/045045427033225726.jpg" alt="">
                  <!-- <a class="post-btn" href="#">
                    <i class="bi bi-arrow-down-right"></i>
                  </a> -->
                </div>
                <div class="post-desc">
                  <div class="post-title mt-0">
                    <h4>Diamond Package (Limited-Time Intro Offer🎁)</h4>
                    <!--<h3 class="price">AED 150</h3>-->
                    <h3 class="price d-flex align-items-center" >
                        <svg version="1.2" xmlns="http://www.w3.org/2000/svg" style="height: 26px; margin-right: 3px;" viewBox="0 0 1000 870" class="img-fluid">
                        	<title>Layer copy</title>
                        	<style>
                        		.s0 { fill: #182A7A } 
                        	</style>
                        	<path id="Layer copy" class="s0" d="m88.3 1c0.4 0.6 2.6 3.3 4.7 5.9 15.3 18.2 26.8 47.8 33 85.1 4.1 24.5 4.3 32.2 4.3 125.6v87h-41.8c-38.2 0-42.6-0.2-50.1-1.7-11.8-2.5-24-9.2-32.2-17.8-6.5-6.9-6.3-7.3-5.9 13.6 0.5 17.3 0.7 19.2 3.2 28.6 4 14.9 9.5 26 17.8 35.9 11.3 13.6 22.8 21.2 39.2 26.3 3.5 1 10.9 1.4 37.1 1.6l32.7 0.5v43.3 43.4l-46.1-0.3-46.3-0.3-8-3.2c-9.5-3.8-13.8-6.6-23.1-14.9l-6.8-6.1 0.4 19.1c0.5 17.7 0.6 19.7 3.1 28.7 8.7 31.8 29.7 54.5 57.4 61.9 6.9 1.9 9.6 2 38.5 2.4l30.9 0.4v89.6c0 54.1-0.3 94-0.8 100.8-0.5 6.2-2.1 17.8-3.5 25.9-6.5 37.3-18.2 65.4-35 83.6l-3.4 3.7h169.1c101.1 0 176.7-0.4 187.8-0.9 19.5-1 63-5.3 72.8-7.4 3.1-0.6 8.9-1.5 12.7-2.1 8.1-1.2 21.5-4 40.8-8.9 27.2-6.8 52-15.3 76.3-26.1 7.6-3.4 29.4-14.5 35.2-18 3.1-1.8 6.8-4 8.2-4.7 3.9-2.1 10.4-6.3 19.9-13.1 4.7-3.4 9.4-6.7 10.4-7.4 4.2-2.8 18.7-14.9 25.3-21 25.1-23.1 46.1-48.8 62.4-76.3 2.3-4 5.3-9 6.6-11.1 3.3-5.6 16.9-33.6 18.2-37.8 0.6-1.9 1.4-3.9 1.8-4.3 2.6-3.4 17.6-50.6 19.4-60.9 0.6-3.3 0.9-3.8 3.4-4.3 1.6-0.3 24.9-0.3 51.8-0.1 53.8 0.4 53.8 0.4 65.7 5.9 6.7 3.1 8.7 4.5 16.1 11.2 9.7 8.7 8.8 10.1 8.2-11.7-0.4-12.8-0.9-20.7-1.8-23.9-3.4-12.3-4.2-14.9-7.2-21.1-9.8-21.4-26.2-36.7-47.2-44l-8.2-3-33.4-0.4-33.3-0.5 0.4-11.7c0.4-15.4 0.4-45.9-0.1-61.6l-0.4-12.6 44.6-0.2c38.2-0.2 45.3 0 49.5 1.1 12.6 3.5 21.1 8.3 31.5 17.8l5.8 5.4v-14.8c0-17.6-0.9-25.4-4.5-37-7.1-23.5-21.1-41-41.1-51.8-13-7-13.8-7.2-58.5-7.5-26.2-0.2-39.9-0.6-40.6-1.2-0.6-0.6-1.1-1.6-1.1-2.4 0-0.8-1.5-7.1-3.5-13.9-23.4-82.7-67.1-148.4-131-197.1-8.7-6.7-30-20.8-38.6-25.6-3.3-1.9-6.9-3.9-7.8-4.5-4.2-2.3-28.3-14.1-34.3-16.6-3.6-1.6-8.3-3.6-10.4-4.4-35.3-15.3-94.5-29.8-139.7-34.3-7.4-0.7-17.2-1.8-21.7-2.2-20.4-2.3-48.7-2.6-209.4-2.6-135.8 0-169.9 0.3-169.4 1zm330.7 43.3c33.8 2 54.6 4.6 78.9 10.5 74.2 17.6 126.4 54.8 164.3 117 3.5 5.8 18.3 36 20.5 42.1 10.5 28.3 15.6 45.1 20.1 67.3 1.1 5.4 2.6 12.6 3.3 16 0.7 3.3 1 6.4 0.7 6.7-0.5 0.4-100.9 0.6-223.3 0.5l-222.5-0.2-0.3-128.5c-0.1-70.6 0-129.3 0.3-130.4l0.4-1.9h71.1c39 0 78 0.4 86.5 0.9zm297.5 350.3c0.7 4.3 0.7 77.3 0 80.9l-0.6 2.7-227.5-0.2-227.4-0.3-0.2-42.4c-0.2-23.3 0-42.7 0.2-43.1 0.3-0.5 97.2-0.8 227.7-0.8h227.2zm-10.2 171.7c0.5 1.5-1.9 13.8-6.8 33.8-5.6 22.5-13.2 45.2-20.9 62-3.8 8.6-13.3 27.2-15.6 30.7-1.1 1.6-4.3 6.7-7.1 11.2-18 28.2-43.7 53.9-73 72.9-10.7 6.8-32.7 18.4-38.6 20.2-1.2 0.3-2.5 0.9-3 1.3-0.7 0.6-9.8 4-20.4 7.8-19.5 6.9-56.6 14.4-86.4 17.5-19.3 1.9-22.4 2-96.7 2h-76.9v-129.7-129.8l220.9-0.4c121.5-0.2 221.6-0.5 222.4-0.7 0.9-0.1 1.8 0.5 2.1 1.2z"/>
                        </svg> 150</h3>
                  </div>
                  <!-- <p class="txt">When picking a website theme suited for legal work</p> -->
                   <div class="price-list">
                    <ul class="features-list list-unstyled">
                      <li><i class="flaticon flaticon-check"></i>Exterior detail wash</li>
                      <li><i class="flaticon flaticon-check"></i>Interior detail wash and vacuuming</li>
                      <li><i class="flaticon flaticon-check"></i>Dasboard cleaning</li>
                      <li><i class="flaticon flaticon-check"></i>Waxing the tires</li>
                      <li><i class="flaticon flaticon-check"></i>Wash-off for the seats</li>
                      <li><i class="flaticon flaticon-check"></i>Steam cleaning</li>
                    </ul>
                  
                  <a class="themeht-btn primary-btn mt-3" href="book-wash.html">
                    <span>Book Car Wash</span>
                    <i class="bi bi-arrow-right"></i>
                  </a>
                  </div>
                </div>
              </div>
            </div>

          </div>
        </div>
    <div class="text-center mt-3">
      <h4>We also have monthly packages:</h4>
    </div>
      
    <div class="row">
      <div class="col-lg-6 col-md-12">
            <div class="post-card">
                <div class="post-image mt-0 mb-0">
                  <img class="img-fluid w-100" src="{{ asset('') }}front_end/images/48045477660903.jpg" alt="">
                  <!-- <a class="post-btn" href="#">
                    <i class="bi bi-arrow-down-right"></i>
                  </a> -->
                </div>
                <div class="post-desc">
                  <div class="post-title mt-0">
                    <h4>Blue Monthly Plan</h4>
                    <!--<h3 class="price">AED 220.00</h3>-->
                    <h3 class="price d-flex align-items-center"><svg version="1.2" xmlns="http://www.w3.org/2000/svg" style="height: 26px; margin-right: 3px;" viewBox="0 0 1000 870" class="img-fluid">
                        	<title>Layer copy</title>
                        	<style>
                        		.s0 { fill: #182A7A } 
                        	</style>
                        	<path id="Layer copy" class="s0" d="m88.3 1c0.4 0.6 2.6 3.3 4.7 5.9 15.3 18.2 26.8 47.8 33 85.1 4.1 24.5 4.3 32.2 4.3 125.6v87h-41.8c-38.2 0-42.6-0.2-50.1-1.7-11.8-2.5-24-9.2-32.2-17.8-6.5-6.9-6.3-7.3-5.9 13.6 0.5 17.3 0.7 19.2 3.2 28.6 4 14.9 9.5 26 17.8 35.9 11.3 13.6 22.8 21.2 39.2 26.3 3.5 1 10.9 1.4 37.1 1.6l32.7 0.5v43.3 43.4l-46.1-0.3-46.3-0.3-8-3.2c-9.5-3.8-13.8-6.6-23.1-14.9l-6.8-6.1 0.4 19.1c0.5 17.7 0.6 19.7 3.1 28.7 8.7 31.8 29.7 54.5 57.4 61.9 6.9 1.9 9.6 2 38.5 2.4l30.9 0.4v89.6c0 54.1-0.3 94-0.8 100.8-0.5 6.2-2.1 17.8-3.5 25.9-6.5 37.3-18.2 65.4-35 83.6l-3.4 3.7h169.1c101.1 0 176.7-0.4 187.8-0.9 19.5-1 63-5.3 72.8-7.4 3.1-0.6 8.9-1.5 12.7-2.1 8.1-1.2 21.5-4 40.8-8.9 27.2-6.8 52-15.3 76.3-26.1 7.6-3.4 29.4-14.5 35.2-18 3.1-1.8 6.8-4 8.2-4.7 3.9-2.1 10.4-6.3 19.9-13.1 4.7-3.4 9.4-6.7 10.4-7.4 4.2-2.8 18.7-14.9 25.3-21 25.1-23.1 46.1-48.8 62.4-76.3 2.3-4 5.3-9 6.6-11.1 3.3-5.6 16.9-33.6 18.2-37.8 0.6-1.9 1.4-3.9 1.8-4.3 2.6-3.4 17.6-50.6 19.4-60.9 0.6-3.3 0.9-3.8 3.4-4.3 1.6-0.3 24.9-0.3 51.8-0.1 53.8 0.4 53.8 0.4 65.7 5.9 6.7 3.1 8.7 4.5 16.1 11.2 9.7 8.7 8.8 10.1 8.2-11.7-0.4-12.8-0.9-20.7-1.8-23.9-3.4-12.3-4.2-14.9-7.2-21.1-9.8-21.4-26.2-36.7-47.2-44l-8.2-3-33.4-0.4-33.3-0.5 0.4-11.7c0.4-15.4 0.4-45.9-0.1-61.6l-0.4-12.6 44.6-0.2c38.2-0.2 45.3 0 49.5 1.1 12.6 3.5 21.1 8.3 31.5 17.8l5.8 5.4v-14.8c0-17.6-0.9-25.4-4.5-37-7.1-23.5-21.1-41-41.1-51.8-13-7-13.8-7.2-58.5-7.5-26.2-0.2-39.9-0.6-40.6-1.2-0.6-0.6-1.1-1.6-1.1-2.4 0-0.8-1.5-7.1-3.5-13.9-23.4-82.7-67.1-148.4-131-197.1-8.7-6.7-30-20.8-38.6-25.6-3.3-1.9-6.9-3.9-7.8-4.5-4.2-2.3-28.3-14.1-34.3-16.6-3.6-1.6-8.3-3.6-10.4-4.4-35.3-15.3-94.5-29.8-139.7-34.3-7.4-0.7-17.2-1.8-21.7-2.2-20.4-2.3-48.7-2.6-209.4-2.6-135.8 0-169.9 0.3-169.4 1zm330.7 43.3c33.8 2 54.6 4.6 78.9 10.5 74.2 17.6 126.4 54.8 164.3 117 3.5 5.8 18.3 36 20.5 42.1 10.5 28.3 15.6 45.1 20.1 67.3 1.1 5.4 2.6 12.6 3.3 16 0.7 3.3 1 6.4 0.7 6.7-0.5 0.4-100.9 0.6-223.3 0.5l-222.5-0.2-0.3-128.5c-0.1-70.6 0-129.3 0.3-130.4l0.4-1.9h71.1c39 0 78 0.4 86.5 0.9zm297.5 350.3c0.7 4.3 0.7 77.3 0 80.9l-0.6 2.7-227.5-0.2-227.4-0.3-0.2-42.4c-0.2-23.3 0-42.7 0.2-43.1 0.3-0.5 97.2-0.8 227.7-0.8h227.2zm-10.2 171.7c0.5 1.5-1.9 13.8-6.8 33.8-5.6 22.5-13.2 45.2-20.9 62-3.8 8.6-13.3 27.2-15.6 30.7-1.1 1.6-4.3 6.7-7.1 11.2-18 28.2-43.7 53.9-73 72.9-10.7 6.8-32.7 18.4-38.6 20.2-1.2 0.3-2.5 0.9-3 1.3-0.7 0.6-9.8 4-20.4 7.8-19.5 6.9-56.6 14.4-86.4 17.5-19.3 1.9-22.4 2-96.7 2h-76.9v-129.7-129.8l220.9-0.4c121.5-0.2 221.6-0.5 222.4-0.7 0.9-0.1 1.8 0.5 2.1 1.2z"/>
                        </svg> 220.00</h3>
                  </div>
                  <!-- <p class="txt">When picking a website theme suited for legal work</p> -->
                   <div class="price-list">
                    <ul class="features-list list-unstyled">
                      <li><i class="flaticon flaticon-check"></i>4  Interior & Exterior wash</li>
                      <li><i class="flaticon flaticon-check"></i>Pressure wash and dry</li>
                      <li><i class="flaticon flaticon-check"></i>Vacuum</li>
                    </ul>
                  
                  <a class="themeht-btn primary-btn mt-3" href="book-wash.html">
                    <span>Book Car Wash</span>
                    <i class="bi bi-arrow-right"></i>
                  </a>
                  </div>
                </div>
              </div>
      </div>
      <div class="col-lg-6 col-md-12 mt-6 mt-lg-0">
            <div class="post-card">
                <div class="post-image mt-0 mb-0">
                  <img class="img-fluid w-100" src="{{ asset('') }}front_end/images/150150154808036.jpg" alt="">
                  <!-- <a class="post-btn" href="#">
                    <i class="bi bi-arrow-down-right"></i>
                  </a> -->
                </div>
                <div class="post-desc">
                  <div class="post-title mt-0">
                    <h4>Gold Monthly Plan</h4>
                    <!--<h3 class="price">AED 260.00</h3>-->
                    <h3 class="price d-flex align-items-center"><svg version="1.2" xmlns="http://www.w3.org/2000/svg" style="height: 26px; margin-right: 3px;" viewBox="0 0 1000 870" class="img-fluid">
                        	<title>Layer copy</title>
                        	<style>
                        		.s0 { fill: #182A7A } 
                        	</style>
                        	<path id="Layer copy" class="s0" d="m88.3 1c0.4 0.6 2.6 3.3 4.7 5.9 15.3 18.2 26.8 47.8 33 85.1 4.1 24.5 4.3 32.2 4.3 125.6v87h-41.8c-38.2 0-42.6-0.2-50.1-1.7-11.8-2.5-24-9.2-32.2-17.8-6.5-6.9-6.3-7.3-5.9 13.6 0.5 17.3 0.7 19.2 3.2 28.6 4 14.9 9.5 26 17.8 35.9 11.3 13.6 22.8 21.2 39.2 26.3 3.5 1 10.9 1.4 37.1 1.6l32.7 0.5v43.3 43.4l-46.1-0.3-46.3-0.3-8-3.2c-9.5-3.8-13.8-6.6-23.1-14.9l-6.8-6.1 0.4 19.1c0.5 17.7 0.6 19.7 3.1 28.7 8.7 31.8 29.7 54.5 57.4 61.9 6.9 1.9 9.6 2 38.5 2.4l30.9 0.4v89.6c0 54.1-0.3 94-0.8 100.8-0.5 6.2-2.1 17.8-3.5 25.9-6.5 37.3-18.2 65.4-35 83.6l-3.4 3.7h169.1c101.1 0 176.7-0.4 187.8-0.9 19.5-1 63-5.3 72.8-7.4 3.1-0.6 8.9-1.5 12.7-2.1 8.1-1.2 21.5-4 40.8-8.9 27.2-6.8 52-15.3 76.3-26.1 7.6-3.4 29.4-14.5 35.2-18 3.1-1.8 6.8-4 8.2-4.7 3.9-2.1 10.4-6.3 19.9-13.1 4.7-3.4 9.4-6.7 10.4-7.4 4.2-2.8 18.7-14.9 25.3-21 25.1-23.1 46.1-48.8 62.4-76.3 2.3-4 5.3-9 6.6-11.1 3.3-5.6 16.9-33.6 18.2-37.8 0.6-1.9 1.4-3.9 1.8-4.3 2.6-3.4 17.6-50.6 19.4-60.9 0.6-3.3 0.9-3.8 3.4-4.3 1.6-0.3 24.9-0.3 51.8-0.1 53.8 0.4 53.8 0.4 65.7 5.9 6.7 3.1 8.7 4.5 16.1 11.2 9.7 8.7 8.8 10.1 8.2-11.7-0.4-12.8-0.9-20.7-1.8-23.9-3.4-12.3-4.2-14.9-7.2-21.1-9.8-21.4-26.2-36.7-47.2-44l-8.2-3-33.4-0.4-33.3-0.5 0.4-11.7c0.4-15.4 0.4-45.9-0.1-61.6l-0.4-12.6 44.6-0.2c38.2-0.2 45.3 0 49.5 1.1 12.6 3.5 21.1 8.3 31.5 17.8l5.8 5.4v-14.8c0-17.6-0.9-25.4-4.5-37-7.1-23.5-21.1-41-41.1-51.8-13-7-13.8-7.2-58.5-7.5-26.2-0.2-39.9-0.6-40.6-1.2-0.6-0.6-1.1-1.6-1.1-2.4 0-0.8-1.5-7.1-3.5-13.9-23.4-82.7-67.1-148.4-131-197.1-8.7-6.7-30-20.8-38.6-25.6-3.3-1.9-6.9-3.9-7.8-4.5-4.2-2.3-28.3-14.1-34.3-16.6-3.6-1.6-8.3-3.6-10.4-4.4-35.3-15.3-94.5-29.8-139.7-34.3-7.4-0.7-17.2-1.8-21.7-2.2-20.4-2.3-48.7-2.6-209.4-2.6-135.8 0-169.9 0.3-169.4 1zm330.7 43.3c33.8 2 54.6 4.6 78.9 10.5 74.2 17.6 126.4 54.8 164.3 117 3.5 5.8 18.3 36 20.5 42.1 10.5 28.3 15.6 45.1 20.1 67.3 1.1 5.4 2.6 12.6 3.3 16 0.7 3.3 1 6.4 0.7 6.7-0.5 0.4-100.9 0.6-223.3 0.5l-222.5-0.2-0.3-128.5c-0.1-70.6 0-129.3 0.3-130.4l0.4-1.9h71.1c39 0 78 0.4 86.5 0.9zm297.5 350.3c0.7 4.3 0.7 77.3 0 80.9l-0.6 2.7-227.5-0.2-227.4-0.3-0.2-42.4c-0.2-23.3 0-42.7 0.2-43.1 0.3-0.5 97.2-0.8 227.7-0.8h227.2zm-10.2 171.7c0.5 1.5-1.9 13.8-6.8 33.8-5.6 22.5-13.2 45.2-20.9 62-3.8 8.6-13.3 27.2-15.6 30.7-1.1 1.6-4.3 6.7-7.1 11.2-18 28.2-43.7 53.9-73 72.9-10.7 6.8-32.7 18.4-38.6 20.2-1.2 0.3-2.5 0.9-3 1.3-0.7 0.6-9.8 4-20.4 7.8-19.5 6.9-56.6 14.4-86.4 17.5-19.3 1.9-22.4 2-96.7 2h-76.9v-129.7-129.8l220.9-0.4c121.5-0.2 221.6-0.5 222.4-0.7 0.9-0.1 1.8 0.5 2.1 1.2z"/>
                        </svg> 260.00</h3>
                  </div>
                  <!-- <p class="txt">When picking a website theme suited for legal work</p> -->
                   <div class="price-list">
                    <ul class="features-list list-unstyled">
                      <li><i class="flaticon flaticon-check"></i>4  Interior & Exterior wash</li>
                      <li><i class="flaticon flaticon-check"></i>Pressure wash and dry</li>
                      <li><i class="flaticon flaticon-check"></i>Vacuum</li>
                      <li><i class="flaticon flaticon-check"></i>Dashboard</li>
                      <li><i class="flaticon flaticon-check"></i>Cleaning including body and tyre wax</li>
                    </ul>
                  
                  <a class="themeht-btn primary-btn mt-3" href="book-wash.html">
                    <span>Book Car Wash</span>
                    <i class="bi bi-arrow-right"></i>
                  </a>
                  </div>
                </div>
              </div>
      </div>
      <div class="col-md-12 text-center mt-4">
        <a class="themeht-btn dark-btn scan-qr-btn" href="#">
            <span>Scan to Download</span>
            <img src="{{ asset('') }}front_end/images/qr-code.png" alt="">
            <!-- <i class="bi bi-arrow-right"></i> -->
          </a>
      </div>
    </div>


  </div>
</section>

<!--blog end-->


<!--about start-->

<section id="aboutUs" class="aboutus-section">
  <div class="container">
    <div class="row align-items-center">
      <div class="col-lg-12">
        <div class="theme-title mb-4">
          <h6>About Us</h6>
          <h2>Say goodbye to the hassle. <br> Say hello to AutoSplash.</h2>
        </div>
      </div>
    </div>
    <div class="row align-items-center">
      <div class="col-lg-6 col-md-12 order-lg-1">
        <div class="shape-img-bg">
          <img class="img-fluid" src="{{ asset('') }}front_end/images/505055454507.png" alt=""> <div class="img-bg-shape">
          </div>
        </div>
      </div>
      <div class="col-lg-6 col-md-12 mt-6 mt-lg-0 ">
        <div class="theme-title mb-4">
          <!-- <h6>About Us</h6> -->
          <!-- <h2>Say goodbye to the hassle. Say hello to AutoSplash.</h2> -->
          <!-- <p>With the <b>AutoSplash</b> app, getting a spotless, showroom-worthy shine is effortless. Book a professional car wash or detail in just a few taps — wherever you are, whenever you need it.</p> -->
          <!-- <div class="price-list">
            <ul class="list-unstyled mt-4">
              <li><i class="flaticon flaticon-check"></i>On-demand service at home, work, or anywhere in the city</li>
              <li><i class="flaticon flaticon-check"></i>Choose from express washes to premium detailing, eco-friendly options</li>
              <li><i class="flaticon flaticon-check"></i>Delivered by skilled, trusted car care professionals</li>
              <li><i class="flaticon flaticon-check"></i>Seamless app experience with real-time updates and secure payment</li>
            </ul>
          </div> -->
          <p>AutoSplash is an exciting new UAE-based brand set to revolutionise the auto care industry with its premium on-demand car cleaning and detailing services. Designed to cater to the needs of busy professionals in high-density areas, AutoSplash offers a seamless and convenient solution for those who want their vehicles to look pristine without sacrificing time or convenience.</p>

<p>With a strong focus on quality materials, reliability, and speed, AutoSplash guarantees top-tier service that seamlessly integrates into the fast-paced lives of its customers. The brand is committed to providing efficient and professional car care that ensures a flawless finish every time. Additionally, AutoSplash's loyalty programs add an extra layer of value, rewarding customers who return for regular services.</p>

<p>We promise to be the go-to service for car owners seeking the ultimate blend of premium quality, convenience, and an exceptional customer experience in the UAE.</p>
          <p>Download the AutoSplash app now and enjoy car care on your terms.</p>
        </div>
        <a class="themeht-btn dark-btn scan-qr-btn" href="#">
            <span>Scan to Download</span>
            <img src="{{ asset('') }}front_end/images/qr-code.png" alt="">
            <!-- <i class="bi bi-arrow-right"></i> -->
          </a>
        <!-- <div class="ht-progress-bar">
          <div class="progress-parcent">
            <span>95</span>%
          </div>
          <div class="flex-grow-1">
            <h4>Software Development</h4>
            <div class="progress" data-value="95">
              <div class="progress-bar"></div>
            </div>
          </div>
        </div>
        <div class="ht-progress-bar">
          <div class="progress-parcent">
            <span>77</span>%
          </div>
          <div class="flex-grow-1">
            <h4>Data Integration</h4>
            <div class="progress" data-value="77">
              <div class="progress-bar"></div>
            </div>
          </div>
        </div>
        <div class="ht-progress-bar">
          <div class="progress-parcent">
            <span>84</span>%
          </div>
          <div class="flex-grow-1">
            <h4>Analytics Success</h4>
            <div class="progress" data-value="84">
              <div class="progress-bar"></div>
            </div>
          </div>
        </div> -->
      </div>
    </div>
  </div>
</section>

<!--about end-->



<!--step start-->

<section class=" howitworks-section" id="howItWorks">
  <div class="container">
    <div class="row justify-content-center text-center">
      <div class="col-lg-8 col-md-12">
        <div class="theme-title">
          <!-- <h6>How It Work</h6> -->
          <h2>How to Book Your Wash</h2>
        </div>
      </div>
    </div>
    <div class="row gx-lg-5">
      <div class="col-lg-3 col-md-6">
        <div class="step-item style-2">
          <div class="step-icon">
            <img class="icon" src="{{ asset('') }}front_end/images/01545450283.jpg" alt="">
            <!-- <i class="flaticon flaticon-research"></i> -->
            <div class="step-number">01</div>
            <!-- <div class="step-icon-bg" data-bg-img="images/step-icon-bg1.png"></div> -->
          </div>
          <h4>Scan and Download the App</h4>
          <p class="mb-0">Download our app with a quick scan to book a premium hand car wash and track your service in real-time—convenience at your fingertips!</p>
        </div>
      </div>
      <div class="col-lg-3 col-md-6">
        <div class="step-item style-2">
          <div class="step-icon">
            <img class="icon" src="{{ asset('') }}front_end/images/1051054508.jpg" alt="">
            <!-- <i class="flaticon flaticon-research"></i> -->
            <div class="step-number">02</div>
            <!-- <div class="step-icon-bg" data-bg-img="images/step-icon-bg1.png"></div> -->
          </div>
          <h4>Book in Seconds</h4>
          <p class="mb-0">Tap, pick your service, and schedule a wash in under a minute. Choose between on-demand or advance bookings—we’re always ready!</p>
        </div>
      </div>
      <div class="col-lg-3 col-md-6 mt-6 mt-md-0">
        <div class="step-item style-2 step-bg">
          <div class="step-icon">
            <img class="icon" src="{{ asset('') }}front_end/images/120540802.jpg" alt="">
            <!-- <i class="flaticon flaticon-software-development"></i> -->
            <div class="step-number">03</div>
            <!-- <div class="step-icon-bg" data-bg-img="images/step-icon-bg1.png"></div> -->
          </div>
          <h4>Meet Your Pro</h4>
          <p class="mb-0">A certified washer arrives at your chosen location (home, office, etc.) at the scheduled time. No waiting, no hassle.</p>
        </div>
      </div>
      <!-- <div class="col-lg col-md-6 mt-6 mt-lg-0">
        <div class="step-item style-2">
          <div class="step-icon">
            <img class="icon" src="images/1015053680808.png" alt="">
            <i class="flaticon flaticon-target-2"></i>
            <div class="step-number">03</div>
            <div class="step-icon-bg" data-bg-img="images/step-icon-bg1.png"></div>
          </div>
          <h4>Watch the Magic</h4>
          <p class="mb-0">Relax while we hand-wash your car using premium products. Track progress in real-time via the app.</p>
        </div>
      </div> -->
      <div class="col-lg-3 col-md-6 mt-6 mt-lg-0">
        <div class="step-item style-2 step-bg">
          <div class="step-icon">
            <img class="icon" src="{{ asset('') }}front_end/images/15045404545.jpg" alt="">
            <!-- <i class="flaticon flaticon-analysis-1"></i> -->
            <div class="step-number">04</div>
            <!-- <div class="step-icon-bg" data-bg-img="images/step-icon-bg1.png"></div> -->
          </div>
          <h4>Enjoy the Shine</h4>
          <p class="mb-0">Drive away with a spotless car. Rate your experience and unlock rewards for next time!</p>
        </div>
      </div>
      <div class="col-md-12 text-center mt-4">
        <a class="themeht-btn dark-btn scan-qr-btn" href="#">
            <span>Scan to Download</span>
            <img src="{{ asset('') }}front_end/images/qr-code.png" alt="">
            <!-- <i class="bi bi-arrow-right"></i> -->
          </a>
      </div>
    </div>
  </div>
</section>

<!--step end-->

<!--testimonial start-->

<!-- <section class="py-0">
  <div class="container">
    <div class="row justify-content-center text-center">
      <div class="col-lg-8 col-md-12">
        <div class="theme-title">
          <h6>Testimonial</h6>
          <h2>Trusted by 32,000+ customers feedback worldwide</h2>
        </div>
      </div>
    </div>
  </div>
</section> -->

<!-- <section class="p-0">
  <div class="container-fluid">
    <div class="row">
      <div class="col">
        <div class="swiper testimonial-swiper">
          <div class="swiper-wrapper">
            <div class="swiper-slide">
              <div class="testimonial style-1">
                <div class="testimonial-img">
                  <img class="img-fluid" src="images/testimonial/01.jpg" alt="">
                </div>
                <div class="testimonial-content">
                  <div class="testimonial-quote">
                    <i class="flaticon flaticon-quotation"></i>
                  </div>
                  <p>Globally network long-term high-impact schemas vis-a-vis distinctive e-commerce cross-media infrastructures rather than ethical sticky alignments rather than global. Plagiarize technically sound total linkage for processes.</p>
                  <div class="testimonial-caption">
                    <h5>Katie Reya</h5>
                      <label>Visual Designer</label>
                  </div>
                </div>
              </div>
            </div>
            <div class="swiper-slide">
              <div class="testimonial style-1">
                <div class="testimonial-img">
                  <img class="img-fluid" src="images/testimonial/02.jpg" alt="">
                </div>
                <div class="testimonial-content">
                  <div class="testimonial-quote">
                    <i class="flaticon flaticon-quotation"></i>
                  </div>
                  <p>Globally network long-term high-impact schemas vis-a-vis distinctive e-commerce cross-media infrastructures rather than ethical sticky alignments rather than global. Plagiarize technically sound total linkage for processes.</p>
                  <div class="testimonial-caption">
                    <h5>Holi Grey</h5>
                      <label>Web Developer</label>
                  </div>
                </div>
              </div>
            </div>
            <div class="swiper-slide">
              <div class="testimonial style-1">
                <div class="testimonial-img">
                  <img class="img-fluid" src="images/testimonial/03.jpg" alt="">
                </div>
                <div class="testimonial-content">
                  <div class="testimonial-quote">
                    <i class="flaticon flaticon-quotation"></i>
                  </div>
                  <p>Globally network long-term high-impact schemas vis-a-vis distinctive e-commerce cross-media infrastructures rather than ethical sticky alignments rather than global. Plagiarize technically sound total linkage for processes.</p>
                  <div class="testimonial-caption">
                    <h5>Ethan James</h5>
                      <label>Advisor</label>
                  </div>
                </div>
              </div>
            </div>
            <div class="swiper-slide">
              <div class="testimonial style-1">
                <div class="testimonial-img">
                  <img class="img-fluid" src="images/testimonial/04.jpg" alt="">
                </div>
                <div class="testimonial-content">
                  <div class="testimonial-quote">
                    <i class="flaticon flaticon-quotation"></i>
                  </div>
                  <p>Globally network long-term high-impact schemas vis-a-vis distinctive e-commerce cross-media infrastructures rather than ethical sticky alignments rather than global. Plagiarize technically sound total linkage for processes.</p>
                  <div class="testimonial-caption">
                    <h5>Derek John</h5>
                      <label>Designer</label>
                  </div>
                </div>
              </div>
            </div>
          </div>
        </div>
      </div>
    </div>
  </div>
</section> -->

<!--testimonial end-->


<!--feature start-->

<!-- <section class="pb-0" id="feature">
  <div class="container">
    <div class="row align-items-center">
      <div class="col-lg-4">
        <div class="featured-item style-3 text-end mb-5 ms-lg-7">
          <div class="featured-icon grediant-bg2">
            <i class="flaticon flaticon-laptop"></i>
          </div>
          <div class="featured-desc">
            <div class="featured-title">
              <h4>Express Wash On-Demand</h4>
            </div>
            <p>Get a quality wash in 30 minutes or less - perfect for busy schedules. Just tap and we come to you!</p>
          </div>
        </div>
        <div class="featured-item style-3 text-end mb-5 me-lg-7">
          <div class="featured-icon grediant-bg3">
            <i class="flaticon flaticon-dashboard"></i>
          </div>
          <div class="featured-desc">
            <div class="featured-title">
              <h4>Eco-Shine Waterless</h4>
            </div>
            <p>Our eco-friendly wash cleans without water waste, using advanced biodegradable formulas for a brilliant shine.</p>
          </div>
        </div>
        <div class="featured-item style-3 text-end ms-lg-7">
          <div class="featured-icon grediant-bg2">
            <i class="flaticon flaticon-design"></i>
          </div>
          <div class="featured-desc">
            <div class="featured-title">
              <h4>Flexi-Schedule</h4>
            </div>
            <p>Book same-day or plan ahead with our flexible scheduling. Your car, your timeline.</p>
          </div>
        </div>
      </div>
      <div class="col-lg-4 px-lg-8">
        <img class="img-fluid" src="images/about/apple-iphone13-blue-portrait.png" alt="">
      </div>
      <div class="col-lg-4">
        <div class="featured-item style-3 mb-5 me-lg-7">
          <div class="featured-icon grediant-bg3">
            <i class="flaticon flaticon-bullhorn"></i>
          </div>
          <div class="featured-desc">
            <div class="featured-title">
              <h4>Shield Protect (Add-On)</h4>
            </div>
            <p>Upgrade with ceramic coating or wax protection to keep your car shining longer between washes.</p>
          </div>
        </div>
        <div class="featured-item style-3 mb-5 ms-lg-7">
          <div class="featured-icon grediant-bg2">
            <i class="flaticon flaticon-ux-design"></i>
          </div>
          <div class="featured-desc">
            <div class="featured-title">
              <h4>Real-Time Tracker</h4>
            </div>
            <p>Follow your washer's arrival and service progress live on the map - no guessing, just transparency.</p>
          </div>
        </div>
        <div class="featured-item style-3 me-lg-7">
          <div class="featured-icon grediant-bg3">
            <i class="flaticon flaticon-customer-service-1"></i>
          </div>
          <div class="featured-desc">
            <div class="featured-title">
              <h4>Shine Rewards Club</h4>
            </div>
            <p>Earn points with every wash redeemable for free services. The more you wash, the more you save!</p>
          </div>
        </div>
      </div>
    </div>
  </div>
</section> -->

<!--feature end-->


<!--testimonial start-->

<!-- <section class="mt-6">
  <div class="container">
    <div class="row justify-content-center text-center">
      <div class="col-lg-8 col-md-12">
        <div class="theme-title text-white">
          <h6>Downlaod the App</h6>
          <h2>Tap. Wash. Shine. – Get Started in Seconds!</h2>
        </div>
        <div class="dwn-btns">
          <a href="#" class="btn"><img src="images/5a902db97f96951c82922874.png" alt=""></a>
          <a href="#" class="btn"><img src="images/5a902dbf7f96951c82922875.png" alt=""></a>
        </div>
      </div>
    </div>
  </div>
  <div class="container-fluid px-lg-10">
      <div class="row justify-content-center text-center">
        <div class="col-md-7">

        </div>
      </div>
    </div>
    <div class="dark-bg ht-bg-move"></div>
</section> -->

<!--testimonial end-->

<!--team start-->

<!-- <section class="pb-0">
  <div class="container">
    <div class="row justify-content-center text-center">
      <div class="col-lg-8 col-md-12">
        <div class="theme-title">
          <h6>Showcase</h6>
          <h2>Showcase</h2>
        </div>
      </div>
    </div>
  </div>
</section>

<section class="grediant-bg3 position-relative z-index-1 pt-0 showcase-section-main">
  <div class="container">
    <div class="row">
      <div class="col">
        <div class="swiper team-swiper">
          <div class="swiper-wrapper">
            <div class="swiper-slide">
              <div class="team-member">
                <div class="team-images">
                  <img class="img-fluid rounded" src="images/showcase/1.png" alt="">
                </div>
              </div>
            </div>
            <div class="swiper-slide">
              <div class="team-member">
                <div class="team-images">
                  <img class="img-fluid rounded" src="images/showcase/2.png" alt="">
                </div>
              </div>
            </div>
            <div class="swiper-slide">
              <div class="team-member">
                <div class="team-images">
                  <img class="img-fluid rounded" src="images/showcase/3.png" alt="">
                </div>
              </div>
            </div>
            <div class="swiper-slide">
              <div class="team-member">
                <div class="team-images">
                  <img class="img-fluid rounded" src="images/showcase/4.png" alt="">
                </div>
              </div>
            </div>
            <div class="swiper-slide">
              <div class="team-member">
                <div class="team-images">
                  <img class="img-fluid rounded" src="images/showcase/5.png" alt="">
                </div>
              </div>
            </div>
            <div class="swiper-slide">
              <div class="team-member">
                <div class="team-images">
                  <img class="img-fluid rounded" src="images/showcase/6.png" alt="">
                </div>
              </div>
            </div>
            <div class="swiper-slide">
              <div class="team-member">
                <div class="team-images">
                  <img class="img-fluid rounded" src="images/showcase/7.png" alt="">
                </div>
              </div>
            </div>
            <div class="swiper-slide">
              <div class="team-member">
                <div class="team-images">
                  <img class="img-fluid rounded" src="images/showcase/8.png" alt="">
                </div>
              </div>
            </div>
          </div>
        </div>
      </div>
    </div>
  </div>
  <div class="wave-shape top">
    <svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 1440 320">
      <path fill="#ffffff" fill-opacity="1" d="M0,224L24,197.3C48,171,96,117,144,106.7C192,96,240,128,288,160C336,192,384,224,432,208C480,192,528,128,576,122.7C624,117,672,171,720,186.7C768,203,816,181,864,154.7C912,128,960,96,1008,69.3C1056,43,1104,21,1152,21.3C1200,21,1248,43,1296,74.7C1344,107,1392,149,1416,170.7L1440,192L1440,0L1416,0C1392,0,1344,0,1296,0C1248,0,1200,0,1152,0C1104,0,1056,0,1008,0C960,0,912,0,864,0C816,0,768,0,720,0C672,0,624,0,576,0C528,0,480,0,432,0C384,0,336,0,288,0C240,0,192,0,144,0C96,0,48,0,24,0L0,0Z"></path>
    </svg>
  </div>
</section> -->

<!--team end-->



<!--blog start-->

<!-- <section>
  <div class="container">
    <div class="row align-items-end mb-8">
      <div class="col-lg-6 col-md-12">
        <div class="theme-title mb-0">
          <h6>Recent News</h6>
          <h2>Read articles</h2>
        </div>
      </div>
      <div class="col-lg-6 col-md-12 text-end">
        <a class="themeht-btn primary-btn" href="#">
          <span>See All Blogs</span>
          <i class="bi bi-arrow-right"></i>
        </a>
      </div>
    </div>
    <div class="row">
      <div class="col-lg-4 col-md-12">
        <div class="post-card">
          <div class="post-image mt-0">
            <img class="img-fluid w-100" src="images/blog/01.jpg" alt="">
            <a class="post-btn" href="#">
              <i class="bi bi-arrow-down-right"></i>
            </a>
          </div>
          <div class="post-desc">
            <div class="post-title">
              <h4>
                <a href="#">What software developers need to know</a>
              </h4>
            </div>
            <p>When picking a website theme suited for legal work, you should look for ones that...</p>
            <div class="post-date"> 01 Mar, 2025 </div>
          </div>
        </div>
      </div>
      <div class="col-lg-4 col-md-12 mt-6 mt-lg-0">
        <div class="post-card">
          <div class="post-image mt-0">
            <img class="img-fluid w-100" src="images/blog/02.jpg" alt="">
            <a class="post-btn" href="#">
              <i class="bi bi-arrow-down-right"></i>
            </a>
          </div>
          <div class="post-desc">
            <div class="post-title">
              <h4>
                <a href="#">How to Comprehensive at SaaS Developments</a>
              </h4>
            </div>
            <p>When picking a website theme suited for legal work, you should look for ones that...</p>
            <div class="post-date"> 01 Mar, 2025 </div>
          </div>
        </div>
      </div>
      <div class="col-lg-4 col-md-12 mt-6 mt-lg-0">
        <div class="post-card">
          <div class="post-image mt-0">
            <img class="img-fluid w-100" src="images/blog/03.jpg" alt="">
            <a class="post-btn" href="#">
              <i class="bi bi-arrow-down-right"></i>
            </a>
          </div>
          <div class="post-desc">
            <div class="post-title">
              <h4>
                <a href="#">Choosing the right AI software for your needs</a>
              </h4>
            </div>
            <p>When picking a website theme suited for legal work, you should look for ones that...</p>
            <div class="post-date"> 01 Mar, 2025 </div>
          </div>
        </div>
      </div>
    </div>
  </div>
</section> -->

<!--blog end-->



<!--counter start-->

<!--<section class="py-3">-->
<!--  <div class="container">-->
<!--    <div class="row align-items-center">-->
<!--      <div class="col-md-12">-->
<!--        <div class="row">-->
<!--          <div class="col-md-3 col-6">-->
<!--            <div class="counter grediant-bg2 text-white">-->
<!--              <div class="counter-icon">-->
<!--                <i class="flaticon flaticon-project-1"></i>-->
<!--              </div>-->
<!--              <div class="counter-desc">-->
<!--                <span class="count-number" data-count="12">12</span>-->
<!--                <span>k</span>-->
<!--                <h5>Wash Done</h5>-->
<!--              </div>-->
<!--            </div>-->
<!--          </div>-->
<!--          <div class="col-md-3 col-6">-->
<!--            <div class="counter white-bg">-->
<!--              <div class="counter-icon">-->
<!--                <i class="flaticon flaticon-self-development"></i>-->
<!--              </div>-->
<!--              <div class="counter-desc">-->
<!--                <span class="count-number" data-count="98">98</span>-->
<!--                <span>%</span>-->
<!--                <h5>Success Rate</h5>-->
<!--              </div>-->
<!--            </div>-->
<!--          </div>-->
<!--          <div class="col-md-3 col-6">-->
<!--            <div class="counter white-bg">-->
<!--              <div class="counter-icon">-->
<!--                <i class="flaticon flaticon-award-1"></i>-->
<!--              </div>-->
<!--              <div class="counter-desc">-->
<!--                <span class="count-number" data-count="23">23</span>-->
<!--                <span>+</span>-->
<!--                <h5>Winning Awards</h5>-->
<!--              </div>-->
<!--            </div>-->
<!--          </div>-->
<!--          <div class="col-md-3 col-6">-->
<!--            <div class="counter grediant-bg3 text-white">-->
<!--              <div class="counter-icon">-->
<!--                <i class="flaticon flaticon-rating-1"></i>-->
<!--              </div>-->
<!--              <div class="counter-desc">-->
<!--                <span class="count-number" data-count="45">45</span>-->
<!--                <span>k</span>-->
<!--                <h5>Happy Client</h5>-->
<!--              </div>-->
<!--            </div>-->
<!--          </div>-->
<!--        </div>-->
<!--      </div>-->
<!--    </div>-->
<!--  </div>-->
<!--</section>-->

<!--counter end-->

<!--testimonial start-->

<section class="pb-0 testimonial-section">
  <div class="container">
    <div class="row justify-content-center text-center">
      <div class="col-lg-8 col-md-12">
        <div class="theme-title">
          <!-- <h6>Showcase</h6> -->
          <h2>Testimonials</h2>
        </div>
      </div>
    </div>
    <div class="row">
      <div class="col">
        <div class="swiper testimonial-swiper2">
          <div class="swiper-wrapper">
            <div class="swiper-slide">
              <div class="testimonial style-3">
                <!-- <div class="testimonial-img">
                  <img class="img-fluid" src="images/testimonial/01.jpg" alt="">
                </div> -->
                <div class="testimonial-content">
                  <div class="testimonial-quote">
                    <i class="flaticon flaticon-quotation"></i>
                  </div>
                  <p>“Globally network long-term high-impact schemas vis-a-vis distinctive e-commerce cross-media infrastructures rather than ethical sticky alignments rather than global. Plagiarize technically sound total linkage for processes.”</p>
                  <span class="rati-stars">
                    <i class="bi bi-star-fill"></i>
                    <i class="bi bi-star-fill"></i>
                    <i class="bi bi-star-fill"></i>
                    <i class="bi bi-star-fill"></i>
                    <i class="bi bi-star-half"></i>
                  </span>
                  <div class="testimonial-caption">
                    <h5>Katie Reya</h5>
                      <!-- <label>Visual Designer</label> -->
                  </div>
                </div>
              </div>
            </div>
            <div class="swiper-slide">
              <div class="testimonial style-3">
                <!-- <div class="testimonial-img">
                  <img class="img-fluid" src="images/testimonial/02.jpg" alt="">
                </div> -->
                <div class="testimonial-content">
                  <div class="testimonial-quote">
                    <i class="flaticon flaticon-quotation"></i>
                  </div>
                  <p>“Globally network long-term high-impact schemas vis-a-vis distinctive e-commerce cross-media infrastructures rather than ethical sticky alignments rather than global. Plagiarize technically sound total linkage for processes.”</p>
                  <span class="rati-stars">
                    <i class="bi bi-star-fill"></i>
                    <i class="bi bi-star-fill"></i>
                    <i class="bi bi-star-fill"></i>
                    <i class="bi bi-star-fill"></i>
                    <i class="bi bi-star-half"></i>
                  </span>
                  <div class="testimonial-caption">
                    <h5>Holi Grey</h5>
                      <!-- <label>Web Developer</label> -->
                  </div>
                </div>
              </div>
            </div>
            <div class="swiper-slide">
              <div class="testimonial style-3">
                <!-- <div class="testimonial-img">
                  <img class="img-fluid" src="images/testimonial/03.jpg" alt="">
                </div> -->
                <div class="testimonial-content">
                  <div class="testimonial-quote">
                    <i class="flaticon flaticon-quotation"></i>
                  </div>
                  <p>“Globally network long-term high-impact schemas vis-a-vis distinctive e-commerce cross-media infrastructures rather than ethical sticky alignments rather than global. Plagiarize technically sound total linkage for processes.”</p>
                  <span class="rati-stars">
                    <i class="bi bi-star-fill"></i>
                    <i class="bi bi-star-fill"></i>
                    <i class="bi bi-star-fill"></i>
                    <i class="bi bi-star-fill"></i>
                    <i class="bi bi-star-half"></i>
                  </span>
                  <div class="testimonial-caption">
                    <h5>Ethan James</h5>
                      <!-- <label>Advisor</label> -->
                  </div>
                </div>
              </div>
            </div>
            <div class="swiper-slide">
              <div class="testimonial style-3">
                <!-- <div class="testimonial-img">
                  <img class="img-fluid" src="images/testimonial/04.jpg" alt="">
                </div> -->
                <div class="testimonial-content">
                  <div class="testimonial-quote">
                    <i class="flaticon flaticon-quotation"></i>
                  </div>
                  <p>“Globally network long-term high-impact schemas vis-a-vis distinctive e-commerce cross-media infrastructures rather than ethical sticky alignments rather than global. Plagiarize technically sound total linkage for processes.”</p>
                  <span class="rati-stars">
                    <i class="bi bi-star-fill"></i>
                    <i class="bi bi-star-fill"></i>
                    <i class="bi bi-star-fill"></i>
                    <i class="bi bi-star-fill"></i>
                    <i class="bi bi-star-half"></i>
                  </span>
                  <div class="testimonial-caption">
                    <h5>Derek John</h5>
                      <!-- <label>Designer</label> -->
                  </div>
                </div>
              </div>
            </div>
          </div>
        </div>
      </div>
    </div>
  </div>
</section>

<!--testimonial end-->


<!--faq start-->

<section class="faq-section" id="FAQ">
  <div class="container">
    <div class="row align-items-center">
      <div class="col-lg-6 col-md-12 order-lg-1">
        <div class="shape-img-bg">
          <img class="img-fluid" src="{{ asset('') }}front_end/images/about/03.jpg" alt="">
          <!-- <div class="img-bg-shape"></div> -->
        </div>
      </div>
      <div class="col-lg-6 col-md-12 mt-6 mt-lg-0 pe-lg-10">
        <div class="theme-title mb-4">
          <h6>F.a.q.</h6>
          <h2>Most Trending & Popular Question</h2>
        </div>
        <div class="accordion" id="accordion">
          <div class="accordion-item">
            <h3 class="accordion-header" id="heading1">
              <button class="accordion-button shadow-none mb-0 bg-transparent" type="button" data-bs-toggle="collapse" data-bs-target="#collapse1" aria-expanded="true" aria-controls="collapse1">How do I book a car wash?</button>
            </h3>
            <div id="collapse1" class="accordion-collapse border-0 collapse show" aria-labelledby="heading1" data-bs-parent="#accordion">
              <div class="accordion-body">Download the AutoSplash app, select your preferred service, choose a time and location, and confirm your booking—all in a few taps.</div>
            </div>
          </div>
          <div class="accordion-item">
            <h3 class="accordion-header" id="heading2">
              <button class="accordion-button shadow-none mb-0 bg-transparent collapsed" type="button" data-bs-toggle="collapse" data-bs-target="#collapse2" aria-expanded="false" aria-controls="collapse2">What payment methods do you accept?</button>
            </h3>
            <div id="collapse2" class="accordion-collapse border-0 collapse" aria-labelledby="heading2" data-bs-parent="#accordion">
              <div class="accordion-body">We accept credit and debit cards via the app. Apple Pay and Samsung Pay support is coming soon. Cash on delivery is not accepted.</div>
            </div>
          </div>
          <div class="accordion-item">
            <h3 class="accordion-header" id="heading3">
              <button class="accordion-button shadow-none mb-0 bg-transparent collapsed" type="button" data-bs-toggle="collapse" data-bs-target="#collapse3" aria-expanded="false" aria-controls="collapse3">What services do you offer?</button>
            </h3>
            <div id="collapse3" class="accordion-collapse border-0 collapse" aria-labelledby="heading3" data-bs-parent="#accordion">
              <div class="accordion-body">We offer Express Washes, Premium Detailing, Full Interior & Exterior services, and Eco-Friendly Waterless options. Full details are available in the app.</div>
            </div>
          </div>
          <div class="accordion-item">
            <h3 class="accordion-header" id="heading4">
              <button class="accordion-button shadow-none mb-0 bg-transparent collapsed" type="button" data-bs-toggle="collapse" data-bs-target="#collapse4" aria-expanded="false" aria-controls="collapse4">How do I update my personal info?</button>
            </h3>
            <div id="collapse4" class="accordion-collapse border-0 collapse" aria-labelledby="heading4" data-bs-parent="#accordion">
              <div class="accordion-body">In the app, go to Menu (≡) > Profile to update your contact and vehicle details.</div>
            </div>
          </div>
        </div>
      </div>
    </div>
  </div>
</section>

<!--faq end-->

<!-- </div> -->

<!--body content end--> 
 
@stop

@section('script')
@stop