@extends('admin.template.layout')

@section('header')
    <link rel="stylesheet" type="text/css" href="{{ asset('') }}admin_assets/plugins/table/datatable/datatables.css">
    <link rel="stylesheet" type="text/css"
        href="{{ asset('') }}admin_assets/plugins/table/datatable/custom_dt_customer.css">
@stop


@section('content')
    <div class="order-detail-page">
        <div class="dataTables_wrapper container-fluid dt-bootstrap4">
            



            <div class="order-totel-details">
                <div class="card">
                    <div class="card-body">
                        <div class="col-sm-12">
                            <?php $ordernumber = $datamain->request_id ?>
                            <h4 style="display:inline-block">Request NO: {{ $ordernumber }} </h4>
                            @if($datamain->status >= config('global.order_status_dispatched') && !empty($datamain->inspection_report))
                            <a href="{{$datamain->inspection_report}}" style="display:inline-block;float:right" target="_blank"><button class="btn btn-warning mb-4 ml-2 btn-rounded" type="submit">Download Inspection Report</button></a>
                            
                                {{--<form style="display:inline-block;float:right" action="{{ route('admin.download.file', ['filename' => $datamain->inspection_report]) }}" method="get">
                                    @csrf
                                    <button class="btn btn-warning mb-4 ml-2 btn-rounded" type="submit">Download Inspection Report</button>
                                </form> --}}
                            @endif
                            @if($datamain->status == config('global.order_status_dispatched'))
                            <button style="float:right" type="button" class="btn btn-primary" data-toggle="modal" data-target="#quotationModal">
                                Upload Inspection Report
                            </button>
                            @endif
                            <div class="table-responsive">
                                <table width="100%">
                                    <thead>
                                        <tr>
                                            <th>Request No.</th>
                                            <th>: {{ $ordernumber }}</th>
                                            <th>Created on.</th>
                                            <th>: {{ get_date_in_timezone($datamain->created_at, 'd-M-Y h:i A') }} </th>
                                            
                                        </tr>
                                        <tr>
                                            <th>Status</th>
                                            <th>: {{status($datamain->status)}}</th>
                                            <th>Customer name</th>
                                            <th>: {{$datamain->customer_details->name}}</th>
                                        </tr>

                                        <tr>

                                            <th>Location</th>
                                            <th>: {{$datamain->location}}</th>
                                            <th>Customer Contact</th>
                                            <th>: {{$datamain->customer_details->dial_code}} {{$datamain->customer_details->phone}}</th>
                                        </tr>
                                      
                                        <tr>
                                            <th>Vehicle</th>
                                            <th>: {{ $datamain->vehicle_details->plate_number ?? '' }}<br>
                                            {{ $datamain->vehicle_details->name ?? '' }} - {{ $datamain->vehicle_details->model ?? '' }} - {{ $datamain->vehicle_details->year ?? '' }}<br>
                                            {{ $datamain->vehicle_details->chassis_number ?? '' }}</th>
                                            <th>@if(!empty($datamain->vehicle_details->image))
                                            <img src="{{$datamain->vehicle_details->image}}" style="width:100px;height:100px;object-fit:cover;">
                                                @endif</th>
                                            <th>
                                            </th>
                                            
                                        </tr>
                                        <tr>
                                            <th>Technician</th>
                                            <th>: {{ $datamain->technician_details->name ?? '' }}<br>
                                            {{ $datamain->technician_details->dial_code ?? '' }} - {{ $datamain->technician_details->phone ?? '' }}<br>
                                            {{ $datamain->technician_details->specialization ?? '' }}<br>
                                            <th>@if(!empty($datamain->technician_details->user_image))
                                            <img src="{{$datamain->technician_details->user_image}}" style="width:100px;height:100px;object-fit:cover;">
                                                @endif</th>
                                            <th>
                                            </th>
                                            
                                        </tr>
                                        <tr>
                                            <th>Date and Time slot</th>
                                            <th>: {{date('F d, Y', strtotime($datamain->slot_date))}}</th>
                                            <th>{{$datamain->time_slot}}</th>
                                            <th></th>
                                        </tr>
                                     
                                        <tr>
                                            <th>Inspection Charge </th>
                                            <th>: {{ number_format($settings->inspection_charge, 2, '.', '') }}</th>
                                            @if($datamain->payment_type != 0)
                                            <th>Payment Mode</th>
                                            <th>:

                                                @if($datamain->payment_type==2)
                                                    Card
                                                @endif  
                                                @if($datamain->payment_type==3)
                                                    Apple Pay
                                                @endif 
                                                @if($datamain->payment_type==4)
                                                    Google Pay
                                                @endif 

                                            </th>
                                            @endif
                                        </tr>
                                       
                                        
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
                                <h4>Inspection Requests Status
                                    @if($datamain->status == 0)
                             
                                        <button @if($datamain->status < config('global.order_status_accepted')) data-role="accept-request" data-st="{{config('global.order_status_accepted')}}" @endif class="btn btn-warning mb-4 ml-2 btn-rounded">Accept</button>
                                      
                                    @endif
                                    @if($datamain->status == 1)
                                      
                                        <button  @if($datamain->status < config('global.order_status_ready_for_delivery')) data-role="status-change" data-st="{{config('global.order_status_ready_for_delivery')}}" @endif class="btn btn-warning mb-4 ml-2 btn-rounded">Under Process </button>
                                      
                                    @endif  
                                    @if($datamain->status == config('global.order_status_ready_for_delivery'))
                                      
                                        <button  @if($datamain->status < config('global.order_status_dispatched')) data-role="status-change" data-st="{{config('global.order_status_dispatched')}}" @endif class="btn btn-warning mb-4 ml-2 btn-rounded">Complete </button>
                                      
                                    @endif  

                                </h4>
                                
                            <div class="delivery-status-block">
                                <ul class="list-unstyled ord_list" data-href="{{url('admin/inspection_requests/change_status')}}" data-detailsid="{{$datamain->id}}">
                                    <li class="pending @if($datamain->status >= config('global.order_status_pending')) active @endif">
                                        <button @if($datamain->status != config('global.order_status_pending'))  data-st="{{config('global.order_status_pending')}}" @endif  class="btn-design">Pending</button>
                                    </li>
                                   @if($datamain->status < 5)
                                    <li class="accepted @if($datamain->status >= config('global.order_status_accepted')) active @endif">
                                        <button @if($datamain->status < config('global.order_status_accepted')) data-role="status-change1" data-st="{{config('global.order_status_accepted')}}" @endif class="btn-design">Accepted</button>
                                    </li>
                                    <li class="ready-for-delivery @if($datamain->status >= config('global.order_status_ready_for_delivery')) active @endif">
                                        <button  @if($datamain->status < config('global.order_status_ready_for_delivery')) data-role="status-change1" data-st="{{config('global.order_status_ready_for_delivery')}}" @endif class="btn-design">Under Process</button>
                                    </li>

                                    <li class="dispatched @if($datamain->status >= config('global.order_status_dispatched')) active @endif">
                                        <button @if($datamain->status < config('global.order_status_dispatched')) data-role="status-change1" data-st="{{config('global.order_status_dispatched')}}" @endif  class="btn-design">Completed</button>
                                    </li>
                                    @else
                                    <li class="cancelled active">
                                        <button class="btn-design">Canceled</button>
                                    </li>
                                    @endif
                                    
                                   
                
                                </ul>
                           </div>
    
                        </div>
                           
                        </div>

                        <div class="order-page-infomatics">
                           
                                {{-- <div class="cancel_btn">
                                    <button class="cancel-selection" data-role="cancel-order"
                                        href="{{ url('admin/order/cancel_order') }}"
                                        order_id="{{ $list[0]->order_id }}">Cancel Order</button>
                                </div> --}}
                         
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <div id="acceptModal" class="modal fade" role="dialog">
  <div class="modal-dialog">

    <!-- Modal content-->
    <div class="modal-content">
      <div class="modal-header">
      <h4 class="modal-title">Accept Inspection requests</h4>
        <button type="button" class="close" data-dismiss="modal">&times;</button>
       
      </div>
      <form method="post" id="accept-form" action="{{ url('admin/inspection_requests/change_status_accept') }}" enctype="multipart/form-data" data-parsley-validate="true">
      <div class="modal-body">
      @csrf()
      <input type="hidden" value="{{$datamain->id}}" name="request_id">
                        <div class="col-sm-12 col-xs-12">
                            <div class="form-group">
                                <label>Visitation Fee <span
                                        style="color:red;">*<span></span></span></label>
                                <input type="text" class="form-control" data-jqv-maxlength="7" name="visitation_fee"
                                    value="" oninput="validateNumber(this);" required
                                    data-parsley-required-message="Enter Visitation Fee">
                            </div>
                        </div>
                       
                   
      </div>
      <div class="modal-footer">
      <button type="button" class="btn btn-default" data-dismiss="modal">Close</button>
      <button type="submit" class="btn btn-success">Accept</button>
        
      </div>
                                </form>
    </div>

  </div>
</div>

<!-- Modal -->
<div class="modal fade" id="quotationModal" tabindex="-1" role="dialog" aria-labelledby="exampleModalLabel" aria-hidden="true">
    <div class="modal-dialog" role="document">
        <div class="modal-content">
            <div class="modal-header">
                <h5 class="modal-title" id="exampleModalLabel">Inspection Report</h5>
                <button type="button" class="close" data-dismiss="modal" aria-label="Close">
                    <span aria-hidden="true">&times;</span>
                </button>
            </div>
            <div class="modal-body">
                <!-- Quotation Form -->
                <form id="quotationForm" enctype="multipart/form-data">
                    @csrf
                    <input type="hidden" name="id" value="{{$datamain->id}}">
                    
                    <div class="form-group">
                        <label for="quotationFile">Inspection File (pdf,png,jpg,jpeg):</label>
                        <input type="file" class="form-control" id="quotationFile" name="inspection_file" accept=".pdf, .png, .jpg, .jpeg" required>
                    </div>
                </form>
            </div>
            <div class="modal-footer">
                <button type="button" class="btn btn-secondary" data-dismiss="modal">Close</button>
                <button type="button" class="btn btn-primary" onclick="submitInspectionForm()">Submit</button>
            </div>
        </div>
    </div>
</div>
@stop

@section('script')
    <script src="{{ asset('') }}admin_assets/plugins/table/datatable/datatables.js"></script>
    <script>
        function submitInspectionForm() {
            // You can perform validation here before submitting the form

            // Submit the form using AJAX
            $.ajax({
                url: '{{ route("admin.store.inspection") }}',
                type: 'POST',
                data: new FormData($('#quotationForm')[0]),
                processData: false,
                contentType: false,
                success: function(response) {
                    // Handle success, e.g., close the modal, show a success message
                    
                    $('#quotationModal').modal('hide');
                    if(response.status == 200){
                        App.alert("Inspection stored successfully", 'Success!');
                        setTimeout(function() {
                                window.location.reload();
                            }, 1500);
                    }else{
                        App.alert("something went wrong", 'Error!');
                    }
                    
                    // Add your success handling code here
                },
                error: function(error) {
                    // Handle errors, e.g., display error messages
                    console.log(error);
                    // Add your error handling code here
                }
            });
        }
         $('body').off('click', '[data-role="accept-request"]');
        $('body').on('click', '[data-role="accept-request"]', function(e) {
            // $('#acceptModal').modal('show');
            e.preventDefault();
            var msg = $(this).data('message') || 'Are you sure that you want to change status?';
            
            var request_id = "{{$datamain->id}}";
            var statusid = $(this).attr('data-st');
            var title = $(this).data('title') || 'Confirm Status Change';

            App.confirm(title, msg, function() {
                var ajxReq = $.ajax({
                    url: "{{ url('admin/inspection_requests/change_status_accept') }}",
                    type: 'POST',
                    dataType: 'json',
                    data: {
                        "_token": "{{ csrf_token() }}",
                        "request_id": request_id,
                        "statusid": statusid,
                        "visitation_fee": "{{$settings->inspection_charge}}",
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
        var validNumber = new RegExp(/^\d*\.?\d*$/);
var lastValid = 0;
function validateNumber(elem) {
  if (validNumber.test(elem.value)) {
    lastValid = elem.value;
  } else {
    elem.value = lastValid;
  }
}

App.initFormView();
$('body').off('submit', '#accept-form');
$('body').on('submit', '#accept-form', function(e) {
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
                    window.location.href = App.siteUrl('/admin/inspection_requests_details/{{$datamain->id}}');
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
    </script>
@stop
