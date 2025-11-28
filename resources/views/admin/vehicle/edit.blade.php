@extends('admin.template.layout')
@section('header')
   
@stop
@section('content')
    <div class="card mb-5">
        <div class="card-body">
            <div class="">
                <form method="post" id="admin-form" action="{{ url('admin/vehicle/update/') }}" enctype="multipart/form-data"
                    data-parsley-validate="true">
                    <input type="hidden" name="id" id="cid" value="{{$vehicle->id}}">
                    <input type="hidden" name="customer_id" id="customer_id" value="{{$vehicle->user_id}}">
                    @csrf()
                    <div class="row">
                  
                        <div class="col-md-6">
                            <div class="form-group">
                                <label for="manufacturer"> Make<b class="text-danger">*</b></label>
								<select class="form-control" id="manufacturer" name="manufacturer">
									<option>
										Select Make
									</option>
									@foreach($manufacturer as $item)
										<option value="{{$item->id}}" {{$vehicle->manufacturer_id == $item->id ? 'selected' : ''}}>
											{{$item->name}}
										</option>
									@endforeach
								</select>
                            </div>
                        </div>
                         <div class="col-md-6">
                            <div class="form-group">
                                <label for="model">Model</label>
								<select class="form-control" id="model" name="model">
									<option>
										Select Model
									</option>
									@foreach($model as $item)
										<option value="{{$item->id}}" {{$vehicle->model_id == $item->id ? 'selected' : ''}}>
											{{$item->model}}
										</option>
									@endforeach
								</select>
                            </div>
                        </div>
						<div class="col-md-6">
                            <div class="form-group">
                                <label for="year">Year</label>
								<select class="form-control" name="year" id="year">
									<option value="">
										Select Year
									</option>
									<?php for ($x = 2000; $x <= date('Y'); $x++) { ?>
                                        <option value="{{$x}}" {{!empty($vehicle->year) && $vehicle->year == $x ? 'selected' : null;}}>
										{{$x}}
									</option>
                                        <?php } ?>
								</select>
                            </div>
                        </div>
                        <div class="col-md-6">
                            <div class="form-group">
                                <label for="model">Type</label>
								<select class="form-control" id="type_id" name="type_id" required>
									<option>
										Select Type
									</option>
									@foreach($types as $item)
										<option value="{{$item->id}}" {{!empty($vehicle->type_id) && $vehicle->type_id == $item->id ? 'selected' : null;}}>
											{{$item->model}}
										</option>
									@endforeach
								</select>
                            </div>
                        </div>
                        <div class="col-md-6" >
                            <div class="form-group">
                                <label for="model">Color</label>
								<select class="form-control" id="color_id" name="color_id">
									<option value="0">
										Select Color
									</option>
									@foreach($colors as $item)
										<option value="{{$item->id}}" {{!empty($vehicle->color_id) && $vehicle->color_id == $item->id ? 'selected' : null;}}>
											{{$item->name}}
										</option>
									@endforeach
								</select>
                            </div>
                        </div>
						<!-- <div class="col-md-6">
                            <div class="form-group">
                                <label>Chassis Number</label>
								<input type="text" class="form-control" name="chassis_number" value="{{$vehicle->chassis_number}}">
                            </div>
                        </div> -->
                        <div class="col-md-6">
                            <div class="form-group">
                                <label>Plate Code</label>
								<input type="text" class="form-control" name="plate_code" required value="{{$vehicle->plate_code}}">
                            </div>
                        </div>
						<div class="col-md-6">
                            <div class="form-group">
                                <label>Plate Number</label>
								<input type="text" class="form-control" name="plate_number" value="{{$vehicle->plate_number}}">
                            </div>
                        </div>
                        <div class="col-md-6 ">
                                            <div class="form-group">
                                <label>Country<b class="text-danger">*</b></label>
                                <select name="country_id" class="form-control select2" required
                                data-parsley-required-message="Select Country" data-role="country-change" id="country" data-input-state="city-state-id">
                                    <option value="">Select</option>
                                    @foreach ($countries as $cnt)
                                        <option <?php if(!empty($vehicle->country_id)) { ?> {{$vehicle->country_id == $cnt->id ? 'selected' : '' }} <?php } ?> value="{{ $cnt->id }}">
                                            {{ $cnt->name }}</option>
                                    @endforeach;
                                </select>
                            </div>
                                    </div>
                                    <div class=" col-md-6">
                            <div class="form-group">
                                    <label>State/Province<b class="text-danger">*</b></label>
                                    <select name="state_id" class="form-control" required
                                    data-parsley-required-message="Select State/Province" id="city-state-id" data-role="state-change" data-input-city="city-id">
                                        <option value="">Select</option>
                                        @foreach ($states as $st)
                                            <option  @if($vehicle->id) @if($vehicle->state_id==$st->id) selected @endif @endif value="{{$st->id}}">{{$st->name}}</option>
                                        @endforeach

                                    </select>
                                    </div>
                                </div>
                                <div class=" col-md-6">
                  <div class="form-group">
                                    <label>City<b class="text-danger">*</b></label>
                                    <select name="city_id" class="form-control" required
                                    data-parsley-required-message="Select City" id="city-id">
                                        <option value="">Select</option>

                                        @foreach ($cities as $ct)
                                            <option  @if($vehicle->id) @if($vehicle->city_id==$ct->id) selected @endif @endif value="{{$ct->id}}">{{$ct->name}}</option>
                                        @endforeach

                                    </select>
                                </div>
                                    </div>
						<div class="col-lg-6 mb-2">
                            <div class="form-group">
                                <label>Image</label><br>
                                <img id="image-preview" style="width:100px; height:90px;" class="img-responsive" @if($vehicle->id && $vehicle->image) src="{{$vehicle->image}}" @endif>
                                <br><br>
                                <input type="file" name="image" class="form-control" data-role="file-image"
                                    data-preview="image-preview" data-parsley-trigger="change"
                                    data-parsley-fileextension="jpg,png,gif,jpeg"
                                    data-parsley-fileextension-message="Only files with type jpg,png,gif,jpeg are supported"
                                    data-parsley-max-file-size="5120"
                                    data-parsley-max-file-size-message="Max file size should be 5MB"
                                    data-parsley-imagedimensionss="300x300" accept="image/*">
                                <span class="text-info">Upload image with dimension 300x300</span>
                            </div>
                            
                        </div>
                        <div class="col-md-12 mt-2">
                            <div class="form-group">
                                <button type="submit" class="btn btn-primary">Submit</button>
                            </div>
                        </div>

                    </div>
                </form>
            </div>
        </div>
    </div>
@stop
@section('script')
    <script>
        App.initFormView();
       
        $('body').off('submit', '#admin-form');
        $('body').on('submit', '#admin-form', function(e) {
            e.preventDefault();
            var $form = $(this);
            var formData = new FormData(this);
            $(".invalid-feedback").remove();

            App.loading(true);
            $form.find('button[type="submit"]')
                .text('Saving')
                .attr('disabled', true);

            var parent_tree = $('option:selected', "#parent_id").attr('data-tree');
            formData.append("parent_tree", parent_tree);

            $.ajax({
                type: "POST",
                enctype: 'multipart/form-data',
                url: $form.attr('action'),
                data: formData,
                processData: false,
                contentType: false,
                cache: false,
                timeout: 600000,
                dataType: 'json',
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
                            var m = res['message'] ||
                            'Unable to save vehicle. Please try again later.';
                            App.alert(m, 'Oops!');
                        }
                    } else {
                        App.alert(res['message'], 'Success!');
                                setTimeout(function(){
                                    window.location.href = App.siteUrl('/admin/vehicle?customer={{$vehicle->user_id}}');
                                },1500);
                       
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

        $('body').off('click', '#manufacturer');
$('body').on('click', '#manufacturer', function(e) {
    var ctid = $('#manufacturer').val();
    $.ajax({
     dataType: "json",
     url: "{{url('admin/vehicle/get_model')}}?make="+ctid,
     success: function(data){
      $("#model").empty();
      $("#model").append('<option value="">Select model</option>');
      $.each(data, function(index) {
        $("#model").append('<option value=' + data[index].id +' >'+data[index].model+'</option>');
      });
    }
  })
});
    </script>
@stop
