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
                   <form method="POST" class="form-login" id="deleteForm" action="">
    @csrf
    <div class="row">
        <div class="col-md-12 text-center mb-2">
            <h3 class="mb-0 text-black">Delete Account</h3>
        </div>

        <div class="col-12 mb-3">
            <label for="name" class="">Name</label>
            <input type="text" class="form-control" name="name" id="name" required>
        </div>

        <div class="col-12 mb-3">
            <label for="email" class="">Email</label>
            <input type="email" class="form-control" name="email" id="email" required>
        </div>

        <div class="col-12 mb-3">
            <label for="phone" class="">Phone Number</label>
            <input type="tel" class="form-control" name="phone" id="phone" required>
        </div>

        <div class="col-12 mb-3">
            <label for="message" class="">Message</label>
            <textarea class="form-control" name="message" id="message" rows="4" style="border-radius: 20px" required></textarea>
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
<script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>
<script>
document.getElementById('submitBtn').addEventListener('click', function() {
    const name = document.getElementById('name').value.trim();
    const email = document.getElementById('email').value.trim();
    const phone = document.getElementById('phone').value.trim();
    const message = document.getElementById('message').value.trim();

    if (!name || !email || !phone || !message) {
        Swal.fire({
            icon: 'warning',
            title: 'All fields are required!',
            text: 'Please fill out the form completely.',
            confirmButtonColor: '#3580B4'
        });
        return;
    }

    // Send the form (you can use AJAX or regular POST if action is defined)
    // Example with regular POST:
   // document.getElementById('deleteForm').submit();

    // Or show confirmation only (for demo)
    
    Swal.fire({
        icon: 'success',
        title: 'Request Submitted',
        text: 'Your account deletion request has been sent.',
        confirmButtonColor: '#3580B4'
    });
    return;
    
});
</script>
@stop
