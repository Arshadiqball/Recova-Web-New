@extends('front_end.template.layout')
@section('header')
   
@stop

@section('content')

<section class="dark-bg pb-3">
    <div class="container">
        <div class="row justify-content-center mt-4 mt-lg-5">
            <div class="col-lg-8 text-center">
                <h1 class="text-white mb-0 fs-1">Book a Carwash</h1>
            </div>
        </div>
    </div>
</section>



<!-- Service Details Modal -->
<div class="modal fade login-modal" id="serviceDetailsModal" tabindex="-1" aria-labelledby="serviceDetailsModalLabel" aria-hidden="true">
  <div class="modal-dialog modal-dialog-centered">
    <div class="modal-content">
      <div class="modal-header">
        <h1 class="modal-title fs-5" id="loginModalLabel">Service Details</h1>
        <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
      </div>
      <div class="modal-body">

        <div class="service-detals-wrap">
          <div class="item-box d-flex justify-content-between align-items-center mb-4">
          
            <img class="serv-icon" src="{{ asset('') }}front_end/images/1504548087853680.png" alt="">
            <div class="vehicle-detail ms-3">
              <h6 class="mb-1 fw-bold">Exterior Wash</h6>
              <p class="mb-0 d-flex align-items-center prime-color"><img class="currancy me-1" src="{{ asset('') }}front_end/images/UAE_Dirham01_Symbol_450806.svg" alt=""> 75.00</p>
            </div>
          </div>
          
          <div class="item-box">
            <h6 class="fw-bold prime-color mt-3">Description</h6>
            <ul class="ps-4 mb-3">
              <li>Exterior wash and dry</li>
              <li>Interior wash and vacuum</li>
              <li>Pressure wash</li>
              <li>Waxing body and tires</li>
            </ul>
            <p class="mb-4">Approx. Duration (1.5 hour)</p>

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
<!-- // Service Details Modal -->



<section class="pt-5 pb-2">
    <div class="container">
        <div class="row justify-content-center">
            <div class="col-12">

              <div class="booking-wrap">
                <div class="vehicles-saved">
                    
                    <div class="swiper saved-vehicles-swiper">
                      <div class="swiper-wrapper">
                        <div class="swiper-slide">
                        <div class="item-box d-flex justify-content-lg-center align-items-center px-3">
                    
                          <img class="icon-logo" src="https://upload.wikimedia.org/wikipedia/commons/thumb/4/44/BMW.svg/2048px-BMW.svg.png"
                            alt="">
                          <div class="vehicle-detail ms-3">
                            <h5 class="mb-0 fw-bold">BMW</h5>
                            <p class="mb-0 d-flex align-items-center">X9 | 2024 | <span style="background: red;"
                                class="color-vehicle"></span> Red</p>
                          </div>
                        </div>
                        </div>
                        <div class="swiper-slide">
                        <div class="item-box d-flex justify-content-lg-center align-items-center px-3">
                          <img class="icon-logo" src="https://upload.wikimedia.org/wikipedia/commons/thumb/4/44/BMW.svg/2048px-BMW.svg.png"
                            alt="">
                          <div class="vehicle-detail ms-3">
                            <h5 class="mb-0 fw-bold">BMW</h5>
                            <p class="mb-0 d-flex align-items-center">X9 | 2024 | <span style="background: red;"
                                class="color-vehicle"></span> Red</p>
                          </div>
                          </div>
                        </div>
                      </div>
                      
                      <div class="swiper-button-next">
                        <svg width="24" height="24" viewBox="0 0 24 24" fill="none" xmlns="http://www.w3.org/2000/svg">
                        <path d="M9 22H15C20 22 22 20 22 15V9C22 4 20 2 15 2H9C4 2 2 4 2 9V15C2 20 4 22 9 22Z" stroke="#2290E9" stroke-width="1.5" stroke-linecap="round" stroke-linejoin="round"/>
                        <path opacity="0.4" d="M10.74 15.53L14.26 12L10.74 8.46997" stroke="#2290E9" stroke-width="1.5" stroke-linecap="round" stroke-linejoin="round"/>
                        </svg>
                      </div>
                      <div class="swiper-button-prev">
                        <svg width="24" height="24" viewBox="0 0 24 24" fill="none" xmlns="http://www.w3.org/2000/svg">
                        <path d="M15 22H9C4 22 2 20 2 15V9C2 4 4 2 9 2H15C20 2 22 4 22 9V15C22 20 20 22 15 22Z" stroke="#2290E9" stroke-width="1.5" stroke-linecap="round" stroke-linejoin="round"/>
                        <path opacity="0.4" d="M13.26 15.53L9.74001 12L13.26 8.46997" stroke="#2290E9" stroke-width="1.5" stroke-linecap="round" stroke-linejoin="round"/>
                        </svg>

                      </div>
                      
                    </div>
                    
                  </div>
                </div>

                <div class="booking-form mt-5">
                  <h4 class="text-center fw-bold">Choose Services</h4>
                  <form>
                    <!-- Swiper -->
                    <div class="swiper mySwiper">
                      <div class="swiper-wrapper">
                        <div class="swiper-slide">
                            <div class="item-box">
                              <label class="checkbox-container">
                                <input type="radio" name="servetype">
                                <span class="checkmark"></span>
                              </label>
                              <a href="#" data-bs-toggle="modal" data-bs-target="#serviceDetailsModal" class="info-link"><img src="{{ asset('') }}front_end/images/info-icon-652310.svg" alt=""></a>
                              <img class="serv-icon" src="{{ asset('') }}front_end/images/1504548087853680.png" alt="">
                              <p class="name-service">Exterior Wash</p>
                            </div>
                        </div>
                        <div class="swiper-slide">
                          
                            <div class="item-box">
                              <label class="checkbox-container">
                                <input type="radio" name="servetype">
                                <span class="checkmark"></span>
                              </label>
                              <a href="#" data-bs-toggle="modal" data-bs-target="#serviceDetailsModal" class="info-link"><img src="{{ asset('') }}front_end/images/info-icon-652310.svg" alt=""></a>
                              <img class="serv-icon" src="{{ asset('') }}front_end/images/1504548087853680.png" alt="">
                              <p class="name-service">Exterior Wash</p>
                            </div>
                        </div>
                        <div class="swiper-slide">
                          
                            <div class="item-box">
                              <label class="checkbox-container">
                                <input type="radio" name="servetype">
                                <span class="checkmark"></span>
                              </label>
                              <a href="#" data-bs-toggle="modal" data-bs-target="#serviceDetailsModal" class="info-link"><img src="{{ asset('') }}front_end/images/info-icon-652310.svg" alt=""></a>
                              <img class="serv-icon" src="{{ asset('') }}front_end/images/1504548087853680.png" alt="">
                              <p class="name-service">Exterior Wash</p>
                            </div>
                        </div>
                        <div class="swiper-slide">
                          
                            <div class="item-box">
                              <label class="checkbox-container">
                                <input type="radio" name="servetype">
                                <span class="checkmark"></span>
                              </label>
                              <a href="#" data-bs-toggle="modal" data-bs-target="#serviceDetailsModal" class="info-link"><img src="{{ asset('') }}front_end/images/info-icon-652310.svg" alt=""></a>
                              <img class="serv-icon" src="{{ asset('') }}front_end/images/1504548087853680.png" alt="">
                              <p class="name-service">Exterior Wash</p>
                            </div>
                        </div>
                        <div class="swiper-slide">
                          
                            <div class="item-box">
                              <label class="checkbox-container">
                                <input type="radio" name="servetype">
                                <span class="checkmark"></span>
                              </label>
                              <a href="#" data-bs-toggle="modal" data-bs-target="#serviceDetailsModal" class="info-link"><img src="{{ asset('') }}front_end/images/info-icon-652310.svg" alt=""></a>
                              <img class="serv-icon" src="{{ asset('') }}front_end/images/1504548087853680.png" alt="">
                              <p class="name-service">Exterior Wash</p>
                            </div>
                        </div>
                        <div class="swiper-slide">
                          
                            <div class="item-box">
                              <label class="checkbox-container">
                                <input type="radio" name="servetype">
                                <span class="checkmark"></span>
                              </label>
                              <a href="#" data-bs-toggle="modal" data-bs-target="#serviceDetailsModal" class="info-link"><img src="{{ asset('') }}front_end/images/info-icon-652310.svg" alt=""></a>
                              <img class="serv-icon" src="{{ asset('') }}front_end/images/1504548087853680.png" alt="">
                              <p class="name-service">Exterior Wash</p>
                            </div>
                        </div>
                        <div class="swiper-slide">
                          
                            <div class="item-box">
                              <label class="checkbox-container">
                                <input type="radio" name="servetype">
                                <span class="checkmark"></span>
                              </label>
                              <a href="#" data-bs-toggle="modal" data-bs-target="#serviceDetailsModal" class="info-link"><img src="{{ asset('') }}front_end/images/info-icon-652310.svg" alt=""></a>
                              <img class="serv-icon" src="{{ asset('') }}front_end/images/1504548087853680.png" alt="">
                              <p class="name-service">Exterior Wash</p>
                            </div>
                        </div>
                      </div>
                      <div class="swiper-pagination"></div>
                    </div>
                      <div class="row justify-content-center">
                        <div class="col-lg-4 col-md-6">
                              <a href="#" data-bs-toggle="modal" data-bs-target="#loginModal" class="themeht-btn primary-btn w-100  round-shape text-center">
                                <span>Continue</span>
                              </a>
                        </div>
                      </div>
                  </form>
                </div>

              </div>




            </div>
        </div>
    </div>
</section>

@stop

@section('script')
@stop