@extends('admin.template.layout')

@section('content')
@if(!empty($datamain->vendordatils))
@php
// $vendor = $datamain->vendordatils;
$bankdata = $datamain->bankdetails;
@endphp
@endif
<link href="{{ asset('') }}admin-assets/jquery.timepicker.min.css" rel="stylesheet" type="text/css" />
<div class="mb-5">
    <style>
    #parsley-id-15,
    #parsley-id-23 {
        bottom: auto;
    }

    #parsley-id-33 {
        bottom: -10px
    }

    .parsley-errors-list>.parsley-pattern {
        margin-top: 10px;
    }
    </style>
    <form method="post" id="admin-form" action="{{ url('admin/technician/time_slote_save') }}" enctype="multipart/form-data"
        data-parsley-validate="true">
        <input type="hidden" name="user_id" value="{{ $user_id}}">
        @csrf()
        <div class="">
            
            <div class="card mb-2">
            <div class="card-body">
            <div class="row" id="datarowstime">
                    @if(!empty($datamain) && count($datamain) > 0)
                    @foreach($datamain as $key=>$value_main)
                    <div class="row col-md-12">
                    <div class="col-4 mb-4 form-group">
                    @if($key == 0) <label>Day<b class="text-danger">*</b></label>@endif
                         <select name="day[]" class="form-control timeslotselect" required
                            data-parsley-required-message="Time slot required">
                            <option value="">Select</option>
                           <option value="Sunday" {{!empty($value_main->day) && $value_main->day == "Sunday" ? 'selected' : null;}}>Sunday</option>
                           <option value="Monday" {{!empty($value_main->day) && $value_main->day == "Monday" ? 'selected' : null;}}>Monday</option>
                           <option value="Tuesday" {{!empty($value_main->day) && $value_main->day == "Tuesday" ? 'selected' : null;}}>Tuesday</option>
                           <option value="Wednesday" {{!empty($value_main->day) && $value_main->day == "Wednesday" ? 'selected' : null;}}>Wednesday</option>
                           <option value="Thursday" {{!empty($value_main->day) && $value_main->day == "Thursday" ? 'selected' : null;}}>Thursday</option>
                           <option value="Friday" {{!empty($value_main->day) && $value_main->day == "Friday" ? 'selected' : null;}}>Friday</option>
                           <option value="Saturday" {{!empty($value_main->day) && $value_main->day == "Saturday" ? 'selected' : null;}}>Saturday</option>
                          
                            </select>
                    </div>
                    <div class="col-4 mb-4 form-group">
                    @if($key == 0) <label>Time slot<b class="text-danger">*</b></label>@endif
                         <select name="time_slot[]" class="form-control timeslotselect" required
                            data-parsley-required-message="Time slot required">
                            <option value="">Select</option>
                           @foreach($timeslote as $value)
                           <option value="{{$value->id}}" {{!empty($value_main->time_slote_master) && $value_main->time_slote_master == $value->id ? 'selected' : null;}}>{{$value->time_slote}}</option>
                           @endforeach
                            </select>
                    </div>

                  {{--<div class="col-4 mb-4 form-group">
                    @if($key == 0)<label>Time End<b class="text-danger">*</b></label>@endif
                         <input type="text" name="time_slote_end[]" value="{{$value->time_slote_end}}" class="form-control time" required
                            data-parsley-required-message="Time required" placeholder="Time end">
                    </div> --}}



                    <div class="col-lg-2 form-group mb-4 text-right">
                     
                       <button type="button" class="btn-custom @if($key == 0) addtime @else removetime @endif"> @if($key == 0) Add More @else <i class="flaticon-delete"></i> @endif</button>

                    </div>
                   </div>



                    @endforeach
                    @else

                    <div class="col-4 mb-4 form-group">
                   <label>Day<b class="text-danger">*</b></label>
                         <select name="day[]" class="form-control timeslotselect" required
                            data-parsley-required-message="Day name required">
                           <option value="">Select</option>
                           <option value="Sunday">Sunday</option>
                           <option value="Monday">Monday</option>
                           <option value="Tuesday">Tuesday</option>
                           <option value="Wednesday">Wednesday</option>
                           <option value="Thursday">Thursday</option>
                           <option value="Friday">Friday</option>
                           <option value="Saturday">Saturday</option>
                            </select>
                    </div>

                   <div class="col-4 mb-4 form-group">
                        <label>Time Start<b class="text-danger">*</b></label>
                        <select name="time_slot[]" class="form-control timeslotselect" required
                            data-parsley-required-message="Time slot required" data-parsley-validate="noDuplicates">
                            <option value="">Select</option>
                           @foreach($timeslote as $value)
                           <option value="{{$value->id}}" >{{$value->time_slote}}</option>
                           @endforeach
                            </select>
                    </div>
                    {{-- <div class="col-4 mb-4 form-group">
                        <label>Time End<b class="text-danger">*</b></label>
                         <input type="text" name="time_slote_end[]" value="" class="form-control time" required
                            data-parsley-required-message="Time required" placeholder="Time">
                    </div>--}}

                    <div class="col-lg-2 form-group mb-4 text-right">

                       <button type="button" class="btn-custom addtime"> Add More</button>

                    </div>
                    @endif

                    </div>
                    <hr>
                <div class="row ">
                    <div class="col-sm-4 col-xs-12 other_docs m-3" id="certificate_product_registration_div">
                        <div class="form-group">
                            <button type="submit" class="btn btn-primary">Submit</button>
                        </div>
                    </div>
                </div>
                </div>
            </div>
        </div>
</div>
</form>
</div>
@stop

@section('script')
<script src="//jonthornton.github.io/jquery-timepicker/jquery.timepicker.js"></script>
<script>
    $('.time').timepicker({timeFormat:'h:i A'});
App.initFormView();
$('body').off('submit', '#admin-form');
$('body').on('submit', '#admin-form', function(e) {
    e.preventDefault();
    $(".invalid-feedback").remove();
    var $form = $(this);
    var formData = new FormData(this);

    App.loading(true);
    $form.find('button[type="submit"]')
        .text('Saving')
        .attr('disabled', true);

    $.ajax({
        type: "POST",
        enctype: 'multipart/form-data',
        url: $form.attr('action'),
        data: formData,
        processData: false,
        contentType: false,
        cache: false,
        dataType: 'json',
        timeout: 600000,
        success: function(res) {
            App.loading(false);

            if (res['status'] == 0) {
                if (typeof res['errors'] !== 'undefined') {
                    var error_def = $.Deferred();
                    var error_index = 0;
                    jQuery.each(res['errors'], function(e_field, e_message) {
                        if (e_message != '') {
                            $('[name="' + e_field + '"]').eq(0).addClass('is-invalid');
                            $('<div class="invalid-feedback">' + e_message + '</div>')
                                .insertAfter($('[name="' + e_field + '"]').eq(0));
                            if (error_index == 0) {
                                error_def.resolve();
                            }
                            error_index++;
                        }
                    });
                    error_def.done(function() {
                        var error = $form.find('.is-invalid').eq(0);
                        $('html, body').animate({
                            scrollTop: (error.offset().top - 100),
                        }, 500);
                    });
                } else {
                    var m = res['message'];
                    App.alert(m, 'Oops!');
                }
            } else {
                App.alert(res['message']);
                setTimeout(function() {
                    window.location.reload();
                }, 1500);
            }

            $form.find('button[type="submit"]')
                .text('Save')
                .attr('disabled', false);
        },
        error: function(e) {
            App.loading(false);
            $form.find('button[type="submit"]')
                .text('Save')
                .attr('disabled', false);
            App.alert(e.responseText, 'Oops!');
        }
    });
});

function password_show_hide() {
    var x = document.getElementById("password");
    var show_eye = document.getElementById("show_eye");
    var hide_eye = document.getElementById("hide_eye");
    hide_eye.classList.remove("d-none");
    if (x.type === "password") {
        x.type = "text";
        show_eye.style.display = "none";
        hide_eye.style.display = "block";
    } else {
        x.type = "password";
        show_eye.style.display = "block";
        hide_eye.style.display = "none";
    }
}

function password_show_hide2() {
    var x2 = document.getElementById("password2");
    var show_eye2 = document.getElementById("show_eye2");
    var hide_eye2 = document.getElementById("hide_eye2");
    hide_eye2.classList.remove("d-none");
    if (x2.type === "password") {
        x2.type = "text";
        show_eye2.style.display = "none";
        hide_eye2.style.display = "block";
    } else {
        x2.type = "password";
        show_eye2.style.display = "block";
        hide_eye2.style.display = "none";
    }
}
$('body').off('click', '.addtime');
$('body').on('click', '.addtime', function(e) {
  $('#datarowstime').append('<div class="row col-md-12"><div class="col-4 mb-4 form-group"><select name="day[]" class="form-control timeslotselect" required data-parsley-required-message="Day name required"> <option value="">Select</option><option value="Sunday">Sunday</option><option value="Monday">Monday</option><option value="Tuesday">Tuesday</option><option value="Wednesday">Wednesday</option><option value="Thursday">Thursday</option><option value="Friday">Friday</option><option value="Saturday">Saturday</option></select></div><div class="col-4 mb-4 form-group"><select name="time_slot[]" value="{{$value->time_slote_start}}" class="form-control timeslotselect" required data-parsley-required-message="Time slot required" placeholder="Time start"><option value="">Select</option> @foreach($timeslote as $value)<option value="{{$value->id}}">{{$value->time_slote}}</option> @endforeach</select></div><div class="col-lg-2 mb-3 form-group text-right"><button type="button" class="btn-custom removetime"> <i class="flaticon-delete"></i></button></div></div');
  $('.time').timepicker({timeFormat:'h:i A'});
});
$('body').off('click', '.removetime');
$('body').on('click', '.removetime', function(e) {
  $(this).parent().parent().remove();

});
$('body').off('change', '.timeslotselect');
$('body').on('change', '.timeslotselect', function(e) {
   
});


</script>

@stop