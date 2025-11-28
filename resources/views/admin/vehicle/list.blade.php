@extends("admin.template.layout")

@section("header")
    <link rel="stylesheet" type="text/css" href="{{asset('')}}admin-assets/plugins/table/datatable/datatables.css">
    <link rel="stylesheet" type="text/css" href="{{asset('')}}admin-assets/plugins/table/datatable/custom_dt_customer.css">
@stop


@section("content")
<div class="card mb-5">
    @if(check_permission('country','Create'))
    <div class="card-header"><a href="{{url('admin/vehicle/create?customer='.$customer_id)}}" class="btn-custom btn mr-2 mt-2 mb-2"><i class="fa-solid fa-plus"></i> Create Vehicle</a></div>
     
    @endif
    <div class="card-body">
        <div class="table-responsive">
        <table class="table table-condensed table-striped" id="example2">
            <thead>
                <tr>
                <th>#</th>
                <th>Details</th>
                <th>Make</th>
                <th>Model</th>
                <th>Year</th>
                <th>Country</th>
                <th>City</th>
                <th>Action</th>
                </tr>
            </thead>
            <tbody>
				@foreach($all as $item)
                <?php
                    
                    $country = DB::table('country')->where('id', $item->country_id)->value('name');
                    $city = DB::table('cities')->where('id', $item->city_id)->value('name');
                    $type = DB::table('vehicle_types')->where('id', $item->type_id)->value('model');
                    $color = DB::table('skin_colors')->where('id', $item->color_id)->value('name');
                    ?>
					<tr>
                      
						<td>{{$loop->iteration}}</td>
                        <td>
                            <div class="d-flex align-items-center">
                                <span>
                                    @if(!empty($item->image))
                                    <img src="{{asset($item->image)}}" style="width:60px;height:60px;object-fit:cover;" class="rounded-circle" alt="User">
                                    @endif
                                </span>
                                <span class="ml-3">
                                    <!-- <a href="#" class="yellow-color">Name : {{$item->name}}</a> -->
                                    <div>Plate Number : {{$item->plate_number}}</div>
                                    <!-- <div>Chassis Number: {{$item->chassis_number}}</div> -->
                                    <div>Plate Code : {{$item->plate_code}}</div>
                                    <div>Type : {{$type}}</div>
                                    <div>Color : {{$color}}</div>
                                    
                                </span>
                            </div>
                        </td>
                       
						<td>{{$item->manufacturer->name}}</td>
						<td>{{$item->model->model}}</td>
						<td>{{$item->year}}</td>
						<td>{{$country}}</td>
						<td>{{$city}}</td>
						<td><div class="dropdown custom-dropdown">
                                <a class="dropdown-toggle" href="#" role="button" id="dropdownMenuLink7" data-toggle="dropdown" aria-haspopup="true" aria-expanded="true">
                                    <i class="flaticon-dot-three"></i>
                                </a>

                                <div class="dropdown-menu" aria-labelledby="dropdownMenuLink7">
                                    @if(check_permission('customers','Edit'))
                                    <a class="dropdown-item" href="{{url('admin/vehicle/edit/'.$item->id)}}"><i class="flaticon-pencil-1"></i> Edit</a>
                                    @endif
                                    @if(check_permission('customers','Delete'))
                                    <a class="dropdown-item" data-role="unlink"
                                    data-message="Do you want to remove this Vehicle?"
                                    href="{{ url('admin/vehicle/delete/' . $item->id) }}"><i
                                        class="flaticon-delete-1"></i> Delete</a>
                                    @endif
                                </div>
                            </div></td>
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
      "ordering": true,
      "info": true,
      "autoWidth": true,
      "responsive": true,
    });
    </script>
@stop