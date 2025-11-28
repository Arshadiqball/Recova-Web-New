@extends('admin.template.layout')

@section('header')
    <link rel="stylesheet" type="text/css" href="{{ asset('') }}admin-assets/plugins/table/datatable/datatables.css">
    <link rel="stylesheet" type="text/css"
        href="{{ asset('') }}admin-assets/plugins/table/datatable/custom_dt_customer.css">
@stop

@section('content')
    <div class="card mb-5">
        @can('services-create')
        <div class="card-header">
            <a href="{{ url('admin/category/create') }}" class="btn-custom btn mr-2 mt-2 mb-2"><i class="fa-solid fa-plus"></i> Create Category</a>
            <a href="{{ url('admin/category/sort') }}" class="btn-custom btn mr-2 mt-2 mb-2"><i class="fa-solid fa-arrow-up-wide-short"></i> Sort</a>
        </div>
        @endcan
        <div class="card-body">
            <div class="table-responsive">
                <table class="table table-condensed table-striped" id="example2">
                    <thead>
                        <tr>
                            <th>#</th>
                            <th>Service ID</th>
                            <th>Service icon </th>
                             <th>Service Name</th>
                             <th>Description</th>
                             <th>Price</th>
                            <!-- <th>Category Name</th>
                            
                            <th>Image</th> -->
                            <th>Created On</th>
                            
                            
                            <th>Status</th>
                            
                            <th>Action</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php $i = 0; ?>
                        @foreach ($categories as $category)
                            <?php $i++; ?>
                            <tr>
                                <td>{{ $i }}</td>
                                <td>{{ config('global.sale_order_prefix').date(date('Ymd', strtotime($category->created_at))).$category->id }}</td>
                                <td><div class="d-flex align-items-center">
                                        <span>
                                        @if ($category->image != '')
                                            <img id="image-preview" style="width:100px; height:90px;"
                                                class="img-responsive mb-2" data-image="{{ asset($category->image) }}"
                                                src="{{ asset($category->image) }}">
                                        @endif
                                        </span>
                                       
                                    </div></td>
                                    <td><div class="d-flex align-items-center">
                                       
                                        <span class="ml-2">
                                            <a href="#" class="yellow-text">{{ $category->name }}</a>
                                            {{-- <span>{{ $category->parent_name }}</span> --}}
                                        </span>
                                    </div></td>
                                    <td>{!! $category->description !!}</td>
                                    <td>{{ $category->service_charge }}</td> 
                              
                                 <td>{{web_date_in_timezone($category->created_at,'d-M-Y h:i A')}}</td>
                                <td>
                                    <label class="switch s-icons s-outline  s-outline-warning mt-2 mb-2 mr-2">
                                        <input type="checkbox" class="change_status" data-id="{{ $category->id }}"
                                            data-url="{{ url('admin/category/change_status') }}"
                                            @if ($category->active) checked @endif>
                                        <span class="slider round"></span>
                                    </label>
                                </td>
                                
                                <td class="text-center">
                                    <div class="dropdown custom-dropdown">
                                        <a class="dropdown-toggle" href="#" role="button" id="dropdownMenuLink7"
                                            data-toggle="dropdown" aria-haspopup="true" aria-expanded="true">
                                            <i class="flaticon-dot-three"></i>
                                        </a>

                                        <div class="dropdown-menu" aria-labelledby="dropdownMenuLink7">
                                            @can('servuices-edit')
                                            <a class="dropdown-item"
                                                href="{{ url('admin/category/edit/' . $category->id) }}?view=1"><i
                                                    class="flaticon-pencil-1"></i> View</a>
                                            @endcan
                                            @can('services-edit')
                                            <a class="dropdown-item"
                                                href="{{ url('admin/category/edit/' . $category->id) }}"><i
                                                    class="flaticon-pencil-1"></i> Edit</a>
                                            @endcan

                                            @can('services-edit')
                                            <a class="dropdown-item"
                                                href="{{ url('admin/category/time_slote/' . $category->id) }}"><i
                                                    class="flaticon-pencil-1"></i> Time Slot</a>
                                            @endcan
                                            

                                            @can('services-delete')
                                            <a class="dropdown-item" data-role="unlink"
                                                data-message="Do you want to remove this category?"
                                                href="{{ url('admin/category/delete/' . $category->id) }}"><i
                                                    class="flaticon-delete-1"></i> Delete</a>
                                            @endcan
                                        </div>
                                    </div>
                                </td>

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
