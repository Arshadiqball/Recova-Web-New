@extends("admin.template.layout")

@section('header')
    <link href="https://cdn.jsdelivr.net/npm/select2@4.1.0-rc.0/dist/css/select2.min.css" rel="stylesheet" />
@stop


@section('content')
    <div class="card mb-5">
      
        <div class="card-body">
            <form method="post" action="{{ url('/admin/banner/create') }}" id="admin-form" enctype="multipart/form-data" data-parsley-validate="true">
                @csrf
                <input type="hidden" name="id" value="{{$datamain->id??''}}">
                <div class="row  d-flex justify-content-between align-items-center">
                     <div class="col-md-6 form-group select-category-form-group">
    <label>Type</label>
    <select class="form-control select2" name="type" id="type-select" required>
        <option value="3" {{ !empty($datamain->type) && $datamain->type == 3 ? 'selected' : '' }}>Simple</option>
        <option value="1" {{ !empty($datamain->type) && $datamain->type == 1 ? 'selected' : '' }}>Product Category</option>
        <option value="2" {{ !empty($datamain->type) && $datamain->type == 2 ? 'selected' : '' }}>Product</option>
        <option value="4" {{ !empty($datamain->type) && $datamain->type == 4 ? 'selected' : '' }}>Service</option>
    </select>
</div>

<div class="col-md-6 form-group select-category-form-group product_cats">
    <label>Category</label>
    <select class="form-control select2" name="category_id">
        <option value="">Select Category</option>
        @foreach($categories as $val)
            <option value="{{ $val->id }}" {{ !empty($datamain->category_id) && $datamain->category_id == $val->id ? 'selected' : '' }}>{{ $val->name }}</option>
        @endforeach
    </select>
</div>

<div class="col-md-6 form-group select-category-form-group simple_cats">
    <label>Services</label>
    <select class="form-control select2" name="service_id">
        <option value="">Select Service</option>
        @foreach($service_categories as $val)
            <option value="{{ $val->id }}" {{ !empty($datamain->category_id) && $datamain->category_id == $val->id ? 'selected' : '' }}>{{ $val->name }}</option>
        @endforeach
    </select>
</div>

<div class="col-md-6 form-group products">
    <label>Product</label>
    <select name="product_id" class="form-control select2">
        <option value="">Select Product</option>
        @foreach($prds as $val)
            <option value="{{ $val->id }}" {{ !empty($datamain->product_id) && $datamain->product_id == $val->id ? 'selected' : '' }}>{{ $val->product_name }}</option>
        @endforeach
    </select>
</div>



                    
                    <div class="col-md-6 form-group">
                        <label>Status</label>
                        <select name="active" class="form-control">
                            <option value="1">Active</option>
                            <option value="0">Inactive</option>
                        </select>
                    </div>
                   @if(!empty($datamain->banner_image))
                     <div class="col-md-6 form-group" >
                        <img id="image-preview" style="width:192px; height:108px;" class="img-responsive mb-1"  data-image="{{$datamain->banner_image}}" src="{{$datamain->banner_image}}">
                    </div>
                    @endif

                    <div class="col-md-6 form-group">
                        <label>Upload Banner <b class="text-danger">*</b></label>
                        <div class="custom-file">
                            <input type="file" class="custom-file-input jqv-input" name="banner"
                                data-role="file-image" data-preview="image-preview" {{!empty($datamain->id) ? '' : 'required';}}
                                data-parsley-required-message="image is required" name="upload_image" id="banner" data-parsley-imagedimensionsss="650X300" data-parsley-trigger="change" data-parsley-fileextension="jpg,png,gif,jpeg,webp"
                                data-parsley-fileextension-message="Only files with type jpg,png,gif,jpeg are supported" data-parsley-max-file-size="5120" data-parsley-max-file-size-message="Max file size should be 5MB" accept="image/*">
                            <label class="custom-file-label" for="customFile">Choose file</label>
                            <!--<label class="text-danger">Image Size 650*300</label>-->
                        </div>
                       <small class="text-muted">
                            Upload Image With Dimension 650X300
                        </small>
                    </div>
                    
                 
                    <div class="col-md-12 text-center mt-3">
                        <button type="submit" class="btn btn-primary">Submit</button>
                    </div>
                </div>
            </form>
        </div>
    </div>
@stop

@section('script')
<script src="https://cdn.jsdelivr.net/npm/select2@4.1.0-rc.0/dist/js/select2.min.js"></script>
     <script>
        App.initFormView();
        $(document).ready(function() {
            $('.select2').select2();
        });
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
                            window.location.href = App.siteUrl('/admin/banners');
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

$('body').off('change', '#division-change');
$('body').on('change', '#division-change', function(e) {
    var ctid = $(this).val();
    $.ajax({
     dataType: "json",
     url: "{{url('admin/banner/get_category')}}?division="+ctid,
     success: function(data){
      $("#catbydiv").empty();
      $("#catbydiv").append('<option value="">Select</option>');
      $.each(data, function(index) {
        $("#catbydiv").append('<option value=' + data[index].id +' >'+data[index].name+'</option>');
      });
    }
  })
});


$(document).ready(function () {
    function toggleFields(type) {
        $(".product_cats, .products, .simple_cats").hide(); // Hide all first

        if (type == 1) {
            $(".product_cats").show();
        } else if (type == 2) {
            $(".products").show();
        } else if (type == 4) {
            $(".simple_cats").show();
        }
    }

    // On change
    $("#type-select").on("change", function () {
        toggleFields($(this).val());
    });

    // On page load (edit case)
    toggleFields($("#type-select").val());
});


$(document).ready(function () {
    function toggleFields(type) {
        $(".product_cats, .products, .simple_cats").hide(); // Hide all first

        if (type == 1) {
            $(".product_cats").show();
        } else if (type == 2) {
            $(".products").show();
        } else if (type == 4) {
            $(".simple_cats").show();
        }
    }

    // On change
    $("#type-select").on("change", function () {
        toggleFields($(this).val());
    });

    // On page load (edit case)
    toggleFields($("#type-select").val());
});





    </script>
@stop
