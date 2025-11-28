<!DOCTYPE html>
<html lang="en">

<head>

<!-- meta tags -->
<meta charset="utf-8">
<meta name="keywords" content="" />
<meta name="description" content="" />
<meta name="author" content="" />
<meta name="viewport" content="width=device-width, initial-scale=1">
<meta name="csrf-token" content="{{ csrf_token() }}">

<!-- Title -->
<title>{{ config('global.site_name') }} - {{ $page_heading }}</title>

<!-- favicon icon -->
<link rel="shortcut icon" href="{{ asset('') }}front_end/images/favicon.ico" type="image/x-icon">
<link rel="icon" href="{{ asset('') }}front_end/images/favicon.ico" type="image/x-icon">

<!-- inject css start -->

<!--== bootstrap -->
<link href="{{ asset('') }}front_end/css/bootstrap.min.css" rel="stylesheet" type="text/css" />

<!--== bootstrap-icons -->
<link href="{{ asset('') }}front_end/css/bootstrap-icons.css" rel="stylesheet" type="text/css" />

<!--== animate -->
<link href="{{ asset('') }}front_end/css/animate.css" rel="stylesheet" type="text/css" />

<!--== magnific-popup -->
<link href="{{ asset('') }}front_end/css/magnific-popup.css" rel="stylesheet" type="text/css" />

<!--== swiper -->
<link href="{{ asset('') }}front_end/css/swiper-bundle.min.css" rel="stylesheet" type="text/css" />

<!--== odometer -->
<link href="{{ asset('') }}front_end/css/odometer.css" rel="stylesheet" type="text/css" />

<!--== spacing -->
<link href="{{ asset('') }}front_end/css/spacing.css" rel="stylesheet" type="text/css" />

<!--== softx-icon -->
<link href="{{ asset('') }}front_end/css/softx-icon.css" rel="stylesheet" type="text/css" />

<!--== base -->
<link href="{{ asset('') }}front_end/css/base.css" rel="stylesheet" type="text/css" />

<!--== shortcodes -->
<link href="{{ asset('') }}front_end/css/shortcodes.css" rel="stylesheet" type="text/css" />
<link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/intl-tel-input@25.12.2/build/css/intlTelInput.css">

<!--== default-theme -->
<link href="{{ asset('') }}front_end/css/style.css" rel="stylesheet" type="text/css" />

<!--== responsive -->
<link href="{{ asset('') }}front_end/css/responsive.css" rel="stylesheet" type="text/css" />

<!--== Custom-customizer -->
<link href="{{ asset('') }}front_end/css/custom.css" rel="stylesheet" type="text/css" />
<script src="https://code.jquery.com/jquery-3.6.0.min.js"></script>
 <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/sweetalert2@11/dist/sweetalert2.min.css">     
        <script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>
<!-- inject css end -->
@yield('header')
</head>

<body>

<!-- page wrapper start -->

<div class="page-wrapper">

<!-- preloader start -->

<!-- <div id="ht-preloader">
  <div class="loader clear-loader">
    <img class="img-fluid" src="images/loader.png" alt="">
  </div>
</div> -->

<!-- preloader end -->


<!-- <div id="particles-js"></div> -->



<!-- Login Modal -->
<div class="modal fade login-modal" id="loginModal" tabindex="-1" aria-labelledby="loginModalLabel" aria-hidden="true">
  <div class="modal-dialog modal-dialog-centered">
    <div class="modal-content">
      <div class="modal-header">
        <!-- <h1 class="modal-title fs-5" id="loginModalLabel">Login</h1> -->
        <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
      </div>
      <div class="modal-body">

        <div class="top-heading-area">
          <h3 class="main-title">What’s up? <br>
          <span class="fw-bold">Welcome to <span class="primary-color">AutoSplash!</span></span></h3> 
          <p class="text-gray text-small">Enter your mobile number, to create an account or log in</p>
        </div>
      
        <form>
          <div class="mb-3">
            <!-- <label for="mobileNumber" class="form-label">Mobile Number</label> -->
            <input type="tel" class="w-100 find-service-input form-control round-shape" placeholder="Mobile number" id="mobileNumber" maxlength="9">
            <span class="text-danger" id="mobileNumberError"></span>
          </div>
          <div class="mb-3">
            <!-- <button type="button" data-bs-dismiss="modal" data-bs-toggle="modal" data-bs-target="#otpModal" class="themeht-btn primary-btn w-100  round-shape">
              <span>Continue</span>
            </button> -->
            <button id="loginButton" type="button"  class="themeht-btn primary-btn w-100  round-shape">
              <span>Continue</span>
            </button>
          </div>
        </form>

        <div class="social-login mb-3">
          <div class="mb-3 d-flex justify-content-center two-side-lines">
              <p class="">Or Continue With</p>
            </div>
            <div class="d-flex justify-content-center">
              <a href="#" class="mx-2">
                <svg width="55" height="55" viewBox="0 0 55 55" fill="none" xmlns="http://www.w3.org/2000/svg">
                  <circle cx="27.5" cy="27.5" r="27.5" fill="black"/>
                  <g clip-path="url(#clip0_2106_9970)">
                  <path d="M38.933 22.727C38.759 22.862 35.687 24.593 35.687 28.442C35.687 32.894 39.596 34.469 39.713 34.508C39.695 34.604 39.092 36.665 37.652 38.765C36.368 40.613 35.027 42.458 32.987 42.458C30.947 42.458 30.422 41.273 28.067 41.273C25.772 41.273 24.956 42.497 23.09 42.497C21.224 42.497 19.922 40.787 18.425 38.687C16.691 36.221 15.29 32.39 15.29 28.754C15.29 22.922 19.082 19.829 22.814 19.829C24.797 19.829 26.45 21.131 27.695 21.131C28.88 21.131 30.728 19.751 32.984 19.751C33.839 19.751 36.911 19.829 38.933 22.727ZM31.913 17.282C32.846 16.175 33.506 14.639 33.506 13.103C33.506 12.89 33.488 12.674 33.449 12.5C31.931 12.557 30.125 13.511 29.036 14.774C28.181 15.746 27.383 17.282 27.383 18.839C27.383 19.073 27.422 19.307 27.44 19.382C27.536 19.4 27.692 19.421 27.848 19.421C29.21 19.421 30.923 18.509 31.913 17.282Z" fill="white"/>
                  </g>
                  <defs>
                  <clipPath id="clip0_2106_9970">
                  <rect width="24.42" height="30" fill="white" transform="translate(15.29 12.5)"/>
                  </clipPath>
                  </defs>
                </svg>
              </a>
              <a href="#" class="mx-2">
                <svg width="55" height="55" viewBox="0 0 55 55" fill="none" xmlns="http://www.w3.org/2000/svg">
                  <circle cx="27.5" cy="27.5" r="27" fill="white" stroke="#D9D9D9"/>
                  <path d="M40.7 27.8125C40.7 26.8375 40.6125 25.9 40.45 25H27.5V30.325H34.9C34.575 32.0375 33.6 33.4875 32.1375 34.4625V37.925H36.6C39.2 35.525 40.7 32 40.7 27.8125Z" fill="#4285F4"/>
                  <path d="M27.5 41.25C31.2125 41.25 34.325 40.025 36.6 37.925L32.1375 34.4625C30.9125 35.2875 29.35 35.7875 27.5 35.7875C23.925 35.7875 20.8875 33.375 19.8 30.125H15.225V33.675C17.4875 38.1625 22.125 41.25 27.5 41.25Z" fill="#34A853"/>
                  <path d="M19.8 30.1124C19.525 29.2874 19.3625 28.4124 19.3625 27.4999C19.3625 26.5874 19.525 25.7124 19.8 24.8874V21.3374H15.225C14.2875 23.1874 13.75 25.2749 13.75 27.4999C13.75 29.7249 14.2875 31.8124 15.225 33.6624L18.7875 30.8874L19.8 30.1124Z" fill="#FBBC05"/>
                  <path d="M27.5 19.225C29.525 19.225 31.325 19.925 32.7625 21.275L36.7 17.3375C34.3125 15.1125 31.2125 13.75 27.5 13.75C22.125 13.75 17.4875 16.8375 15.225 21.3375L19.8 24.8875C20.8875 21.6375 23.925 19.225 27.5 19.225Z" fill="#EA4335"/>
                </svg>
              </a>
              
            </div>
          
          </div>

      </div>
      <!-- <div class="modal-footer">
        <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Close</button>
        <button type="button" class="btn btn-primary">Continue</button>
      </div> -->
    </div>
  </div>
</div>
<!-- // Login Modal -->


<!-- OTP Modal -->
<div class="modal fade login-modal" id="otpModal" tabindex="-1" aria-labelledby="otpModalModalLabel" aria-hidden="true">
  <div class="modal-dialog modal-dialog-centered">
    <div class="modal-content">
      <div class="modal-header">
        <!-- <h1 class="modal-title fs-5" id="loginModalLabel">Login</h1> -->
        <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
      </div>
      <div class="modal-body">

        <div class="top-heading-area text-center">
          <h3 class="main-title fw-bold">Enter OTP Verification</h3> 
          <p class="text-gray text-small">Enter the pin you have received via SMS on <br>
 <span class="mobno">+971 23 456 789</span> <a href="#" data-bs-toggle="modal" data-bs-target="#loginModal" class="link"> Edit number</a></p>
        </div>
      
        <form>
          <div class="mb-3 row otp-inputs gx-2">
            <div class="col">
              <input type="text" class="form-control round-shape text-center" maxlength="1">
            </div>
            <div class="col">
              <input type="text" class="form-control round-shape text-center" maxlength="1">
            </div>
            <div class="col">
              <input type="text" class="form-control round-shape text-center" maxlength="1">
            </div>
            <div class="col">
              <input type="text" class="form-control round-shape text-center" maxlength="1">
            </div>
            <span class="text-danger otpError otp_error"></span>
          </div>
          <div class="mb-3">
            <button id="otpSubmitBtn" type="button"   class="themeht-btn primary-btn w-100  round-shape">
              <span>Submit</span>
            </button>
          </div>
        </form>

      </div>
      <!-- <div class="modal-footer">
        <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Close</button>
        <button type="button" class="btn btn-primary">Continue</button>
      </div> -->
    </div>
  </div>
</div>
<!-- // OTP Modal -->


<!-- Create Profile Modal -->
<div class="modal fade login-modal" id="createProfileModal" tabindex="-1" aria-labelledby="createProfileModalLabel" aria-hidden="true">
  <div class="modal-dialog modal-dialog-centered">
    <div class="modal-content">
      <div class="modal-header">
        <!-- <h1 class="modal-title fs-5" id="loginModalLabel">Login</h1> -->
        <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
      </div>
      <div class="modal-body">

        <div class="top-heading-area">
          <h3 class="main-title">Create Profile <br>
          <span class="fw-bold">Enter Your Basic Details</span></h3> 
          <p class="text-gray text-small">Enter your mobile number, to create an account or log in</p>
        </div>
      
        <form enctype="multipart/form-data">
          <div class="mb-3 d-flex justify-content-center">
            <label for="profilePic" class="form-label custom-profile-pic d-flex justify-content-center align-items-center">
              <svg class="placeholder-icon" width="24" height="24" viewBox="0 0 24 24" fill="none" xmlns="http://www.w3.org/2000/svg">
                <path d="M6.76005 22H17.24C20 22 21.1 20.31 21.23 18.25L21.75 9.99C21.89 7.83 20.17 6 18 6C17.39 6 16.83 5.65 16.55 5.11L15.83 3.66C15.37 2.75 14.17 2 13.15 2H10.86C9.83005 2 8.63005 2.75 8.17005 3.66L7.45005 5.11C7.17005 5.65 6.61005 6 6.00005 6C3.83005 6 2.11005 7.83 2.25005 9.99L2.77005 18.25C2.89005 20.31 4.00005 22 6.76005 22Z" stroke="white" stroke-width="1.5" stroke-linecap="round" stroke-linejoin="round"/>
                <path opacity="0.4" d="M10.5 8H13.5" stroke="white" stroke-width="1.5" stroke-linecap="round" stroke-linejoin="round"/>
                <path opacity="0.4" d="M12 18C13.79 18 15.25 16.54 15.25 14.75C15.25 12.96 13.79 11.5 12 11.5C10.21 11.5 8.75 12.96 8.75 14.75C8.75 16.54 10.21 18 12 18Z" stroke="white" stroke-width="1.5" stroke-linecap="round" stroke-linejoin="round"/>
              </svg>
              <input type="file" class="w-100 form-control round-shape" placeholder="First name" id="profilePic">
              <img id="profilePreview" class="w-100 h-100 round-shape" style="object-fit:cover; display:none;" />
            </label>
            
          </div>
          <span class="text-danger" id="profilePicError"></span>
          
          <div class="mb-3">
            <!-- <label for="mobileNumber" class="form-label">Mobile Number</label> -->
            <input type="text" class="w-100 form-control round-shape" placeholder="First name" id="firstName">
            <span class="text-danger" id="firstNameError"></span>
          </div>
          <div class="mb-3">
            <!-- <label for="mobileNumber" class="form-label">Mobile Number</label> -->
            <input type="text" class="w-100 form-control round-shape" placeholder="Last name" id="lastName">
            <span class="text-danger" id="lastNameError"></span>
          </div>
          <div class="mb-3">
            <!-- <label for="mobileNumber" class="form-label">Mobile Number</label> -->
            <input type="email" class="w-100 form-control round-shape" placeholder="Email address" id="emailAddress">
            <span class="text-danger" id="emailAddressError"></span>
          </div>
          <div class="mb-3">
            <!-- <a id="createProfileBtn" class="themeht-btn primary-btn w-100 text-center round-shape">
              <span>Create Profile</span>
            </a> -->
            <button type="button" id="createProfileBtn" class="themeht-btn primary-btn w-100 round-shape">
              <span>Create Profile</span>
            </button>
          </div>
        </form>

      </div>
      <!-- <div class="modal-footer">
        <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Close</button>
        <button type="button" class="btn btn-primary">Continue</button>
      </div> -->
    </div>
  </div>
</div>
<!-- // Create Profile Modal -->



<!-- OTP Modal -->
<div class="modal fade login-modal" id="otpModalchange" tabindex="-1" aria-labelledby="otpModalModalLabel" aria-hidden="true">
  <div class="modal-dialog modal-dialog-centered">
    <div class="modal-content">
      <div class="modal-header">
        <!-- <h1 class="modal-title fs-5" id="loginModalLabel">Login</h1> -->
        <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
      </div>
      <div class="modal-body">

        <div class="top-heading-area text-center">
          <h3 class="main-title fw-bold">Enter OTP Verification</h3> 
          <p class="text-gray text-small">Enter the pin you have received via SMS on <br>
 <span class="mobno">+971 23 456 789</span> </p>
        </div>
      
        <form>
          <div class="mb-3 row otp-inputs gx-2">
            <div class="col">
              <input type="text" class="form-control round-shape text-center" maxlength="1">
            </div>
            <div class="col">
              <input type="text" class="form-control round-shape text-center" maxlength="1">
            </div>
            <div class="col">
              <input type="text" class="form-control round-shape text-center" maxlength="1">
            </div>
            <div class="col">
              <input type="text" class="form-control round-shape text-center" maxlength="1">
            </div>
            <span class="text-danger otpError otp_error"></span>
          </div>
          
          <div class="mb-3">
            <button id="btnVerifyOtp" type="button"   class="themeht-btn primary-btn w-100  round-shape">
              <span>Submit</span>
            </button>
          </div>
        </form>

      </div>
      <!-- <div class="modal-footer">
        <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Close</button>
        <button type="button" class="btn btn-primary">Continue</button>
      </div> -->
    </div>
  </div>
</div>





<!--header start-->

<header id="site-header" class="header">
  <div id="header-wrap">
    <div class="container-fluid">
      <div class="row">
        <div class="col">
          <!-- Navbar -->
          <nav class="navbar navbar-expand-lg">
            <a class="navbar-brand logo" href="{{ route('home') }}">
              <img class="img-fluid normal" src="{{ asset('') }}front_end/images/autosplash-logo.png" alt="">
              <img class="img-fluid white" src="{{ asset('') }}front_end/images/autosplash-logo-white.png" alt=""> </a>
            <button class="navbar-toggler ht-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#navbarNav" aria-expanded="false" aria-label="Toggle navigation">
              <svg width="100" height="100" viewBox="0 0 100 100">
                <path class="line line1" d="M 20,29.000046 H 80.000231 C 80.000231,29.000046 94.498839,28.817352 94.532987,66.711331 94.543142,77.980673 90.966081,81.670246 85.259173,81.668997 79.552261,81.667751 75.000211,74.999942 75.000211,74.999942 L 25.000021,25.000058"></path>
                <path class="line line2" d="M 20,50 H 80"></path>
                <path class="line line3" d="M 20,70.999954 H 80.000231 C 80.000231,70.999954 94.498839,71.182648 94.532987,33.288669 94.543142,22.019327 90.966081,18.329754 85.259173,18.331003 79.552261,18.332249 75.000211,25.000058 75.000211,25.000058 L 25.000021,74.999942"></path>
              </svg>
            </button>
            <div class="collapse navbar-collapse" id="navbarNav">
              <!-- Left nav -->
              <ul class="nav navbar-nav ms-auto me-0 align-items-center">
                <!-- Home -->
                <li class="nav-item">
                  <a class="nav-link" href="#home">Home</a>
                </li>
                <li class="nav-item">
                  <a class="nav-link" href="#feature">Features</a>
                </li>
                <li class="nav-item">
                  <a class="nav-link" href="#aboutUs">About Us</a>
                </li>
                <li class="nav-item">
                  <a class="nav-link" href="#howItWorks">How it Works</a>
                </li>
                <li class="nav-item">
                  <a class="nav-link" href="#footer">Contact Us</a>
                </li>
                <!-- <li>
                  <div class="header-right d-flex align-items-center position-relative">
                    <a class="themeht-btn primary-btn download-hv-btn" href="#">
                      <span>Download app</span>
                      <i class="bi bi-arrow-right"></i>
                    </a>
                    <div class="download-popup-wrap">
                      <div class="qr-are">
                        <img src="images/qr-code.png" alt="">
                      </div>
                      <p class="txt">
                        Scan to download Auto Splash app in your phone. Or get it here:
                      </p>
                      <div class="btns-wrp">
                        <a target="_blank" href="https://apps.apple.com/in/app/autosplash/id6747923124" class="btn">
                          <img src="images/5a902db97f96951c82922874.png" alt="">
                        </a>
                        <a target="_blank" href="https://play.google.com/store/apps/details?id=com.app.autosplashuser" class="btn">
                          <img src="images/5a902dbf7f96951c82922875.png" alt="">
                        </a>
                      </div>
                    </div>
                  </div>
                </li> -->
                <li>
                  <div class="header-right d-flex align-items-center">
                         @guest
                      <a class="themeht-btn primary-btn" data-bs-toggle="modal" data-bs-target="#loginModal" href="#">
                        <span>Login / Register</span>
                        <i class="bi bi-arrow-right"></i>
                      </a>
                      @else
                          <a class="themeht-btn primary-btn"  href="{{ route('userdashboard') }}">
                        <span>{{ Auth::user()->first_name }} {{ Auth::user()->last_name }}</span>
                        <i class="bi bi-arrow-right"></i>
                      </a>              
                      @endguest
                  </div>
                </li>
              </ul>

            </div>
            
          </nav>

        </div>
      </div>
    </div>
  </div>
</header>



<nav id="ht-main-nav">
  <a href="#" class="ht-nav-toggle">
    <i class="bi bi-x-lg"></i>
  </a>
  <a class="navbar-brand logo" href="{{ route('home') }}">
    <img class="img-fluid" src="{{ asset('') }}front_end/images/autosplash-logo.png" alt=""> </a>
  <p class="mt-3">We combine convenience, quality, and affordability to revolutionize car washing. Our certified technicians use top-grade products and advanced techniques to ensure a streak-free finish every time. </p>
  <div class="form-info mt-3">
    <h4 class="mb-4">Contact Info</h4>
    <div class="contact-link">
      <ul class="contact-info list-unstyled">
        <!-- <li>
          <i class="flaticon flaticon-ip-address"></i>
          <span>Address:</span>
          <p>5th Street, 21st Floor, New York, USA</p>
        </li> -->
        <li>
          <i class="flaticon flaticon-email"></i>
          <span>Email:</span>
          <a href="mailto:support@autosplash.ae">support@autosplash.ae</a>
        </li>
        <li>
          <i class="flaticon flaticon-phone-call"></i>
          <span>Phone:</span>
          <a href="tel:+971544548444">+971 54 454 8444</a>
        </li>
      </ul>
    </div>
  </div>
  <div class="social-icons mt-5">
    <ul class="list-inline">
      <li>
                <a href="https://www.facebook.com/people/AutoSplash/61576474126940/" target="_blank" >
                  <i class="flaticon-facebook-app-symbol"></i>
                </a>
              </li>
              <!--<li class="list-inline-item">-->
              <!--  <a href="#">-->
              <!--    <i class="flaticon-twitter"></i>-->
              <!--  </a>-->
              <!--</li>-->
              <li>
                <a href="https://www.instagram.com/autosplash.ae/" target="_blank">
                  <i class="flaticon-instagram"></i>
                </a>
              </li>
              <li>
                <a target="_blank" href="https://api.whatsapp.com/send?phone=971563338771&text=I%20want%20to%20discuss%20about%20carwash!%20please%20call%20me%20back." aria-label="Whatsapp">
                  <i class="flaticon-whatsapp"></i>
                </a>
              </li>
    </ul>
  </div>
</nav>

<!--header end-->
@yield('content')



<!--footer start-->

<footer class="footer" id="footer">
  <div class="primary-footer">
    <div class="container">
      <div class="row">
        <div class="col-lg-4 col-md-7 pe-lg-8">
          <a class="navbar-brand logo footer-logo" href="{{ route('home') }}">
            <img class="img-fluid" src="{{ asset('') }}front_end/images/autosplash-logo-white.png" alt="">
          </a>
          <p class="mt-4 mb-5">We combine convenience, quality, and affordability to revolutionize car washing. Our certified technicians use top-grade products and advanced techniques. </p>
          <!-- <div class="footer-subscribe">
            <form id="mc-form" class="mc-form subscribe-form">
              <input type="email" value="" name="EMAIL" class="email" id="mc-email" placeholder="Email Address" required="">
              <button type="submit" value="Sign up">
                <i class="bi bi-send-fill"></i>
              </button>
            </form>
          </div> -->
        </div>
        <div class="col-lg-4 col-md-5 mt-6 mt-md-0">
          <h5>Contact Us</h5>
          <ul class="media-icon list-unstyled">
            <!-- <li>
              <i class="flaticon-ip-address"></i>
              <h6>Visit Our Location</h6>
              <p class="mb-0">5th Street, 21st Floor, Dubai, UAE </p>
            </li> -->
            <li>
              <i class="flaticon-email-2"></i>
              <h6>Send Us Email</h6>
              <a href="mailto:support@autosplash.ae">support@autosplash.ae</a>
            </li>
            <li>
              <i class="flaticon-phone-call"></i>
              <h6>For Support Whatsapp</h6>
              <a href="tel:+971563338771">+971 56 333 8771</a>
              <!-- <a href="tel:+971544548444">+971 54 454 8444</a> -->
            </li>
          </ul>
        </div>
        <div class="col-lg-4 col-md-8 mt-6 mt-lg-0">
          <div class="row">
            <div class="col-md-6 footer-menu">
              <h5>Company</h5>
              <ul class="list-unstyled w-100">
                <li>
                  <a href="{{ route('home') }}#aboutUs">About Us</a>
                </li>
                <li>
                  <a href="{{ route('home') }}#howItWorks">How it Works</a>
                </li>
                <!-- <li>
                  <a href="portfolio-masonry.html">Portfolio Masonry</a>
                </li> -->
                <!-- <li>
                  <a href="team.html">Team Member</a>
                </li> -->
                <li>
                  <a href="#footer">Contact Us</a>
                </li>
                <li>
                  <a href="{{route('delete-account')}}">Delete Account</a>
                </li>
              </ul>
            </div>
            <div class="col-md-6 mt-5 mt-md-0 footer-menu">
              <h5>Info Links</h5>
              <ul class="list-unstyled">
                <!-- <li>
                  <a href="https://dx.co.ae/autosplash-html/new/#">Blog</a>
                </li>
                <li>
                  <a href="https://dx.co.ae/autosplash-html/new/error-404.html">Error 404</a>
                </li> -->
                <li>
                  <a href="{{ route('faqs') }}">Faq</a>
                </li>
                <li>
                  <a href="{{ route('privacy-policy')}}">Privacy Policy</a>
                </li>
                <li>
                  <a href="{{route('terms-and-conditions')}}">Terms & Conditions</a>
                </li>
              </ul>
            </div>
          </div>
        </div>
      </div>
    </div>
  </div>
  <div class="secondary-footer">
    <div class="container">
      <div class="copyright">
        <div class="row align-items-center">
          <div class="col-md-6">Copyright 2025 AutoSplash All Rights Reserved. </div>
          <div class="col-md-6 text-md-end mt-3 mt-md-0">
            <ul class="list-inline ps-0 ms-0 footer-social social-icons">
              <li class="list-inline-item">
                <a href="https://www.facebook.com/people/AutoSplash/61576474126940/" target="_blank" >
                  <i class="flaticon-facebook-app-symbol"></i>
                </a>
              </li>
              <!--<li class="list-inline-item">-->
              <!--  <a href="#">-->
              <!--    <i class="flaticon-twitter"></i>-->
              <!--  </a>-->
              <!--</li>-->
              <li class="list-inline-item">
                <a href="https://www.instagram.com/autosplash.ae/" target="_blank">
                  <i class="flaticon-instagram"></i>
                </a>
              </li>
              <li class="list-inline-item">
                <a target="_blank" href="https://api.whatsapp.com/send?phone=971563338771&text=I%20want%20to%20discuss%20about%20carwash!%20please%20call%20me%20back." aria-label="Whatsapp">
                  <i class="flaticon-whatsapp"></i>
                </a>
              </li>
            </ul>
          </div>
        </div>
      </div>
    </div>
  </div>
  <div class="dark-bg ht-bg-move"></div>
</footer>

<!--footer end-->


</div>

<!-- page wrapper end -->


<!--back-to-top start-->

<div class="scroll-top">
  <svg class="scroll-circle svg-content" width="100%" height="100%" viewBox="-1 -1 102 102">
    <path d="M50,1 a49,49 0 0,1 0,98 a49,49 0 0,1 0,-98" />
  </svg>
</div>

<!--back-to-top end-->


 <a class="c-btn-whatsapp" href="https://api.whatsapp.com/send?phone=971563338771&text=I%20want%20to%20discuss%20about%20carwash!%20please%20call%20me%20back." aria-label="Whatsapp">
    <!-- <i class="flaticon-whatsapp" style="color: #fff; font-size: 24px;"></i> -->
    <img src="{{ asset('') }}front_end/images/WhatsApp.svg" width="32" alt="">
  </a>

 
<!-- inject js start -->

<!--== jquery -->
<script src="{{ asset('') }}front_end/js/jquery.min.js"></script> 

<!--== bootstrap -->
<script src="{{ asset('') }}front_end/js/bootstrap.bundle.min.js"></script>

<!--== jquery-appear -->
<script src="{{ asset('') }}front_end/js/jquery-appear.js"></script> 

<!--== magnific-popup --> 
<script src="{{ asset('') }}front_end/js/jquery.magnific-popup.min.js"></script>

<!--== isotope --> 
<script src="{{ asset('') }}front_end/js/isotope.pkgd.min.js"></script>

<!--== counter -->
<script src="{{ asset('') }}front_end/js/odometer.min.js"></script>

<!--== countdown -->
<script src="{{ asset('') }}front_end/js/jquery.countdown.min.js"></script> 

<!--== gsap -->
<script src="{{ asset('') }}front_end/js/gsap.min.js"></script>

<!--== scrolltrigger -->
<script src="{{ asset('') }}front_end/js/scrolltrigger.min.js"></script>

<!--== gsap-animation -->
<script src="{{ asset('') }}front_end/js/gsap-animation.js"></script>

<!--== particles -->
<script src="{{ asset('') }}front_end/js/particles.js"></script>

<!--== swiper -->
<script src="{{ asset('') }}front_end/js/swiper-bundle.min.js"></script> 

<!--== swiper-init -->
<script src="{{ asset('') }}front_end/js/softx-swiper-init.js"></script> 

<!--== sticksy -->
<script src="{{ asset('') }}front_end/js/sticksy.min.js"></script>
<script src="https://cdn.jsdelivr.net/npm/intl-tel-input@25.12.2/build/js/intlTelInput.min.js"></script>
<script>
        // const input = document.querySelector("#mobileNumber");
        // const iti = window.intlTelInput(input, {
        //   utilsScript: "https://cdnjs.cloudflare.com/ajax/libs/intl-tel-input/17.0.8/js/utils.js",
        //   separateDialCode: true, // shows country dial code separately
        //   initialCountry: "ae", // tries to detect user's country
        //   geoIpLookup: function(callback) {
        //     fetch("https://ipapi.co/json")
        //       .then(res => res.json())
        //       .then(data => callback(data.country_code))
        //       .catch(() => callback("us"));
        //   }
        // });
   

</script>
<script>
document.addEventListener("DOMContentLoaded", function() {
    const inputs = ["#mobileNumber", "#mobileNumberchange"];

    inputs.forEach(selector => {
        const input = document.querySelector(selector);
        if (input) {
            const iti = window.intlTelInput(input, {
                utilsScript: "https://cdnjs.cloudflare.com/ajax/libs/intl-tel-input/17.0.8/js/utils.js",
                separateDialCode: true,
                initialCountry: "ae",
                geoIpLookup: function(callback) {
                    fetch("https://ipapi.co/json")
                        .then(res => res.json())
                        .then(data => callback(data.country_code))
                        .catch(() => callback("us"));
                }
            });

            // Preselect user’s dial code if available
            const userDial = input.dataset.dial;
            if (userDial) {
                const countryData = iti.getSelectedCountryData();
                if (countryData.dialCode !== userDial) {
                    const country = iti.getCountryData().find(c => c.dialCode === userDial);
                    if (country) iti.setCountry(country.iso2);
                }
            }
        }
    });
});
</script>






<!--== theme-script -->

<script src="{{ asset('') }}front_end/js/theme-script.js"></script>

<script>
  document.addEventListener('DOMContentLoaded', function() {
  const navLinks = document.querySelectorAll('.nav-link');
  const sections = document.querySelectorAll('section');

  function updateActiveLink() {
    let fromTop = window.scrollY + 200; // Added more offset for fixed nav
    
    sections.forEach(section => {
      const sectionTop = section.offsetTop;
      const sectionHeight = section.offsetHeight;
      const sectionId = section.getAttribute('id');
      
      if (fromTop >= sectionTop && fromTop < sectionTop + sectionHeight) {
        navLinks.forEach(link => {
          link.classList.remove('active');
          if (link.getAttribute('href') === `#${sectionId}`) {
            link.classList.add('active');
          }
        });
      }
    });
  }

  navLinks.forEach(link => {
    link.addEventListener('click', function(e) {
      e.preventDefault();
      const targetId = this.getAttribute('href');
      const targetSection = document.querySelector(targetId);
      
      if (targetSection) {
        // Remove active from all links first
        navLinks.forEach(link => link.classList.remove('active'));
        // Add to clicked link
        this.classList.add('active');
        
        // Calculate scroll position accounting for fixed header
        const headerHeight = document.querySelector('nav').offsetHeight;
        const targetPosition = targetSection.offsetTop - headerHeight;
        
        window.scrollTo({
          top: targetPosition,
          behavior: 'smooth'
        });
        
        // Update URL
        history.pushState(null, null, targetId);
      }
    });
  });

  // Run on initial load
  updateActiveLink();
  
  // Add scroll event listener with debounce for performance
  let isScrolling;
  window.addEventListener('scroll', function() {
    window.clearTimeout(isScrolling);
    isScrolling = setTimeout(updateActiveLink, 100);
  }, false);
});
</script>
<!-- inject js end -->
 <!-- <script>
  document.querySelector('.download-hv-btn').addEventListener('mouseenter', function() {
    document.querySelector('.download-popup-wrap').style.display = 'block';
  });

  // Hide when mouse leaves both elements
  const btn = document.querySelector('.download-hv-btn');
  const popup = document.querySelector('.download-popup-wrap');

  [btn, popup].forEach(el => {
    el.addEventListener('mouseleave', function() {
      // Small timeout to allow for moving between elements
      setTimeout(() => {
        if (!btn.matches(':hover') && !popup.matches(':hover')) {
          popup.style.display = 'none';
        }
      }, 100);
    });
  });
</script> -->

<script>
$(document).ready(function () {
  

  // ---------- 2️⃣ Send Login OTP ----------
  $("#loginButton").click(function () {
    const $btn = $(this);
    const phone = $("#mobileNumber").val().trim();
    const dialCode = iti.getSelectedCountryData().dialCode;
    $("#mobileNumberError").text("");
    if (!phone) {
      $("#mobileNumberError").text("The phone number is required.");
      return;
    }

    $btn.prop("disabled", true).find("span").text("Please wait...");

    $.ajax({
      url: "{{ route('sendLoginOtp') }}",
      method: "POST",
      data: {
        _token: "{{ csrf_token() }}",
        dial_code: dialCode,
        phone: phone,
      },
      success: function (res) {
        if (res.status === "user_exists") {
          $("#loginModal").modal("hide");
          $("#otpModal").modal("show");
          $("#otpModal .mobno").text("+" + dialCode + " " + phone);
          $("#otpModal").data({
            dial_code: dialCode,
            phone: phone,
            type: "login",
          });
        } else if (res.status === "user_not_found") {
          $("#loginModal").modal("hide");
          $("#createProfileModal").modal("show");
          $("#createProfileModal").data({
            dial_code: dialCode,
            phone: phone,
          });
        } else {
          //alert(res.message || "Unexpected response");
           $btn.prop("disabled", true).find("span").text("Please wait...");
        }
      },
      error: function (xhr) {
        //alert("Something went wrong. Try again.");
         $("#mobileNumberError").text("Something went wrong. Try again.");
      },
      complete: function () {
        $btn.prop("disabled", false).find("span").text("Continue");
      },
    });
  });

  // ---------- 3️⃣ OTP Submit ----------
  $("#otpSubmitBtn").click(function () {
    let otp = "";
    $("#otpModal input[type='text']").each(function () {
      otp += $(this).val();
    });

    const dialCode = $("#otpModal").data("dial_code");
    const phone = $("#otpModal").data("phone");
    const type = $("#otpModal").data("type");
    const url =
      type === "register"
        ? "{{ route('confirmRegisterOtp') }}"
        : "{{ route('confirmLoginOtp') }}";

    if (otp.length !== 4) {
      alert("Please enter the 4-digit OTP");
      return;
    }

    $.ajax({
      url: url,
      method: "POST",
      data: {
        _token: "{{ csrf_token() }}",
        dial_code: dialCode,
        phone: phone,
        otp: otp,
      },
      success: function (res) {
        if (res.status === "success") {
          window.location.href = res.redirect_url || "{{ route('userdashboard') }}";
        } else {
          alert(res.message || "Invalid OTP");
        }
      },
      error: function () {
        alert("Failed to verify OTP");
      },
    });
  });

  // ---------- 4️⃣ Create Profile ----------
 $("#createProfileBtn").click(function (e) {
  
  e.preventDefault();

  // Clear previous errors
  $("#firstNameError, #lastNameError, #emailAddressError, #profilePicError").text("");

  const fname = $("#firstName").val().trim();
  const lname = $("#lastName").val().trim();
  const email = $("#emailAddress").val().trim();
  const fileInput = $("#profilePic")[0];
  const dialCode = $("#createProfileModal").data("dial_code");
  const phone = $("#createProfileModal").data("phone");

  let hasError = false;

  if (!fname) {
    $("#firstNameError").text("The first name is required.");
    hasError = true;
  }
  if (!lname) {
    $("#lastNameError").text("The last name is required.");
    hasError = true;
  }
  if (!email) {
    $("#emailAddressError").text("The email address is required.");
    hasError = true;
  }

  
  if (!fileInput || !fileInput.files[0]) {
    $("#profilePicError").text("Please upload a profile picture.");
    hasError = true;
  }

  if (hasError) return;

  const formData = new FormData();
  formData.append("_token", "{{ csrf_token() }}");
  formData.append("first_name", fname);
  formData.append("last_name", lname);
  formData.append("email", email);
  formData.append("dial_code", dialCode);
  formData.append("phone", phone);

  if (fileInput && fileInput.files[0]) {
    formData.append("profile_image", fileInput.files[0]);
  }

  const $btn = $(this);
  $btn.prop("disabled", true).find("span").text("Please wait...");
  
  $.ajax({
    url: "{{ route('sendRegisterOtp') }}",
    method: "POST",
    data: formData,
    contentType: false,
    processData: false,
    success: function (res) {
      if (res.status === "otp_sent") {
        $("#createProfileModal").modal("hide");
        $("#otpModal").modal("show");
        $("#otpModal .mobno").text("+" + dialCode + " " + phone);
        $("#otpModal").data({ dial_code: dialCode, phone: phone, type: "register" });

       
      } else if (res.errors) {
        // Show backend validation errors under fields
        if (res.errors.first_name) $("#firstNameError").text(res.errors.first_name[0]);
        if (res.errors.last_name) $("#lastNameError").text(res.errors.last_name[0]);
        if (res.errors.email) $("#emailAddressError").text(res.errors.email[0]);
        if (res.errors.profile_image) $("#profilePicError").text(res.errors.profile_image[0]);
      } else {
        Swal.fire({
          icon: "error",
          title: "Oops!",
          text: res.message || "Something went wrong.",
          confirmButtonColor: "#004080",
        });
      }
    },
    error: function () {
      Swal.fire({
        icon: "error",
        title: "Error",
        text: "Error sending OTP. Try again.",
        confirmButtonColor: "#004080",
      });
    },
    complete: function () {
      $btn.prop("disabled", false).find("span").text("Create Profile");
    },
  });
});


  // ---------- 5️⃣ Profile Picture Preview ----------
  $("#profilePic").on("change", function (e) {
    //const file = e.target.files[0];
     const file = e.target.files[0];
    if (file) {
        const reader = new FileReader();
        reader.onload = function (evt) {
            $("#profilePreview").attr("src", evt.target.result).show();
            $(".placeholder-icon").hide(); // hide your SVG placeholder
        };
        reader.readAsDataURL(file);
    }
  });
});
</script>



<script>
$(document).ready(function () {


    // Handle form submit via AJAX
    $('.form-edit-account').on('submit', function (e) {
      
        e.preventDefault();

        var $form = $(this);
        var $btn = $form.find('button[type="submit"]'); // use only button
        var formData = new FormData(this);

        formData.append('_token', $('meta[name="csrf-token"]').attr('content'));

        $btn.prop('disabled', true).text('Loading...');

        // Clear previous errors
        $form.find('.mb-3').removeClass('has-error');
        $form.find('.error-message').remove();

        $.ajax({
            url: "{{ route('update-profile') }}",
            type: 'POST',
            data: formData,
            processData: false,
            contentType: false,
            success: function (response) {
                if (response.status === 'success') {
                    Swal.fire({
                      icon: 'success',
                      title: 'Profile Updated!',
                      text: response.message,
                      timer: 3000,
                      showConfirmButton: false,
                      toast: true,
                      position: 'top-end',
                      background: '#0b1e39', // deep dark blue
                      color: '#ffffff', // white text
                      iconColor: '#4cd964', // smooth green success tone
                      customClass: {
                          popup: 'animated fadeInDown', // optional for smooth animation
                      },
                      showClass: {
                          popup: 'animate__animated animate__fadeInDown'
                      },
                      hideClass: {
                          popup: 'animate__animated animate__fadeOutUp'
                      }
                  });


                    setTimeout(function () {
                        window.location.href = response.redirect_url;
                    }, 3000);
                }
            },
            error: function (response) {
                var errors = response.responseJSON.errors || {};
                $.each(errors, function (key, value) {
                    var field = $form.find('[name="' + key + '"]');
                    field.closest('.mb-3').addClass('has-error');
                    field.after('<div class="error-message text-danger">' + value[0] + '</div>');
                });
            },
            complete: function () {
                $btn.prop('disabled', false).text('Save Changes');
            }
        });
    });

    // Handle image preview
    $('.custom-img-upload').on('change', function () {
        var input = this;
        var $preview = $(this).closest('.custom-profile-pic').find('.img-preview');

        if (input.files && input.files[0]) {
            var reader = new FileReader();
            reader.onload = function (e) {
                $preview.attr('src', e.target.result).show();
            }
            reader.readAsDataURL(input.files[0]);
        }
    });

});
</script>


<script>
$(document).ready(function () {

  // Submit phone number form
  $('.change-phone-edit-account').on('submit', function (e) {
    e.preventDefault();

    const $form = $(this);
    const $btn = $form.find('button[type="submit"]');
    const form = $form[0];
    const formData = new FormData(form);
    formData.append('_token', $('meta[name="csrf-token"]').attr('content'));

    // Get selected dial code and phone from intlTelInput
    const input = document.querySelector('#mobileNumberchange');
    const iti = input.iti;

    if (!iti) {
      Swal.fire({
        icon: 'error',
        title: 'Error!',
        text: 'Phone input not initialized properly.',
        background: '#0d1b48',
        color: '#fff',
      });
      return;
    }

    const dialCode = iti.getSelectedCountryData().dialCode;
    const fullNumber = iti.getNumber(); // e.g. +971500123456
    const phoneNumber = $("#mobileNumberchange").val().trim();// remove dial code part


    // Append to form data
    formData.set('dial_code', dialCode);
    formData.set('phone', phoneNumber);

    $btn.prop('disabled', true).html('<span>Loading...</span>');

    $.ajax({
      url: "{{ route('request-phone-change') }}",
      type: 'POST',
      data: formData,
      processData: false,
      contentType: false,
      success: function (response) {
        if (response.status === 'otp_sent') {
           $("#otpModalchange").modal("show");
           $("#otpModalchange .mobno").text("+" + dialCode + " " + phoneNumber);
           $("#otpModalchange").data({ dial_code: dialCode, phone: phoneNumber, type: "register" });

        } else if (response.status === 'same') {
          Swal.fire({
            icon: 'info',
            title: 'Same Mobile Number',
            text: response.message,
            timer: 3000,
            background: '#0d1b48',
            color: '#fff',
            showConfirmButton: false,
            toast: true,
            position: 'top-end'
          });
          setTimeout(() => location.reload(), 3000);
        }
      },
      error: function (response) {
        const errors = response.responseJSON.errors || {};
        $form.find('.error-message').remove();

        $.each(errors, function (key, value) {
          const field = $form.find('[name="' + key + '"]');
          field.after('<div class="error-message text-danger">' + value[0] + '</div>');
        });
      },
      complete: function () {
        $btn.prop('disabled', false).html('<span>Submit</span>');
      }
    });
  });

  // Verify OTP
  $('#btnVerifyOtp').on('click', function () {
   
    let otp = "";
    $("#otpModalchange input[type='text']").each(function () {
      otp += $(this).val();
    });

    if (otp.length !== 4) {
      $('.otp_error').text('Please enter a valid 4-digit OTP');
      return;
    }

    $.ajax({
      url: "{{ route('verify-phone-otp') }}",
      type: "POST",
      data: {
        _token: $('meta[name="csrf-token"]').attr('content'),
        otp: otp,
        dial_code: $('#otpModalchange').data('dial_code'),
        phone: $('#otpModalchange').data('phone')
      },
      success: function (response) {
        if (response.status === 'success') {
          $('#otpModalchange').modal('hide');
         
           Swal.fire({
              icon: 'success',
              title: 'Phone Verified!',
              text: response.message,
              timer: 3000,
              showConfirmButton: false,
              toast: true,
              position: 'top-end',
              background: '#0b1e39', // deep dark blue
              color: '#ffffff', // white text
              iconColor: '#4cd964', // smooth green success tone
              customClass: {
                  popup: 'animated fadeInDown', // optional for smooth animation
              },
              showClass: {
                  popup: 'animate__animated animate__fadeInDown'
              },
              hideClass: {
                  popup: 'animate__animated animate__fadeOutUp'
              }
          });
          setTimeout(() => location.reload(), 3000);
        } else if (response.status === 'error') {
          $('.otp_error').text(response.message);
        }
      }
    });
  });

});
</script>


</body>

</html>