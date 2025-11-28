@extends('admin.template.layout')

@section('content')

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
    <form method="post" id="admin-form" action="{{ url('admin/pricing') }}" enctype="multipart/form-data"
        data-parsley-validate="true">
        <input type="hidden" name="id" value="{{ $id }}">
        @csrf()
        <div class="">
            <div class="card mb-2">
                <div class="card-body">
                    <div class="row">
                    <div class="col-md-6" >

                            <div class="form-group">
                                <label>Parent Category</label>
                                <select name="category_id" class="form-control parent_cat" required id="category_id">
                                    <option value="">Select</option>
                                    @foreach ($categories as $cat)
                                        <option {{ $cat->id == $category_id ? 'selected' : '' }} value="{{ $cat->id }}">
                                            {{ $cat->name }}</option>
                                    @endforeach;
                                </select>
                            </div>

                            </div>
                            <div class="col-md-6" >

                     <div class="form-group">
                       <label>Services</label>
                   <select name="service" class="form-control" required id="services"> 
                   <option value="">Select</option>
                 @foreach($services as $value)
                 <option {{ $value->id == $service_id ? 'selected' : '' }} value="{{ $value->id }}">
                 {{ $value->name }}</option>
                 @endforeach
                   </select>
                   </div>

                      </div>

                      <div class="col-md-6" style="display:none;">

<div class="form-group">
  <label>Make</label>
<select name="make" class="form-control" required id="make">
<option value="0">Select</option>
@foreach ($datamake as $value)
 <option {{ $value->id == $make ? 'selected' : '' }} value="{{ $value->id }}">
{{ $value->name }}</option>
 @endforeach;
</select>
</div>

 </div>


 <div class="col-md-6" style="display:none;">

<div class="form-group">
  <label>Model</label>
<select name="model" class="form-control" required id="model" >
<option value="0">Select</option>
@foreach ($model as $value)
 <option {{ $value->id == $modal ? 'selected' : '' }} value="{{ $value->id }}">
{{ $value->model }}</option>
 @endforeach
</select>
</div>

 </div>
 <div class="col-md-12">
                            <div class="form-group">
                                <label><b>Price</b> </label>
                                
                            </div>
                        </div>


 
                     @foreach($types as $key=>$vehicle_type)

                     <div class="col-md-6">
                            <div class="form-group">
                                <label>{{$vehicle_type->model}}<span style="color:red;">*<span></label>
                                <input type="number" min="0" oninput="validateNumber(this);" name="prices[]" class="form-control" required
                                     value="{{$price_list[$key]->amount??''}}">
                            </div>
                        </div>
                     @endforeach


                       

                      

                     
                     
                       
                       
                    </div>


                    <div class="row ">
                        <div class="col-sm-6 col-xs-12 other_docs m-3" id="certificate_product_registration_div">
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
<script>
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

                    

                    jQuery.each(res['errors'][0], function(e_field, e_message) {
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
                    window.location.href = App.siteUrl('/admin/pricing');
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
$('body').off('change', '#category_id');
$('body').on('change', '#category_id', function(e) {
    var ctid = $('#category_id').val();
    $.ajax({
     dataType: "json",
     url: "{{url('admin/get_services')}}?cat_id="+ctid,
     success: function(data){
      $("#services").empty();
      $("#services").append('<option value="">Select</option>');
      $.each(data, function(index) {
        $("#services").append('<option value=' + data[index].id +' >'+data[index].name+'</option>');
      });
    }
  })
});

$('body').off('change', '#make');
$('body').on('change', '#make', function(e) {
    var ctid = $('#make').val();
    $.ajax({
     dataType: "json",
     url: "{{url('admin/get_model')}}?make="+ctid,
     success: function(data){
      $("#model").empty();
      $("#model").append('<option value="">Select</option>');
      $.each(data, function(index) {
        $("#model").append('<option value=' + data[index].id +' >'+data[index].name+'</option>');
      });
    }
  })
});
var validNumber = new RegExp(/^\d*\.?\d*$/);
var lastValid = 0;
function validateNumber(elem) {
  if (validNumber.test(elem.value)) {
    lastValid = elem.value;
  } else {
    elem.value = lastValid;
  }
}
</script>

@stop