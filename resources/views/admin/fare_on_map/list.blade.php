@extends('admin.template.layout')
@section('header')
    <link rel="stylesheet" href="https://cdn.datatables.net/2.3.2/css/dataTables.dataTables.min.css">
@endsection
@section('content')
    <div class="row">
        <div class="col-lg-12">
            <div class="card" id="orderList">
                <div class="card-header border-0">
                    <div class="row align-items-center gy-3">
                        <div class="col-sm">
                            <h5 class="card-title mb-0">Location On Map</h5>
                        </div>
                        <div class="col-sm-auto">
                            @can('location_on_map-create')
                            <div class="d-flex gap-1 flex-wrap">
                                <a type="button" class="btn btn-primary add-btn" href="{{ route('admin.polygon_map.create') }}" ><i class="ri-add-line align-bottom me-1"></i>Create  New</a>
                                <button class="btn btn-soft-danger" id="remove-actions" onClick="deleteMultiple()"><i class="ri-delete-bin-2-line"></i></button>
                            </div>
                            @endcan
                        </div>
                    </div>
                </div>
                <div class="card-body border border-dashed border-end-0 border-start-0">
                    <form>
                        <div class="row g-3">
                            <div class="col-xxl-5 col-sm-6">
                                <div class="search-box">
                                    <input type="text" class="form-control search" placeholder="Search for title ..." id="search_table">
                                    <i class="ri-search-line search-icon"></i>
                                </div>
                            </div>
                        </div>
                    </form>
                </div>
                <div class="card-body pt-0 mt-4">
                    <div>
                        <div class="table-responsive table-card mb-1" >
                            <table class="table table-nowrap align-middle" id="CustomersTable">
                                <thead class="text-muted table-light">
                                <tr class="text-uppercase">
                                    <th>Sl No</th>
                                    <th>Title</th>
                                    <th>Created On</th>
                                    <th>Actions</th>
                                </tr>
                                </thead>
                            </table>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
@stop
@section('script')
    <script src="https://cdn.datatables.net/2.3.2/js/dataTables.min.js"></script>

    <script>
        jQuery(document).ready(function(){
            var table = $('#CustomersTable').DataTable({
                responsive: true,
                processing: true,
                serverSide: true,
                searching: false,
                ajax: {
                    url: "{{ route('admin.polygon_map.list') }}",
                    type:'GET',
                    data: function(d) {
                        d.search.value = $('#search_table').val();
                    },
                    error: function(xhr, error, thrown) {
                        console.log('DataTable Ajax Error:', xhr.responseText);
                        alert('Error loading data: ' + xhr.status + ' ' + xhr.statusText);
                    }
                },
                columns: [
                    { data: 'DT_RowIndex', name: 'DT_RowIndex', className: 'text-center', orderable: false, searchable: false },
                    
                    { data: 'title', name: 'title', className: 'text-center', orderable: true, searchable: true },
                    { data: 'created_at', name: 'created_at', className: 'text-center', orderable: true, searchable: false },
                    { data: 'action', name: 'action', className: 'text-center', orderable: false, searchable: false }
                ],
                order: [[2, 'desc']],
                pageLength: 10
            });
            $('#search_table').on('keyup', function() {
                // Trigger the search for DataTable using the external input value
                table.draw();
            });

            $("body").on("click", ".remove-item-btn", function () {
                let id = $(this).data("id");
                let href = $(this).attr('href');
                Swal.fire({
                    iconHtml: '<img src="{{asset('/')}}admin_assets/assets/images/trash.svg" class="img-fluid">',
                    text: "Do you want to delete rate?",
                    icon: 'warning',
                    showCancelButton: true,
                    confirmButtonText: 'Yes, delete it!',
                    cancelButtonText: 'No, keep it!',
                    reverseButtons: true,
                    customClass: {
                        confirmButton: 'custom-ok-button-class',
                        cancelButton: 'btn custom-cancel-button-class',
                    }
                }).then((result) => {
                    if (result.isConfirmed) {
                        $.ajax({
                            url: href,
                            type: 'delete',
                            dataType: 'json',
                            data: {
                                "_token": "{{ csrf_token() }}",
                            },
                            success: function(response) {
                                App.alert(response.message,'success');
                                if (response.status == "1") {
                                    window.location.reload();
                                } else {
                                   
                                }
                            },
                            error: function(jqXhr, textStatus, errorMessage) {
                                if (xhr.status === 404 || xhr.status === 500) {
                                    Swal.fire({
                                        text: xhr.responseJSON.message,
                                        iconHtml: '<img src="{{asset('/')}}admin_assets/assets/images/close.svg" class="img-fluid">',
                                        confirmButtonText: "OK", // Optional: Change the text of the button
                                        customClass: {
                                            confirmButton: 'custom-ok-button-class w-sm' // Add your custom class here
                                        }
                                    });
                                } else {
                                    Swal.fire({
                                        text: "Something went wrong. Please try again later.",
                                        iconHtml: '<img src="{{asset('/')}}admin_assets/assets/images/close.svg" class="img-fluid">',
                                        confirmButtonText: "OK", // Optional: Change the text of the button
                                        customClass: {
                                            confirmButton: 'custom-ok-button-class w-sm' // Add your custom class here
                                        }
                                    });
                                }
                            }
                        });
                    }
                });
            });

            $("body").on("change", ".rates-status", function () {
                let status = $(this).prop('checked');
                let id     = $(this).data("id");
                Swal.fire({
                    iconHtml: '<img src="{{asset('/')}}admin_assets/assets/images/status.svg" class="img-fluid">',
                    text: "Do you want to change the Status?",
                    icon: 'warning',
                    showCancelButton: true,
                    confirmButtonText: 'Yes, change it!',
                    cancelButtonText: 'No, keep it!',
                    reverseButtons: true,
                    customClass: {
                        confirmButton: 'custom-ok-button-class',
                        cancelButton: 'btn custom-cancel-button-class',
                    }
                }).then((result) => {
                    if (result.isConfirmed) {
                        $.ajax({
                            url: "{{ route("admin.polygon_map.status") }}",
                            type: 'post',
                            dataType: 'json',
                            data: {
                                "_token" : "{{ csrf_token() }}",
                                "id"     : id,
                                "status" : ((status==true)?1:0)
                            },
                            success: function(response) {
                                if (response.status == "success") {
                                    Swal.fire({
                                        iconHtml: '<img src="{{asset('/')}}admin_assets/assets/images/tick.svg" class="img-fluid">',
                                        text: response.message,
                                        timer: 3000,              // Duration in milliseconds (3 seconds here)
                                        timerProgressBar: true,   // Show a progress bar for the timer
                                        showConfirmButton: false  // Hide the confirm button
                                    });
                                } else {
                                    Swal.fire({
                                        toast: true,
                                        position: 'top-end',
                                        iconHtml: '<img src="{{asset('/')}}admin_assets/assets/images/close.svg" class="img-fluid">',
                                        text: response.message,
                                        showConfirmButton: false,
                                        timer: 3000,
                                        timerProgressBar: true
                                    });
                                }
                            },
                            error: function(xhr, textStatus, errorMessage) {
                                if (xhr.status === 404 || xhr.status === 500) {
                                    Swal.fire({
                                        text: xhr.responseJSON.message,
                                        iconHtml: '<img src="{{asset('/')}}admin_assets/assets/images/close.svg" class="img-fluid">',
                                        confirmButtonText: "OK", // Optional: Change the text of the button
                                        customClass: {
                                            confirmButton: 'custom-ok-button-class w-sm' // Add your custom class here
                                        }
                                    });
                                } else {
                                    Swal.fire({
                                        text: "Something went wrong. Please try again later.",
                                        iconHtml: '<img src="{{asset('/')}}admin_assets/assets/images/close.svg" class="img-fluid">',
                                        confirmButtonText: "OK", // Optional: Change the text of the button
                                        customClass: {
                                            confirmButton: 'custom-ok-button-class w-sm' // Add your custom class here
                                        }
                                    });
                                }
                            }
                        });

                    }
                });
            });
        });
    </script>
@stop
