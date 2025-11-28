@extends('admin.template.layout')

@section('header')
    <link rel="stylesheet" type="text/css" href="{{ asset('') }}admin_assets/plugins/table/datatable/datatables.css">
    <link rel="stylesheet" type="text/css"
        href="{{ asset('') }}admin_assets/plugins/table/datatable/custom_dt_customer.css">
    <style>
        .order-details-header{
            display: flex;
            justify-content: space-between;
        }
        #map {
            height: 500px;
            width: 100%;
        }
    </style>
@stop


@section('content')
    <div class="order-detail-page">
        <div class="dataTables_wrapper container-fluid dt-bootstrap4">
            {{-- <form action="" method="get">
                    <div class="row">
                        <div class="col-md-4 form-group">
                            <label>Date From</label>
                            <input type="text" name="from" class="form-control datepicker" autocomplete="off" value="">
                        </div>
                        <div class="col-md-4 form-group">
                            <label>Date To</label>
                            <input type="text" name="to" class="form-control datepicker" autocomplete="off" value="">
                        </div> 
                        <div class="col-md-4 form-group">
                            <label>Search Order ID</label>
                            <input type="text" name="search_key" class="form-control" autocomplete="off"
                                value="{{ $search_key }}">
                        </div>
                        <div class="col-md-4 form-group">
                            <label>Customer Name</label>
                            <input type="text" name="search_key" class="form-control" autocomplete="off"
                                value="{{ $search_key }}">
                        </div>
                        <button type="submit" class="btn btn-warning mb-4 mr-2 btn-rounded">Search</button>
                    </div>
                </form> --}}




            <!-- <div class="row mt-3">
                        <div class="col-sm-12 col-md-6">
                            <div class="dataTables_length" id="column-filter_length">
                            </div>
                        </div>


                    </div> -->

            <div class="order-totel-details">
                <div class="card">
                    <div class="card-body">
                        <div class="col-sm-12">
                            <?php $ordernumber = config('global.sale_order_prefix') . date(date('Ymd', strtotime($order->created_at))) . $order->order_id; ?>
                            <div class="order-details-header">
                                <h4>Order NO: {{ $ordernumber }} </h4>
                                @if($order->status != 4 && $order->status!= 3 )
                             <a href="#"
                               class="btn btn-primary mb-4 ml-2 btn-rounded"
                               onclick="if(confirm('Are you sure you want to cancel this booking?')) { window.location='{{ route('admin.cancel.booking', $order->order_id) }}'; } return false;">
                               Cancel Booking
                            </a>
                            <button class="btn btn-primary mb-4 ml-2 btn-rounded" data-toggle="modal" data-target="#assignNinjaModal">Assign Staff</button>
                            

                                @endif
                                
                                
                                
                                

                               

                            </div>
                            <div class="table-responsive">
                                <table width="100%">
                                    <thead>
                                        <tr>
                                            <th>Order No.</th>
                                            <th>: {{ $ordernumber }}</th>
                                            <th>Status</th>
                                            <th>:{{ order_status($order->status) }}</th>
                                            
                                        </tr>
                                        <tr>
                                            <th>Customer</th>
                                            <th>: {{ $order->customer->name ?? 'N/A' }}</th>
                                            <th>Customer ID</th>
                                            <th>: {{ config('global.sale_order_prefix').date(date('Ymd', strtotime($order->customer->created_at))).$order->customer->id ?? 'N/A' }}</th>
                                        </tr>
                                        <tr>
                                        <th>Delivery Address</th>
                                            <th>
                                                    {{$address->location??''}}
                                            </th>
                                            <th></th>
                                            <th></th>
                                        </tr>
                                        <tr>
                                            <th>Assigned Staff</th>
                                            <th>: {{ $order->driver->name??'N/A' }} </th>
                                            @if($order->driver)
                                            <th>Staff ID</th>
                                            <th>: {{ config('global.sale_order_prefix').date(date('Ymd', strtotime($order->driver->created_at))).$order->driver->id ?? 'N/A' }}</th>
                                            @endif
                                        </tr>
                                        <tr>
                                            <th>Created on.</th>
                                            <th>: {{ web_date_in_timezone($order->created_at, 'd-M-Y h:i A') }} </th>
                                            <th></th>
                                            <th></th>
                                        </tr>
                                        <tr>

                                            <th>Sale Amount</th>
                                            <th>: {{ number_format($order->total, 2, '.', '') }}</th>
                                            <th>VAT</th>
                                            <th>: {{ number_format($order->vat, 2, '.', '') }}</th>
                                        </tr>
                                        {{--  <tr>
                            <th>VAT</th>
                            <th>: {{number_format($order->vat, 2, '.', '')}}</th>
                            <th></th>
                            <th></th>
                        </tr>
                        <tr>
                            <th>Coupon Discount</th>
                            <th>: {{number_format('0', 2, '.', '')}}</th>
                            <th></th>
                            <th></th>
                        </tr> --}}

                                        <tr>
                                            <th>Sub Total </th>
                                            <th>: {{ number_format($order->total + $order->vat, 2, '.', '') }}</th>
                                            <th>Discount</th>
                                            <th>: {{ number_format($order->discount, 2, '.', '') }}
                                                @if ($order->coupon_code)
                                                    (Coupon : {{ $order->coupon_code }})
                                                @endif
                                            </th>
                                        </tr>
                                        
                                        {{-- <tr>
                            <th>Shipping Charge</th>
                            <th>: {{number_format('0', 2, '.', '')}}</th>
                            <th>Service Charge</th>
                            <th>: {{number_format('0', 2, '.', '')}}</th>
                        </tr> --}}
                                        <tr>
                                            <th>Grand Total</th>
                                            <th>: {{ number_format($order->grand_total, 2, '.', '') }} </th>
                                            <th>Payment Mode</th>
                                            <th>:

                                                {{$order->payment_mode_text}}

                                            </th>
                                        </tr>
                                        
                                        
                                        @if($order->status>2)
                                        <tr>
                                            <th>Starting Image</th>
                                           
                                            <th>
                                                 @if(is_array($order->starting_image))
                                                 @foreach($order->starting_image as $image)
                                              <img width="100" src="{{ $image }}" alt="image not uploaded">
                                               @endforeach
                                               @endif
                                                
                                            </th>
                                            <th>Complete Image</th>
                                            <th>
                                                 @if(is_array($order->completed_image))
                                                 @foreach($order->completed_image as $image)
                                              <img width="100" src="{{ $image }}" alt="image not uploaded">
                                               @endforeach
                                               @endif
                                               
                                               
                                               

                                            </th>
                                        </tr>
                                        @endif
                                        @if($order->status>2)
                                        <tr>
                                            <th>Signature</th>
                                            <th><img width="100" src="{{ $order->signature }}" alt="Image Not Uploaded">  </th>
                                            <th>Completion Notes</th>
                                            <th>:
                                               {{$order->completion_notes}}
                                            </th>
                                        </tr>
                                        @endif
                                    </thead>

                                </table>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
            <div class="order-totel-details">
                <div class="card">
                    <div class="card-body">

                        <div class="row">
                            <div class="col-xl-12 col-lg-12 col-md-12 col-sm-12 mb-3">
                                <h4>Order Details</h4>
                                
                                <div class="delivery-status-block">
                                <table class="table table-condensed table-striped" id="example2">
                                    <thead>
                                        <tr>
                                        <th>#</th>
                                        <th>Order Type</th>
                                        <th>Image</th>
                                        <th>Name</th>
                                        <th>Quantity</th>
                                        <th>Total</th>
                                        <th>Payment Method</th>
                                        <th>Car Details</th>
                                        </tr>
                                    </thead>
                                    <tbody>
                                        <?php $i=0; ?>
                                        @foreach($order->order??[] as $service) 
                                            <?php $i++;
                                            
                                            $order_types=[1=>'Service',2=>'Product'];?>
                                            
                                            <tr>
                                                <td>{{$i}}</td>
                                                <td>{{$order_types[$service->item_type]}}</td>
                                                <td>  
                                                @if($service->item_type==1)
                                                <span>
                                                                @if (isset($service->service->image) && $service->service->image != '')
                                                                    <img id="image-preview" style="width:100px; height:90px;"
                                                                        class="img-responsive mb-2" data-image="{{ asset($service->service->image) }}"
                                                                        src="{{ asset($service->service->image) }}">
                                                                @endif
                                                                </span>
                                                                @else
                                                                 <span>
                                                                @if ($service->product->images->first() && $service->product->images->first() != '')
                                                                    <img id="image-preview" style="width:100px; height:90px;"
                                                                        class="img-responsive mb-2" data-image="{{$service->product->images->first()->image_name }}"
                                                                        src="{{ $service->product->images->first()->image_name }}">
                                                                @endif
                                                                </span>
                                                                @endif
                                                                </td>
                                                <td>
                                                     @if($service->item_type==1)
                                                    {{$service->service->name??'N/A'}}
                                                    ( {{$service->booking_date??'N/A'}} {{$service->time_slot??'N/A'}} )
                                                      @if($order->status != 4 && $order->status!= 3 )
                                                    <button type="button" 
                                                        class="btn btn-sm btn-outline-primary ml-1 update-slot-btn"
                                                        data-id="{{ $service->id }}"
                                                        data-date="{{ $service->booking_date }}"
                                                        data-time="{{ $service->time_slot }}"
                                                        data-toggle="modal" 
                                                        data-target="#updateSlotModal">
                                                        <i class="fa fa-clock"></i> Update
                                                    </button>
                                                    @endif
                                                    @else
                                                    {{$service->product->product_name??'N/A'}}
                                                    @endif
                                                </td>
                                                <td>
                                                    {{$service->quantity}}
                                                </td>
                                                <td>
                                                    {{$service->price}}
                                                </td>
                                                <td>
                                                    @if($order->payment_mode=='3')
                                                    Cash
                                                     @elseif($order->payment_type=='3')
                                                    Apple
                                                    @else
                                                    {{$service->is_membership_credit?'Subscription':'Card'}}
                                                    @endif
                                                    
                                                </td>
                                                
                                                <td>
                                                    @if(!empty($service->car))
                                                        {{$service->car->manufacturer->name??''}}<br>
                                                        {{$service->car->model->model??''}}<br>
                                                        {{$service->car->color->name??''}}<br>
                                                        {{$service->car->state_data->name??''}}<br>
                                                        {{$service->car->year??''}} {{$service->car->plate_number??''}}<br>
                                                    @endif
                                                </td>
                                                
                                            </tr>
                                           
                                        @endforeach
                                    </tbody>
                                </table>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
            

            <div class="order-totel-details">
                <div class="card">
                    <div class="card-body">

                        <div class="row">
                            <div class="col-xl-12 col-lg-12 col-md-12 col-sm-12 mb-3">
                                <h4>Location</h4>
                                
                                <div class="delivery-status-block">
                                <div id="map"></div>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
            
        </div>
    </div>
    <!-- Modal -->
    <div class="modal fade" id="assignNinjaModal" tabindex="-1" role="dialog" aria-labelledby="assignNinjaModalLabel" aria-hidden="true">
                                    <div class="modal-dialog" role="document">
                                        <div class="modal-content">
                                            @if(!$order->driver)
                                            <div class="modal-header">
                                                <h5 class="modal-title" id="assignNinjaModalLabel">Assign Staff</h5>
                                                <button type="button" class="close" data-dismiss="modal" aria-label="Close">
                                                    <span aria-hidden="true">&times;</span>
                                                </button>
                                            </div>
                                            @endif
                                            <div class="modal-body">
                                                <form id="assignNinjaForm">
                                                    <input type="hidden" name="order_id" value="{{ $order->order_id }}">
                                                    <div class="form-group">
                                                        <label for="ninjaSelect">Select Staff</label>
                                                        <select class="form-control" id="ninjaSelect" name="ninja_id">
                                                            <option value="">-- Select Staff --</option>
                                                            @foreach($ninjas as $ninja)
                                                                <option value="{{ $ninja->id }}" {{ isset($order->driver) && $order->driver->id == $ninja->id ? 'selected' : '' }}>
                                                                    {{ $ninja->name }}
                                                                </option>
                                                            @endforeach
                                                        </select>
                                                    </div>
                                                    <button type="submit" class="btn btn-primary">Assign</button>
                                                </form>
                                            </div>
                                        </div>
                                    </div>
                                </div>



<!-- ========================= -->
<!-- Update Booking Slot Modal -->
<!-- ========================= -->
<div class="modal fade" id="updateSlotModal" tabindex="-1" role="dialog" aria-labelledby="updateSlotModalLabel" aria-hidden="true">
  <div class="modal-dialog" role="document">
    <div class="modal-content">
      <div class="modal-header bg-primary text-white">
        <h5 class="modal-title" id="updateSlotModalLabel">Update Booking Date & Time</h5>
        <button type="button" class="close text-white" data-dismiss="modal" aria-label="Close">
          <span aria-hidden="true">&times;</span>
        </button>
      </div>

      <div class="modal-body">
        <form id="updateSlotForm">
            @csrf
            <input type="hidden" name="order_product_id" id="order_product_id">

            <!-- Current Slot -->
            <div class="form-group">
                <label><strong>Current Slot:</strong></label>
                <div class="alert alert-info p-2 mb-3" id="currentSlotText">N/A</div>
                <div id="updateSlotMessage" class="alert alert-warning" style="display:none;"></div>
            </div>

            <!-- New Booking Date -->
            <div class="form-group">
                <label>New Booking Date</label>
                <input type="date" name="booking_date" id="booking_date" class="form-control" 
                       min="{{ date('Y-m-d') }}">
            </div>

            <!-- New Booking Time -->
            <div class="form-group">
                <label>New Booking Time</label>
                <input type="time" name="booking_time" id="booking_time" class="form-control">
            </div>

           

            <button type="submit" class="btn btn-primary btn-block">Update Slot</button>
        </form>
      </div>
    </div>
  </div>
</div>



@stop

@section('script')
<script src="https://cdnjs.cloudflare.com/ajax/libs/moment.js/2.29.4/moment.min.js"></script>

    <script src="{{ asset('') }}admin_assets/plugins/table/datatable/datatables.js"></script>
    <script>
        $('body').off('click', '[data-role="status-change"]');
        $('body').on('click', '[data-role="status-change"]', function(e) {
            e.preventDefault();
            var msg = $(this).data('message') || 'Are you sure that you want to change status?';
            var href = $('.ord_list').attr('data-href');
            var detailsid = $('.ord_list').attr('data-detailsid');
            var statusid = $(this).attr('data-st');
            var title = $(this).data('title') || 'Confirm Status Change';

            App.confirm(title, msg, function() {
                var ajxReq = $.ajax({
                    url: href,
                    type: 'POST',
                    dataType: 'json',
                    data: {
                        "_token": "{{ csrf_token() }}",
                        "detailsid": detailsid,
                        "statusid": statusid,
                    },
                    success: function(res) {
                        if (res['status'] == 1) {
                            App.alert(res['message'] || 'Status changed successfully',
                                'Success!');
                            setTimeout(function() {
                                window.location.reload();
                            }, 1500);

                        } else {
                            App.alert(res['message'] || 'Unable to change the record.',
                                'Failed!');
                        }
                    },
                    error: function(jqXhr, textStatus, errorMessage) {

                    }
                });
            });

        });


        $('body').off('click', '[data-role="cancel-order"]');
        $('body').on('click', '[data-role="cancel-order"]', function(e) {
            e.preventDefault();
            var msg = $(this).data('message') || 'Are you sure that you want to cancel this order?';
            var href = $(this).attr('href');
            var order_id = $(this).attr('order_id');
            var title = 'Confirm Cancel Order';

            App.confirm(title, msg, function() {
                var ajxReq = $.ajax({
                    url: href,
                    type: 'POST',
                    dataType: 'json',
                    data: {
                        "_token": "{{ csrf_token() }}",
                        "order_id": order_id,
                    },
                    success: function(res) {
                        if (res['status'] == 1) {
                            App.alert(res['message'], 'Success!');
                            setTimeout(function() {
                                window.location.reload();
                            }, 1500);

                        } else {
                            App.alert(res['message'],
                                'Failed!');
                        }
                    },
                    error: function(jqXhr, textStatus, errorMessage) {

                    }
                });
            });

        });
        $('#assignNinjaForm').on('submit', function(e) {
            e.preventDefault();
            var form = $(this);
            var actionUrl = "{{ url('admin/order/assign_ninja') }}";
            var formData = form.serialize();

            $.ajax({
                url: actionUrl,
                type: 'POST',
                dataType: 'json',
                data: formData,
                headers: {
                    'X-CSRF-TOKEN': "{{ csrf_token() }}"
                },
                success: function(res) {
                    if (res['status'] == 1) {
                        App.alert(res['message'] || 'Staff assigned successfully', 'Success!');
                        setTimeout(function() {
                            window.location.reload();
                        }, 1500);
                    } else {
                        App.alert(res['message'] || 'Unable to Assign Staff.', 'Failed!');
                    }
                },
                error: function(jqXhr, textStatus, errorMessage) {
                    App.alert('An error occurred while assigning staff.', 'Error!');
                }
            });
        });


       



            function initMap() {
                @if(!empty($address) && isset($address->latitude) && isset($address->longitude))
               var uluru = {lat: {{ (float)$address->latitude ?? '' }}, lng: {{ (float)$address->longitude ?? ''}}};
                var map = new google.maps.Map(document.getElementById('map'), {
                    zoom: 17,
                    center: uluru
                    // You can set more attributes value here like map marker icon etc
                });
                var marker = new google.maps.Marker({
                    position: uluru,
                    map: map
                });
                @else
                    // If address not available, show default map (e.g. city center)
                    var defaultLocation = { lat: 25.2048, lng: 55.2708 }; // Dubai fallback example
                    var map = new google.maps.Map(document.getElementById('map'), {
                        zoom: 10,
                        center: defaultLocation
                    });
                @endif
            }
</script>

<script>
$(document).on('click', '.update-slot-btn', function () {
    let id = $(this).data('id');
    let date = $(this).data('date');
    let time = $(this).data('time');
    

 

   // const time24 = convertTo24HourFormat(time);

    // Fill modal fields
    $('#order_product_id').val(id);
    $('#booking_date').val(date);
    $('#booking_time').val(time);
    $('#currentSlotText').text((date ?? 'N/A') + ' ' + (time ?? ''));

    let today = moment().startOf('day');
    let bookingDate = moment(date, "YYYY-MM-DD").startOf('day');

    if (bookingDate.isBefore(today)) {
        $('#updateSlotMessage')
            .text('⚠️ This booking date has already passed. You cannot update it.')
            .show();

        // Disable form inputs except close button
        $('#updateSlotForm :input').prop('disabled', true);
    } else {
        $('#updateSlotMessage').hide();
        $('#updateSlotForm :input').prop('disabled', false);
    }
});

// Submit form via AJAX
$('#updateSlotForm').on('submit', function(e) {
    e.preventDefault();

    $.ajax({
        url: "{{ route('admin.order.update-slot') }}",
        type: 'POST',
        data: $(this).serialize(),
        dataType: 'json',
        success: function(res) {
            if (res.status == 1) {
                App.alert(res.message,'Success!');
                $('#updateSlotModal').modal('hide');
                setTimeout(() => location.reload(), 1500);
            } else {
                toastr.error(res.message,'Failed!');
            }
        },
        error: function() {
          App.alert('Something went wrong. Please try again.', 'Error!');
        }
    });
});
</script>

<script async defer src="https://maps.googleapis.com/maps/api/js?key={{ env('GOOGLE_MAPS_API_KEY') }}&callback=initMap"></script>
@stop
