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
    <form method="post" id="admin-form" action="{{ url('admin/memberships') }}" enctype="multipart/form-data"
        data-parsley-validate="true">
        <input type="hidden" name="id" value="{{ $id }}">
        @csrf()
        <div class="">
            <div class="card mb-2">
                <div class="card-body">
                    <div class="row">
                   
                        <div class="col-sm-6 col-xs-12">
                            <div class="form-group">
                                <label>Name <span style="color:red;">*<span></span></span></label>
                                <input type="text" class="form-control"  maxlength="600" name="name"
                                    value="{{empty($datamain->name) ? '': $datamain->name}}" required
                                    data-parsley-required-message="Enter Name">
                            </div>
                        </div>
                        <div class=" col-md-12 form-group row mb-4">
                                <div class="col-md-12 col-sm-12">
                                    <label for="t-text">Description</label>
                                    <textarea id="description" name="description" class="form-control  jqv-input description editor" required
                            data-parsley-required-message="Description is required">{{empty($datamain->description) ? '': $datamain->description}}</textarea>
                                </div>                            
                            </div>
                      
                        <div class="col-md-6">
                            <div class="form-group">
                                <label>Price<span style="color:red;">*<span></label>
                                <input type="number" min="0" name="price" class="form-control" required
                                    data-parsley-required-message="Enter  Price" value="{{ $price ?? 0 }}">
                            </div>
                        </div>

                        <div class="col-md-6">
                            <div class="form-group">
                                <label>Duration<span style="color:red;">*<span></label>
                                <input type="number" min="1" name="duration" class="form-control" required
                                    data-parsley-required-message="Enter  Duration" value="{{ $duration ?? 1 }}">
                            </div>
                        </div>

                        <div class="col-md-6">
                            <div class="form-group">
                                <label>Sort Order<span style="color:red;">*<span></label>
                                <input type="number" min="0" name="sort_order" class="form-control" required
                                    data-parsley-required-message="Enter Sort Order" value="{{ $sort_order ?? 0 }}">
                            </div>
                        </div>

                        

                       

                        <div class="col-sm-6 col-xs-12">
                            <div class="form-group">
                                <label>Status</label>
                                <select name="active" class="form-control">
                                    <option @if($id) @if($datamain->active==1) selected @endif @endif value="1">Active</option>
                                    <option @if($id) @if(!$datamain->active) selected @endif @endif value="0">Inactive</option>
                                </select>
                            </div>
                        </div>


                        <div class="col-sm-6 col-xs-12">
                            <div class="form-group d-flex align-items-center">
                                <div>
                                    @if(request('view')!=1)
                                    <label>Upload Membership Image (gif,jpg,png,jpeg) <span
                                            style="color:red;">*<span></span></span></label>
                                    <input type="file" class="form-control jqv-input" name="image" data-role="file-image"
                                        data-preview="image-preview" value="" @if(empty($id)) requiredd
                                        data-parsley-required-message="image is required" @endif
                                        data-parsley-imagedimensionsss="200x200" data-parsley-trigger="change" data-parsley-fileextension="jpg,png,gif,jpeg"
                                        data-parsley-fileextension-message="Only files with type jpg,png,gif,jpeg are supported" data-parsley-max-file-size="5120" data-parsley-max-file-size-message="Max file size should be 5MB" accept="image/*">
                                    <p class="text-muted mt-2"></p>
                                </div>
                                @endif
                                <img id="image-preview" class="img-thumbnail w-50"
                                    style="margin-left: 5px; height:75px; width:75px !important;"
                                    @if($id && $image) src="{{$image}}" @endif>
                            </div>
                        </div>
                        

                     
                       
                    </div>
                    <div class="row mb-2">
    <div class="col-sm-12 col-xs-12">
        <h5>Package Details</h5>
    </div>
</div>

<div id="package-details-wrapper">
    @if(request('view')!=1)
    <div class="row package-detail-row">
        <div class="col-md-4 mb-2">
            <div class="form-group">
                <label>Service</label>
                <select name="service_id[]" class="form-control">
                    <option value="" required>Select Service</option>
                    @foreach($categories as $category)
                        <option value="{{$category->id}}">{{$category->name}}</option>
                    @endforeach
                </select>
            </div>
        </div>
        <div class="col-sm-4 col-xs-12 mb-2">
            <div class="form-group">
                <label>Quantity</label>
                <input type="number" min="0" name="quantity[]" class="form-control">
            </div>
        </div>
        <div class="col-md-2 d-flex align-items-end mb-2">
            <button type="button" class="btn btn-success add-field">+</button>
        </div>
    </div>
    @endif
     @if(isset($subscripton_service) && $subscripton_service->first())
     @foreach($subscripton_service as $s_subscripton_service)
    <div class="row package-detail-row">
        <div class="col-md-4 mb-2">
            <div class="form-group">
                <label>Service</label>
                <select name="service_id[]" class="form-control">
                    @foreach($categories as $category)
                        <option value="{{$category->id}}" {{($s_subscripton_service->service_id==$category->id)?'selected':''}}>{{$category->name}}</option>
                    @endforeach
                </select>
            </div>
        </div>
        <div class="col-sm-4 col-xs-12 mb-2">
            <div class="form-group">
                <label>Quantity</label>
                <input type="number" min="0" name="quantity[]" value="{{$s_subscripton_service->quantity}}" class="form-control">
            </div>
        </div>
        @if(request('view')!=1)
        <div class="col-md-2 d-flex align-items-end mb-2">
            <button type="button" class="btn btn-danger remove-field">-</button>
        </div>
        @endif
    </div>
    @endforeach
    @endif
</div>

               
                @if(request('view')!=1)

                    <div class="row ">
                        <div class="col-sm-6 col-xs-12 other_docs m-3" id="certificate_product_registration_div">
                            <div class="form-group">
                                <button type="submit" class="btn btn-primary">Submit</button>
                            </div>
                        </div>
                    </div>
                    @endif
                </div>
            </div>

    

           
        </div>
</div>
</form>
</div>
@stop

@section('script')
<script src="{{ asset('admin-assets/plugins/editors/tinymce/tinymce.min.js') }}"></script>
<script src="{{ asset('admin-assets/plugins/editors/tinymce/editor_tinymce.js') }}"></script>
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
                    window.location.href = App.siteUrl('/admin/memberships');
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
tinymce.init({
      mode: "specific_textareas",
      editor_selector: "editor",
      plugins: ' fullscreen autolink lists media table link',
      toolbar: ' fullscreen fontcolor code pageembed numlist bullist table link',
      relative_urls: false,
      remove_script_host: false,
      convert_urls: true,
      toolbar_mode: 'floating',
      tinycomments_mode: 'embedded',
      tinycomments_author: 'MODA',
      images_upload_url: '{{url("admin/editorImageUpload")}}',
      setup: function (editor) {
         editor.on('change', function () {
            tinymce.triggerSave();
         });
      },
      images_upload_handler: function (blobInfo, success, failure) {
         var xhr, formData;
         xhr = new XMLHttpRequest();
         xhr.withCredentials = false;
         xhr.open('POST', '{{url("admin/editorImageUpload")}}');
         xhr.onload = function () {
            var json;

            if (xhr.status != 200) {
               failure(xhr.statusText);
               return;
            }
            json = JSON.parse(xhr.responseText);
            if (!json || typeof json.location != 'string') {
               failure('Invalid JSON: ' + xhr.responseText);
               return;
            }
            success(json.location);
         };
         formData = new FormData();
         if (typeof (blobInfo.blob().name) !== undefined)
            fileName = blobInfo.blob().name;
         else
            fileName = blobInfo.filename();
         formData.append('file', blobInfo.blob(), fileName);
         formData.append('_token', '{{ csrf_token() }}');
         xhr.send(formData);
      }
   });
    $(document).ready(function() {
        // Add field
        $(document).on('click', '.add-field', function() {
            var row = $(this).closest('.package-detail-row');
            var clone = row.clone();

            // Clear values
            clone.find('input').val('');
            clone.find('select').val('');
            
            // Change + to -
            clone.find('.add-field')
                .removeClass('btn-success add-field')
                .addClass('btn-danger remove-field')
                .text('-');

            $('#package-details-wrapper').append(clone);
        });

        // Remove field
        $(document).on('click', '.remove-field', function() {
            $(this).closest('.package-detail-row').remove();
        });
    });
</script>

@stop

