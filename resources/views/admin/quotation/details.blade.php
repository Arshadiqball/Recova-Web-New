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
                            @if(!empty($datamain->quotation_file))
                            <a target="_blank" style="display:inline-block;float:right" download href="{{$datamain->quotation_file}}"><button class="btn btn-warning mb-4 ml-2 btn-rounded" type="submit">Download Quotation Report</button></a>
                                @endif
                            @if(!empty($datamain->inspection_report))
                            <a target="_blank" style="display:inline-block;float:right"  href="{{$datamain->inspection_report}}"><button class="btn btn-warning mb-4 ml-2 btn-rounded" type="submit">Download Inspection Report</button></a>
                                
                                @if($datamain->quotation_status == 2)
                                <button style="float:right;" type="button" class="btn btn-primary" data-toggle="modal" data-target="#quotationModal">
                                @if($datamain->quotation_price) Update Quotation @else Upload Quotation @endif
                            </button>
                            @endif
                            @endif
                            
                            <div class="table-responsive">
                                <table width="100%">
                                    <thead>
                                        <tr>
                                            <th>Request No.</th>
                                            <th>: {{ $ordernumber }}</th>
                                            <th>Created on.</th>
                                            <th>: {{ get_date_in_timezone($datamain->created_at, 'F d, Y h:i A') }} </th>
                                            
                                        </tr>
                                        <tr>
                                            <th>Status</th>
                                            <th>: {{quote_status($datamain->quotation_status)}}</th>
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
                                            <th>Quoted Price </th>
                                            <th>: {{ number_format($datamain->quotation_price, 2, '.', '') }}</th>
                                            
                                        </tr>
                                       
                                        <tr>
                                            @if($datamain->quote_payment_type != 0)
                                            <th>Payment Mode</th>
                                            <th>:

                                                @if($datamain->quote_payment_type==2)
                                                    Card
                                                @endif  
                                                @if($datamain->quote_payment_type==3)
                                                    Apple Pay
                                                @endif 
                                                @if($datamain->quote_payment_type==4)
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
                                <h4>Quotation Requests Status
                                    @if($datamain->quotation_status == 1)
                             
                                        <button @if($datamain->quotation_status < 2) data-toggle="modal" data-target="#quotationModal" data-st="2" @endif class="btn btn-warning mb-4 ml-2 btn-rounded">Make Quote</button>
                                      
                                    @endif
                                    @if($datamain->quotation_status == 2)
                                      
                                        <button  @if($datamain->quotation_status < 3) data-role="status-change" data-st="3" @endif class="btn btn-warning mb-4 ml-2 btn-rounded">Under Process </button>
                                      
                                    @endif  
                                    @if($datamain->quotation_status == 3)
                                      
                                        <button  @if($datamain->quotation_status < 4) data-role="status-change" data-st="4" @endif class="btn btn-warning mb-4 ml-2 btn-rounded">Complete </button>
                                      
                                    @endif  

                                </h4>
                                
                            <div class="delivery-status-block">
                                <ul class="list-unstyled ord_list" data-href="{{url('admin/quotation_requests/change_status')}}" data-detailsid="{{$datamain->id}}">
                                    <li class="pending @if($datamain->quotation_status >= 1) active @endif">
                                        <button @if($datamain->quotation_status != 1)  data-st="1" @endif  class="btn-design">Pending</button>
                                    </li>

                                    @if($datamain->quotation_status < 5)
                                
                                    <li class="accepted @if($datamain->quotation_status >= 2) active @endif">
                                        <button @if($datamain->quotation_status < 2) data-role="status-change1" data-st="2" @endif class="btn-design">Quote Made</button>
                                    </li>
                                    <li class="ready-for-delivery @if($datamain->quotation_status >= 3) active @endif">
                                        <button  @if($datamain->quotation_status < 3) data-role="status-change1" data-st="3" @endif class="btn-design">Under Process</button>
                                    </li>

                                    <li class="dispatched @if($datamain->quotation_status >= 4) active @endif">
                                        <button @if($datamain->quotation_status < 4) data-role="status-change1" data-st="4" @endif  class="btn-design">Completed</button>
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
    <!-- Modal -->
<div class="modal fade" id="quotationModal" tabindex="-1" role="dialog" aria-labelledby="exampleModalLabel" aria-hidden="true">
    <div class="modal-dialog" role="document">
        <div class="modal-content">
            <div class="modal-header">
                <h5 class="modal-title" id="exampleModalLabel">Make Quotation</h5>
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
                        <label for="quotationPrice">Quotation Price:</label>
                        <input type="text" class="form-control" id="quotationPrice" value="{{$datamain->quotation_price}}" name="quotation_price" required>
                    </div>
                    <div class="form-group">
                        <label for="quotationFile">Quotation File (pdf,png,jpg,jpeg):</label>
                        <input type="file" class="form-control" id="quotationFile" name="quotation_file" accept=".pdf, .png, .jpg, .jpeg" required>
                    </div>
                </form>
            </div>
            <div class="modal-footer">
                <button type="button" class="btn btn-secondary" data-dismiss="modal">Close</button>
                <button type="button" class="btn btn-primary" onclick="submitQuotationForm()">Submit</button>
            </div>
        </div>
    </div>
</div>
@stop

@section('script')

    <script src="{{ asset('') }}admin_assets/plugins/table/datatable/datatables.js"></script>
    <script>
        
         function submitQuotationForm() {
            // You can perform validation here before submitting the form

            // Submit the form using AJAX
            $.ajax({
                url: '{{ route("admin.store.quotation") }}',
                type: 'POST',
                data: new FormData($('#quotationForm')[0]),
                processData: false,
                contentType: false,
                success: function(response) {
                    // Handle success, e.g., close the modal, show a success message
                    
                    $('#quotationModal').modal('hide');
                    if(response.status == 200){
                        App.alert("Quotation stored successfully", 'Success!');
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
                    url: "{{ url('admin/quotation_requests/change_status_accept') }}",
                    type: 'POST',
                    dataType: 'json',
                    data: {
                        "_token": "{{ csrf_token() }}",
                        "request_id": request_id,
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
        
        
    </script>
@stop
