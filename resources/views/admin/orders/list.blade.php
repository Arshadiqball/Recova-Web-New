@extends("admin.template.layout")

@section('header')
    <link rel="stylesheet" type="text/css" href="{{ asset('') }}admin_assets/plugins/table/datatable/datatables.css">
    <link rel="stylesheet" type="text/css"
        href="{{ asset('') }}admin_assets/plugins/table/datatable/custom_dt_customer.css">
@stop


@section('content')
    <div class="card">
         <div class="card-header"><a href="{{url('admin/manualbooking')}}" class="btn-custom btn mr-2 mt-2 mb-2"><i class="fa-solid fa-plus"></i> Create Booking</a></div>
        <div class="card-body">
            <div class="dataTables_wrapper container-fluid dt-bootstrap4">
                <form action="" method="get">
                    <div class="row">
                        <div class="col-md-3 form-group">
                            <label>Date From</label>
                            <input type="text" name="from" class="form-control flatpickr-input" autocomplete="off" value="{{ $from??'' }}">
                        </div>
                        <div class="col-md-3 form-group">
                            <label>Date To</label>
                            <input type="text" name="to" class="form-control flatpickr-input" autocomplete="off" value="{{ $to??'' }}">
                        </div>
                        <div class="col-md-3 form-group">
                            <label>Search Order ID</label>
                            <input type="text" name="order_id" class="form-control" autocomplete="off" value="{{ $order_id }}">
                        </div>
                       
                        <div class="col-md-3 form-group {{request('view_customer')==1?'d-none':''}}">
                            <label>Customer Name</label>
                            <input type="text" name="name" class="form-control" autocomplete="off" value="{{$name}}">
                        </div>

                        <input type="hidden" name="view_customer"  value="{{request('view_customer')}}">
                        <input type="hidden" name="show_report"  value="{{request('show_report')}}">
                        
                        @if(request('show_report')==1)
                        <div class="col-md-3 form-group">
                           
                               <select name="status" id="status" class="form-control">
                                    <option value="">Status</option>
                                   <option value="0" {{ request('status') == '0' ? 'selected' : '' }}>Pending</option>
                                    <option value="1" {{ request('status') == '1' ? 'selected' : '' }}>Accepted</option>
                                    <option value="3" {{ request('status') == '3' ? 'selected' : '' }}>Completed</option>
                                    <option value="4" {{ request('status') == '4' ? 'selected' : '' }}>Cancelled</option>
                                </select>
                            
                        </div>
                        @endif
                        @if(request('show_report')==1)
                        <button type="submit" value="Export" name="excel" class="btn btn-warning mb-4 ml-2 btn-rounded">Export</button>
                        @endif
                        <button type="submit" class="btn btn-warning mb-4 ml-2 btn-rounded">Search</button>
                        <a href="{{url('admin/orders')}}" class="btn btn-primary mb-4 ml-2 btn-rounded">Clear</a>
                    </div>
                </form>
                

                    

                    <div class="row mt-3 d-none">
                        <div class="col-sm-12 col-md-6">
                            <div class="dataTables_length" id="column-filter_length">
                            </div>
                        </div>

                        
                    </div>
                    <div class="table-responsive">
                    <table class="table table-condensed table-striped">
                        <thead>
                            <tr>
                                <th>#</th>
                                <th>Order No</th>
                                <th>Customer</th>
                                <th>Amount</th>
                                <th>Order Date</th>
                                <th>Status</th>
                                @if(check_permission('orders','Details'))
                                <th>Action</th>
                                @endif
                            </tr>
                        </thead>
                         <tbody>
                        @if ($list->total() > 0)
                       

                            <?php $i = $list->perPage() * ($list->currentPage() - 1); ?>
                            @foreach ($list as $item)
                                <?php   $i++; ?>
                                <tr>
                                    <td>{{ $i }}</td>
                                    <td>
                                        <?php echo config('global.sale_order_prefix').date(date('Ymd', strtotime($item->created_at))).$item->order_id; ?>
                                    </td>
                                    <td>{{ $item->name??$item->customer_name }}</td>
                                    <td><img src="{{ asset('') }}front_end/image/UAE_Dirham_Symbol.png" width="20" class="img-fluid" alt="AED" /> {{ $item->grand_total }}</td>
                                    <td>
                                        {{web_date_in_timezone($item->created_at,'d-M-Y h:i A')}}
                                    </td>
                                    <td>
                                        <span class="badge">{{ order_status($item->status) }} </span>
                                    </td>
                                    @if(check_permission('orders','Details'))
                                    <td class="text-center">
                                        <a href="{{ url('admin/order_details/' . $item->order_id) }}" class="btn btn-info btn-sm"></i> Details</a>
                                    </td>
                                    @endif
                                </tr>
                            @endforeach
                             @else
                             <tr><td colspan="12" align="center" class="pt-2 p-0">
                        
                        <div class="alert alert-warning">
                            <p>No Orders found</p>
                        </div>
                    </td>
                </tr>
                    @endif
                        </tbody>
                       
                    </table>
                </div>


                    <div class="col-sm-12 col-md-12 pull-right">
                        <div class="dataTables_paginate paging_simple_numbers" id="example2_paginate">
                            {!! $list->appends(request()->all())->links('admin.template.pagination') !!}
                        </div>
                    </div>

                
            </div>
        </div>
    </div>

   
@stop

@section('script')
    <script src="{{ asset('') }}admin_assets/plugins/table/datatable/datatables.js"></script>
    <script>
        
    </script>
@stop