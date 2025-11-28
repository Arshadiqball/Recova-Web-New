@extends('admin.template.layout')

@section('header')
    <link rel="stylesheet" type="text/css" href="{{ asset('') }}admin-assets/plugins/table/datatable/datatables.css">
    <link rel="stylesheet" type="text/css"
        href="{{ asset('') }}admin-assets/plugins/table/datatable/custom_dt_customer.css">
@stop

@section('content')
    <div class="card mb-5">
        
        <div class="card-body">
            <div class="table-responsive">
                <table class="table table-condensed table-striped" id="example2">
                    <thead>
                        <tr>
                            <th>#</th>
                            <th>SubScription Name  </th>
                            <th>SubScription ID</th>
                            <th>Service/Remaining Quantity  </th>
                             <th>Price</th>
                            <th>Expiry Date</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php $i = 0; ?>
                        @if($memberships->first())
                        @foreach ($memberships as $membership)
                            <?php $i++; ?>
                            <tr>
                                <td>{{ $i }}</td>
                                <td>{{$membership->name}}</td>
                                <td>{{ config('global.sale_order_prefix').date(date('Ymd', strtotime($membership->created_at))).$membership->id }}</td>
                                <td>
                                    @if($membership->services->first())
                                    @foreach($membership->services as $service)
                                    <strong>{{ $service->name }}</strong>:{{$service->quantity}}
                                    <br>
                                    @endforeach
                                    @endif
                                </td>
                                <td>{{$membership->total_price}}</td>
                                   
                                    
                              
                                 <td>{{web_date_in_timezone($membership->expiry_date,'d-M-Y h:i A')}}</td>
                                

                            </tr>
                            
                        @endforeach
                        @endif
                    </tbody>
                </table>
            </div>
        </div>
    </div>
@stop

@section('script')
    <script src="{{ asset('') }}admin-assets/plugins/table/datatable/datatables.js"></script>
    <script>
        $('#example2').DataTable({
            "paging": true,
            "searching": true,
            "ordering": true,
            "info": true,
            "autoWidth": true,
            "responsive": true,
        });
    </script>
@stop
