@extends("admin.template.layout")

@section("header")
    <link rel="stylesheet" type="text/css" href="{{asset('')}}admin-assets/plugins/table/datatable/datatables.css">
    <link rel="stylesheet" type="text/css" href="{{asset('')}}admin-assets/plugins/table/datatable/custom_dt_customer.css">
@stop


@section("content")
<div class="card mb-5">
@if(check_permission('category','Create'))
        <div class="card-header">
           {{-- <a href="{{ url('admin/createrecoverybookings') }}" class="btn-custom btn mr-2 mt-2 mb-2"><i class="fa-solid fa-plus"></i> Create Booking</a>--}}
            
        </div>
        @endif
    <div class="card-body">
        <div class="table-responsive">

            <form method="get" id="search_form" action="{{ route('admin.recoverybookings.Recovery') }}" enctype="multipart/form-data" data-parsley-validate="true">
              <div class="row">

                <div class="col-md-3">
                        <div class="form-group"> 
                            <select name="customer" id="customer" class="form-control" data-parsley-required-message="Select a customer">
                                   <option value="">All</option> 
                                    @foreach($customers as $key => $customer) 
                                    <option  {{( $customer->id == $customer_id) ? 'selected':''}} value="{{ $customer->id }}" >{{ $customer->name ?? null }}</option>
                                    @endforeach
                            </select>
                        </div>
                    </div>


                    <div class="col-md-3">
                        <div class="form-group"> 
                            <input type="date" name="from_date" id="from_date" value="{{ $from_date }}" class="form-control" data-parsley-required-message="Select from_date"  max="{{ date('Y-m-d') }}">
                        </div>
                    </div>



                    <div class="col-md-3">
                        <div class="form-group"> 
                            <input type="date" name="to_date" id="to_date" value="{{ $to_date }}" class="form-control" data-parsley-required-message="Select to_date"  max="{{ date('Y-m-d') }}">
                        </div>
                    </div>


                    <div class="col-md-3">
                        <div class="form-group">  

                                <button type="submit" class="btn btn-primary">Search</button>
                                <a class="btn btn-secondary" id="reset">Reset</a>
                                <button type="submit" class="btn btn-info" id="export" name="export" value="1" >Export</button> 
                           
                        </div>
                    </div>
                </div>    
            </form>

            
        <table class="table table-condensed table-striped" id="example2">
            <thead>
                <tr>
                <th>Booking ID</th>
                <th>Service Name</th>
                <th>Customer Name</th>
                <th>Price</th>    
                <th>Booking Date</th>
                <th>Action</th>
                </tr>
            </thead>
            <tbody>
                <?php $i=0; ?>
                @foreach($mdels as $item) 
                    <?php $i++ ?>
                    <?php
                    
                    $customername = DB::table('users')->where('id', $item->user_id)->value('name');
                    $servicename = DB::table('services')->where('id', $item->service_id)->value('name');
                    ?>
                    <tr>
                        <td>{{$item->booking_id}}</td>
                        <td>{{$servicename}}</td>
                        <td>{{$customername??''}}</td>
                        <td>{{$item->price}}</td>
                        <td>{{web_date_in_timezone($item->created_at,'d-M-Y h:i A')}}</td>
                        <td class="text-center">
                                    <a href="{{ url('admin/bookings_details/' . $item->id) }}" class="btn btn-info btn-sm"></i> Details</a>
                        </td>
                        
                        
                    </tr>
                @endforeach
            </tbody>
        </table>
        </div>
    </div>
</div>
@stop

@section("script")
<script src="{{asset('')}}admin-assets/plugins/table/datatable/datatables.js"></script>
<script>
$('#example2').DataTable({
      "paging": true,
      "searching": true,
      "ordering": false,
      "info": true,
      "autoWidth": true,
      "responsive": true,
    });
    </script>

<script type="text/javascript">
        $(document).ready(function() {

        // Reset button click event
        $('#reset').on('click', function() { 
            $('#customer').val(''); 
            $('#from_date').val('');
            $('#to_date').val('');  
        });

    });

</script>


@stop