@extends("admin.template.layout")

@section('content')
<div class="container-xxl flex-grow-1 container-p-y">

              <!-- Ajax Sourced Server-side -->
              <div class="card">
              <div class="card-header d-flex justify-content-between align-items-center">
                    <h5 class="mb-0">{{$mode ?? $page_heading}}</h5>
                    @can('notification-create')
                    <a href="{{route('admin.notification.create')}}" class="main-btn primary-btn btn-hover btn-sm"><i class='bx bx-plus'></i> Create</a>
                   @endcan
                </div>
                <div class="card-body">
                  <div class="card-datatable text-nowrap">
                    <div class="table-responsive">
                      <table class="datatables-ajax table table-condensed" data-role="ui-datatable" data-src="{{route('admin.getNotiList')}}" >
                        <thead>
                            <tr>
                                <th class="pt-0" data-colname="id">#</th>
                                <!-- <th class="pt-0" data-colname="customer_name">Customer Name</th> -->
                                <th class="pt-0" data-colname="title">Title</th>
                                <th class="pt-0" data-colname="customer_desc">Description</th>
                                <!--<th class="pt-0" data-colname="user_name">User Name</th>-->
                                <th class="pt-0" data-colname="status_text">Status</th>
                                <th class="pt-0" data-colname="created_at">Created on</th>
                                <th class="pt-0" data-colname="action">Action</th>
                            </tr>
                        </thead>
                        <tbody>
                        </tbody>
                      </table>
                    </div>
                  </div>
                </div>
              </div>
              <!--/ Ajax Sourced Server-side -->






            </div>
@stop
@section('script')
<script src="https://code.jquery.com/jquery-3.6.0.min.js"></script>
<script src="https://cdn.datatables.net/1.13.4/js/jquery.dataTables.min.js"></script>

<script>
$(document).ready(function() {
    $('.datatables-ajax').DataTable({
        processing: true,
        serverSide: true,
        ajax: {
            url: $('.datatables-ajax').data('src'),
            type: 'POST',
            data: function (d) {
                // Optional: Add CSRF token if using Laravel
                d._token = '{{ csrf_token() }}';
            }
        },
        columns: [
            { data: 'id' },
            { data: 'title' },
            { data: 'customer_desc' },
           // { data: 'user_name' },
            { data: 'status_text' },
            { data: 'created_at' },
            { data: 'action', orderable: false, searchable: false }
        ]
    });
});


  jQuery(document).ready(function(){

      App.initTreeView();

  })
</script>
@stop
