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
                            <th>Rating Title  </th>
                            <th>Cust ID</th>
                            <th>Customer Name  </th>
                             <th>Product ID </th>
                             <th>Product name </th>
                             <th>Order ID</th>
                            <th>Date</th>
                            <th>Rating</th>
                            <th>Reviews</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php $i = 0; ?>
                        @foreach ($reviews as $review)
                            <?php $i++; ?>
                            <tr>
                                <td>{{ $i }}</td>
                                <td>{{$review->title}}</td>
                                <td>{{ config('global.sale_order_prefix').date(date('Ymd', strtotime($review->customer->created_at))).$review->customer->id }}</td>
                                <td>{{$review->customer->name}}</td>
                                    <td>
                                        @if ($review->product)
                                        {{ config('global.sale_order_prefix').date(date('Ymd', strtotime($review->product->created_at))).$review->product->id }}
                                        @endif
                                        
                                    </td>
                                    <td>
                                        @if ($review->product)
                                        {{$review->product->product_name }}
                                        @endif
                                        
                                    </td>
                                    <td>
                                        
                                        {{ config('global.sale_order_prefix').date(date('Ymd', strtotime($review->order->created_at))).$review->order_id }}
                                        
                                    </td>
                                    
                              
                                 <td>{{web_date_in_timezone($review->created_at,'d-M-Y h:i A')}}</td>
                                 <td>{!! $review->rating !!}</td>
                                    <td>{!! $review->comment !!}</td> 
                                

                            </tr>
                            
                        @endforeach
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
