@extends('admin.template.layout')
@section('header')

@stop
@section('content')
<link href="https://cdnjs.cloudflare.com/ajax/libs/select2/4.0.13/css/select2.min.css" rel="stylesheet" />
<script src="https://cdnjs.cloudflare.com/ajax/libs/select2/4.0.13/js/select2.min.js"></script>

    <div class="card mb-5">
        <div class="card-body">
            <div class="">
                <form method="post" id="admin-form" action="{{ url('admin/storebookings') }}" enctype="multipart/form-data"
                    data-parsley-validate="true">
                    <input type="hidden" name="id" id="cid" value="{{ $id }}">
                    <input type="hidden" name="service_category_id" id="service_category_id" value="4">
                    
                    @csrf()

                    <div class="row">

                    <div class="col-md-6">
                        <div class="form-group">
                            <label for="user_id">Users</label>
                            <select name="user_id" id="user_id" class="form-control price-calculation" required data-parsley-required-message="Select a customer" data-role="user-change"  data-input-user="vehicle_id">
                                <option value="">Select Customer</option>
                                @foreach ($customers as $customer)
                                    <option value="{{ $customer->id }}">{{ $customer->name }}</option>
                                @endforeach
                            </select>
                        </div>
                    </div>
                  
                    <div class="col-md-6">
                        <div class="form-group">
                            <label for="service_id">Service Category</label>
                            <select readonly disabled name="service_category_id" id="service_category_id" class="form-control price-calculation" required data-parsley-required-message="Select a service">
                                <option value="">Select Service Category</option>
                                @foreach ($categories as $service)
                                    <option value="{{ $service->id }}" @if ($service->name === 'Tinting') selected  @endif>{{ $service->name }}</option>
                                @endforeach
                            </select>
                        </div>
                    </div>
                    <div class="col-md-6">
                        <div class="form-group">
                            <label for="service_id">Service </label>
                            <select name="service_id" id="service_id" class="form-control price-calculation" required data-parsley-required-message="Select a service">
                                <option value="">Select Service</option>
                                @foreach ($services as $service)
                                    <option value="{{ $service->id }}">{{ $service->name }}</option>
                                @endforeach
                            </select>
                        </div>
                    </div>
                    <div class="col-md-6"> 
                        <div class="form-group">
                            <label for="service_id">Vehicles </label>
                            <select name="vehicle_id" id="vehicle_id" class="form-control price-calculation" required data-parsley-required-message="Select a Vehicle">
                                <option value="">Select Vehicle</option>
                               
                            </select>
                        </div>
                    </div>
                    <div class="col-md-6">
                        <div class="form-group">
                            <label for="brand">Brand</label>
                            <select name="brand" id="brand" class="form-control" required data-parsley-required-message="Select a brand">
                                <option value="">Select Brand</option>
                                @foreach ($brands as $brand)
                                    <option value="{{ $brand->id }}">{{ $brand->name }}</option>
                                @endforeach
                            </select>
                        </div>
                    </div>
                    <div class="col-md-6">
                        <div class="form-group">
                            <label for="sidebar">Sidebar</label>
                            <select name="sidebar" id="sidebar" class="form-control" required data-parsley-required-message="Select a sidebar option">
                                <option value="">Select Sidebar</option>
                                <option value="left">Left</option>
                                <option value="right">Right</option>
                                <option value="Both">Both</option>
                            </select>
                        </div>
                    </div>
                    <div class="col-md-6">
                        <div class="form-group">
                            <label for="front_glass">Front Glass</label>
                            <select name="front_glass" id="front_glass" class="form-control" required data-parsley-required-message="Select a front glass option">
                                <option value="">Select Front Glass</option>
                                <option value="yes">Yes</option>
                                <option value="no">No</option>
                            </select>
                        </div>
                    </div>

                    <div class="col-md-6">
                        <div class="form-group">
                            <label for="already_tinted">Is your car already tinted?</label>
                            <select name="already_tinted" id="already_tinted" class="form-control" required data-parsley-required-message="Select an option">
                                <option value="">Select an option</option>
                                <option value="yes">Yes</option>
                                <option value="no">No</option>
                            </select>
                        </div>
                    </div>
                    <div class="col-md-6">
                        <div class="form-group">
                            <label for="tinting_level">Tinting Level</label>
                            <select name="tinting_level" id="tinting_level" class="form-control" required data-parsley-required-message="Select a tinting level">
                                <option value="">Select Tinting Level</option>
                                @for ($i = 10; $i <= 100; $i += 10)
                                    <option value="{{ $i }}">{{ $i }}%</option>
                                @endfor
                            </select>
                        </div>
                    </div>

                     
                    <div class="col-md-6" style="display:none;">
                        <div class="form-group" >
                            <label for="price">Price</label>
                            <input type="text" name="price" id="price" class="form-control" data-parsley-required-message="Enter Price">
                        </div>
                    </div>
                    <div class="col-md-6">
                        <div class="form-group">
                            <label for="booking_date">Booking Date</label>
                            <input type="date" name="booking_date" id="booking_date" class="form-control" required data-parsley-required-message="Select Booking Date"  min="{{ date('Y-m-d') }}">
                        </div>
                    </div>

                    <div class="col-md-6">
                        <div class="form-group">
                            <label for="service_id">Time Slot</label>
                            <select name="time_slot" id="time_slot" class="form-control" required data-parsley-required-message="Select a service">
                                <option value="">Select Time slot</option>
                                @foreach($timeslote as $value)
                           <option value="{{$value->id}}" >{{$value->time_slote}}</option>
                           @endforeach
                            </select>
                        </div>
                    </div>

                    <div class="form-group col-md-12">
                            <label class="control-label">Pick up location<b class="text-danger">*</b></label>
                            <input type="text" name="txt_location" id="txt_location" class="form-control autocomplete" placeholder="673C+VFH - Dubai - United Arab Emirates" required data-parsley-required-message="Enter Location" @if(!empty($datamain->id)) value="{{empty($datamain->location) ? '': $datamain->location}}" @endif>
                            <input type="hidden" id="location" name="location">
                        </div>

                        <div class="form-group col-md-12" style="display:none;">
                            <div id="map_canvas" style="height: 200px;width:100%;"></div>
                        </div>

                        <div class="form-group col-md-12 d-none">
                            <label class="control-label">location<b class="text-danger">*</b></label>
                            <input type="text" name="txt_location11" id="txt_location11" class="form-control autocomplete" placeholder="673C+VFH - Dubai - United Arab Emirates" required data-parsley-required-message="Enter Location" @if(!empty($datamain->id)) value="{{empty($datamain->location1) ? '': $datamain->location1}}" @endif>
                            <input type="hidden" id="location1" name="location1">
                        </div>

                        <div class="form-group col-md-12" style="display:none;">
                            <div id="map_canvas1" style="height: 200px;width:100%;"></div>
                        </div>
                       
                    

                    </div>

                    <div class="row">
                        <div class="col-md-4"> </div>
                        <div class="col-md-4"> </div>
                        
                        <div class="col-md-4" id="price_details">
                            <h5> Price Details </h5>
                            <table class="table table-striped">
                                <tbody>
                                    <tr>
                                        <td>Subtotal: </td>
                                        <th>AED <span id="cost">{{number_format($datamain->cost??0, 2, '.', '')}}</span> </th>
                                        <input type="hidden" value="{{number_format($datamain->cost??0, 2, '.', '')}}" name="cost_input" id="cost_input">
                                    </tr>
                                    <tr>
                                        <td>Service Price: </td>
                                        <th>AED <span id="service_price">{{number_format($datamain->service_price??0, 2, '.', '')}}</span> </th>
                                        <input type="hidden" value="{{number_format($datamain->service_price??0, 2, '.', '')}}"  name="service_price_input" id="service_price_input">
                                    </tr>
                                    <tr>
                                        <td>Tax: </td>
                                        <th>AED <spam id="tax">{{number_format($datamain->tax??0, 2, '.', '')}}</spam> </th>
                                        <input type="hidden" value="{{number_format($datamain->tax??0, 2, '.', '')}}" name="tax_input" id="tax_input">
                                    </tr>
                                    <tr>
                                        <td>Grand Total: </td>
                                        <th>AED <span id="grand_total">{{number_format($datamain->grand_total??0, 2, '.', '')}}</span> </th>
                                        <input type="hidden" value="{{number_format($datamain->grand_total??0, 2, '.', '')}}" name="grand_total_input" id="grand_total_input">
                                    </tr>
                                </tbody>
                            </table>
                        </div>
                    </div>

                    <div class="col-md-12 mt-2">
                            <div class="form-group">
                                <button type="submit" class="btn btn-primary">Submit</button>
                            </div>
                        </div>
                </form>
            </div>
            <div class="col-xs-12 col-sm-6">
            </div>
        </div>
    </div>
@stop
@section('script')
<script type="text/javascript" src="https://maps.googleapis.com/maps/api/js?key=AIzaSyDpeMGQV5I2tOkgkUL4TQhdyHIbn68pSF0&v=weekly&libraries=places"></script>
    <script>
        $(document).ready(function() {
            $('#user_id').select2();
            $('#ninja_id').select2();
            $('#service_id').select2();
        });

        App.initFormView();
        // $(document).ready(function() {
        //     if (!$("#cid").val()) {
        //         $(".b_img_div").removeClass("d-none");
        //     }
        // });
        // $(".parent_cat").change(function() {
        //     if (!$(this).val()) {
        //         $(".b_img_div").removeClass("d-none");
        //     } else {
        //         $(".b_img_div").addClass("d-none");
        //     }
        // });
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
                                'Unable to save category. Please try again later.';
                            App.alert(m, 'Oops!');
                        }
                    } else {
                        App.alert(res['message'], 'Success!');
                        setTimeout(function() {
                            window.location.href = App.siteUrl('/admin/tintingbookings');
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

        
var currentLat = {{empty($vendor->latitude) ? 25.204819: $vendor->latitude}};
var currentLong = {{empty($vendor->longitude) ? 55.270931: $vendor->longitude}};
$("#location").val(currentLat+","+currentLong);

currentlocation = {
    "lat": currentLat,
    "lng": currentLong,
};
initMap();
initAutocomplete();
function initMap() {
map2 = new google.maps.Map(document.getElementById('map_canvas'), {
    center: {
        lat: currentlocation.lat,
        lng: currentlocation.lng
    },
    zoom: 14,
    gestureHandling: 'greedy',
    mapTypeControl: false,
    mapTypeControlOptions: {
        style: google.maps.MapTypeControlStyle.DROPDOWN_MENU
    },
    streetViewControlOptions: {
        position: google.maps.ControlPosition.LEFT_BOTTOM
    },
});

geocoder = new google.maps.Geocoder();

// geocoder2 = new google.maps.Geocoder;
usermarker = new google.maps.Marker({
    position: {
        lat: currentlocation.lat,
        lng: currentlocation.lng
    },
    map: map2,
    draggable: true,

    animation: google.maps.Animation.BOUNCE
});


//map click
google.maps.event.addListener(map2, 'click', function(event) {
    updatepostition(event.latLng, "movemarker");
    //drag end event
    usermarker.addListener('dragend', function(event) {
        // alert();
        updatepostition(event.latLng, "movemarker");

    });
});

//drag end event
usermarker.addListener('dragend', function(event) {
    // alert();
    updatepostition(event.latLng);

});
}
updatepostition = function(position, movemarker) {
geocodePosition(position);
usermarker.setPosition(position);
map2.panTo(position);
map2.setZoom(15);
let createLatLong = position.lat()+","+position.lng();
console.log("Address Lat/long="+createLatLong);
$("#location").val(createLatLong);
}
function geocodePosition(pos) {
geocoder.geocode({
    latLng: pos
}, function(responses) {
    if (responses && responses.length > 0) {
        usermarker.formatted_address = responses[0].formatted_address;
    } else {
        usermarker.formatted_address = 'Cannot determine address at this location.';
    }
    $('#txt_location').val(usermarker.formatted_address);
});
}
function initAutocomplete() {
// Create the search box and link it to the UI element.
var input2 = document.getElementById('txt_location');
var searchBox2 = new google.maps.places.SearchBox(input2);

map2.addListener('bounds_changed', function() {
    searchBox2.setBounds(map2.getBounds());
});

searchBox2.addListener('places_changed', function() {
    var places2 = searchBox2.getPlaces();

    if (places2.length == 0) {
        return;
    }
    $('#txt_location').val(input2.value)

    var bounds2 = new google.maps.LatLngBounds();
    places2.forEach(function(place) {
        if (!place.geometry) {
            console.log("Returned place contains no geometry");
            return;
        }

        updatepostition(place.geometry.location);

        if (place.geometry.viewport) {
            // Only geocodes have viewport.
            bounds2.union(place.geometry.viewport);
        } else {
            bounds2.extend(place.geometry.location);
        }
    });
    map2.fitBounds(bounds2);
});
}
updatepostition = function(position, movemarker) {
console.log(position);
geocodePosition(position);
usermarker.setPosition(position);
map2.panTo(position);
map2.setZoom(15);
let createLatLong = position.lat()+","+position.lng();
// console.log("Address Lat/long="+createLatLong);
$("#location").val(createLatLong);
}

// pickup code 


var currentLat1 = {{empty($vendor->latitude1) ? 25.204819: $vendor->latitude1}};
        var currentLong1 = {{empty($vendor->longitude1) ? 55.270931: $vendor->longitude1}};
        $("#location1").val(currentLat+","+currentLong);

        currentlocation1 = {
            "lat": currentLat1,
            "lng": currentLong1,
        };
        initMap1();
        initAutocomplete1();
        function initMap1() {
        map23 = new google.maps.Map(document.getElementById('map_canvas1'), {
            center: {
                lat: currentlocation1.lat,
                lng: currentlocation1.lng
            },
            zoom: 14,
            gestureHandling: 'greedy',
            mapTypeControl: false,
            mapTypeControlOptions: {
                style: google.maps.MapTypeControlStyle.DROPDOWN_MENU
            },
            streetViewControlOptions: {
                position: google.maps.ControlPosition.LEFT_BOTTOM
            },
        });

        geocoder = new google.maps.Geocoder();

        // geocoder2 = new google.maps.Geocoder;
        usermarker = new google.maps.Marker({
            position: {
                lat: currentlocation1.lat,
                lng: currentlocation1.lng
            },
            map: map23,
            draggable: true,

            animation: google.maps.Animation.BOUNCE
        });


        //map click
        google.maps.event.addListener(map23, 'click', function(event) {
            updatepostition(event.latLng, "movemarker");
            //drag end event
            usermarker.addListener('dragend', function(event) {
                // alert();
                updatepostition(event.latLng, "movemarker");

            });
        });

        //drag end event
        usermarker.addListener('dragend', function(event) {
            // alert();
            updatepostition(event.latLng);

        });
    }
    updatepostition = function(position, movemarker) {
        geocodePosition(position);
        usermarker.setPosition(position);
        map23.panTo(position);
        map23.setZoom(15);
        let createLatLong = position.lat()+","+position.lng();
        console.log("Address Lat/long="+createLatLong);
        $("#location1").val(createLatLong);
    }
    function geocodePosition(pos) {
        geocoder.geocode({
            latLng: pos
        }, function(responses) {
            if (responses && responses.length > 0) {
                usermarker.formatted_address = responses[0].formatted_address;
            } else {
                usermarker.formatted_address = 'Cannot determine address at this location.';
            }
            $('#txt_location1').val(usermarker.formatted_address);
        });
    }
    function initAutocomplete1() {
        // Create the search box and link it to the UI element.
        var input2 = document.getElementById('txt_location1');
        var searchBox2 = new google.maps.places.SearchBox(input2);

        map23.addListener('bounds_changed', function() {
            searchBox2.setBounds(map23.getBounds());
        });

        searchBox2.addListener('places_changed', function() {
            var places2 = searchBox2.getPlaces();

            if (places2.length == 0) {
                return;
            }
            $('#txt_location1').val(input2.value)

            var bounds2 = new google.maps.LatLngBounds();
            places2.forEach(function(place) {
                if (!place.geometry) {
                    console.log("Returned place contains no geometry");
                    return;
                }

                updatepostition(place.geometry.location);

                if (place.geometry.viewport) {
                    // Only geocodes have viewport.
                    bounds2.union(place.geometry.viewport);
                } else {
                    bounds2.extend(place.geometry.location);
                }
            });
            map23.fitBounds(bounds2);
        });
    }
    updatepostition = function(position, movemarker) {
        console.log(position);
        geocodePosition(position);
        usermarker.setPosition(position);
        map23.panTo(position);
        map23.setZoom(15);
        let createLatLong = position.lat()+","+position.lng();
        // console.log("Address Lat/long="+createLatLong);
        $("#location1").val(createLatLong);
    }

    $('body').off('change', '.price-calculation');
$('body').on('change', '.price-calculation', function(e) {
    var ctid = $('#service_id').val();
    var service_category_id = 4;
    var vehicle_id = $('#vehicle_id').val();
    $.ajax({
     dataType: "html",
     data: {'service_id': ctid,'service_category_id': service_category_id,'vehicle_id':vehicle_id,'_token':'{{ csrf_token() }}'},
     url: "{{url('admin/booking/get_price_detils')}}",
     success: function(data){
      $("#price_details").html(data);
    }
  })
});
    </script>
@stop
