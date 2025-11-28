@extends('front_end.template.layout')
@section('header')
   
@stop

@section('content')

<section class="dark-bg">
    <div class="container">
        <div class="row justify-content-center mt-4 mt-lg-5">
            <div class="col-lg-8 text-center">
                <h1 class="text-white mb-0">Delete Account</h1>
            </div>
        </div>
    </div>
</section>

<section>
    <div class="container">
        <div class="row justify-content-center">
            <div class="col-10 col-md-8 col-lg-7">
                <div class="login-form white-bg p-5 rounded box-shadow">
                    <form method="POST" class="form-login" action="">
                        <div class="row">
                            <div class="col-md-12 text-center mb-2">
                                
                                <h3 class="mb-0 text-black">Delete Account</h3>
                            </div>
                            
                            <div class="message-box col-md-12" id="messageBox">
                                Please fill in all fields
                            </div>
                            
                            <div class="col-12 mb-3">
                                <label for="inputEmail" class="">Name</label>
                                <input type="text" class="form-control " name="" id="name" value="" required autofocus>
                            </div>
                            <div class="col-12 mb-3">
                                <label for="inputEmail" class="">Email</label>
                                <input id="email" type="email" class="form-control " name="email"   value="" required>
                            </div>
                            <div class="col-12 mb-3">
                                <label for="inputEmail" class="">Phone Number</label>
                                <input type="number" class="form-control" id="phone" name="" value="" required>
                            </div>
                            <div class="col-12 mb-3">
                                <label for="inputEmail" class="">Message</label>
                                <textarea class="form-control " rows="4" cols="50" style="border-radius: 20px"></textarea>
                            </div>
                            <div class="col-12">
                                <button type="button" id="submitBtn" class="themeht-btn primary-btn w-100">Delete Account</button>
                            </div>
                
                        </div>
                    </form>
                </div>
            </div>
            
        </div>
    </div>
</section>
@stop

@section('script')
@stop