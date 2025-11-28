@extends("admin.template.layout")

@section("header")
    <link rel="stylesheet" type="text/css" href="{{asset('')}}admin-assets/plugins/table/datatable/datatables.css">
    <link rel="stylesheet" type="text/css" href="{{asset('')}}admin-assets/plugins/table/datatable/custom_dt_customer.css">
@stop


@section("content")

<style>
    #example2_info{
        display: none
    }
</style>
<div class="card mb-5">
    @if(check_permission('customers','Create'))
     <div class="card-header"><a href="{{url('admin/customers/create')}}" class="btn-custom btn mr-2 mt-2 mb-2"><i class="fa-solid fa-plus"></i> Create Customer</a></div>
     
    @endif
    <div class="card-body">
        <div class="table-responsive">
             <form method="get" id="search_form" action="{{ route('admin.customers.index') }}" enctype="multipart/form-data" data-parsley-validate="true">
              <div class="row">

                <div class="col-md-3">
                        <div class="form-group"> 
                            <input type="text" name="customer_id" value="{{ request('customer_id') }}" id="customer_id" value="" class="form-control" placeholder="Customer ID">
                        </div>
                    </div>
                    
                     <div class="col-md-3">
                        <div class="form-group"> 
                            <input type="text" name="name" id="name" value="{{ request('name') }}" value="" class="form-control" placeholder="Customer Name">
                        </div>
                    </div>
                    
                    <div class="col-md-3">
                        <div class="form-group"> 
                            <input type="text" name="email" id="email" value="{{ request('email') }}" value="" class="form-control" placeholder="Customer Email">
                        </div>
                    </div>
                    
                    <div class="col-md-3">
                        <div class="form-group"> 
                            <input type="text" name="phone" id="phone" value="" value="{{ request('phone') }}" class="form-control" placeholder="Customer Phone">
                        </div>
                    </div>
                    <div class="col-md-3">
                        <div class="form-group"> 
                           <select name="status" id="status" class="form-control">
                                <option value="">All</option>
                                <option value="1" {{ request('status') === '1' ? 'selected' : '' }}>Active</option>
                                <option value="0" {{ request('status') === '0' ? 'selected' : '' }}>Deactive</option>
                            </select>
                        </div>
                    </div>
 
                    <div class="col-md-3">
                        <div class="form-group"> 
                            <input type="text" name="from_date" id="from_date"
       class="form-control"
       value="{{ request('from_date') }}"
       placeholder="From Date"
       >
       
       </div>
                    </div>

                    

                    <div class="col-md-3">
                        <div class="form-group"> 
                           
                    <input type="text" name="to_date" id="to_date"
                           class="form-control"
                           value="{{ request('to_date') }}"
                           placeholder="To date"
                          >
       
                           </div>
                    </div>
                    <input type="hidden" name="show_report"  value="{{request('show_report')}}">

                    <div class="col-md-4">
                        <div class="form-group">  
                         @if(request('show_report')==1)
                        <button type="submit" value="Export" name="excel" class="btn btn-warning ml-2 btn-rounded">Export</button>
                        @endif

                        <button type="submit" class="btn btn-primary">Search</button>
                        <a class="btn btn-secondary" id="reset">Reset</a>
                                
                           
                        </div>
                    </div>
                </div>    
            </form>
        <table class="table table-condensed table-striped" id="example2">
            <thead>
                <tr>
                <th>#</th>
                <th>Profile Image</th>
                <th>Customer ID</th>
                <th>Full Name </th>
                <th>Contact Number  </th>
                <th>Email ID</th>
                <th>Created Date</th>
                <th>Status</th>
                
                <th>Action</th>
                </tr>
            </thead>
            <tbody>
                <?php $i=0; ?>
                @foreach($datamain as $datarow) 
                    <?php $i++ ?>
                    <tr>
                        <td>{{$i}}</td>
                        <td> <div class="d-flex align-items-center">
                                <span>
                                    @if(!empty($datarow->user_image))
                                    <img src="{{asset($datarow->user_image)}}" style="width:60px;height:60px;object-fit:cover;" class="rounded-circle" alt="User">
                                    @endif
                                </span>
                               
                            </div></td>
                        <td>
                            <?php echo config('global.sale_order_prefix').date(date('Ymd', strtotime($datarow->created_at))).$datarow->id; ?>
                        </td>
                        <td>
                            <div class="d-flex align-items-center">
                              
                                <span class="ml-3">
                                    <a href="#" class="yellow-color">{{$datarow->name}}</a>
                                    
                                </span>
                            </div>
                        </td>
                         <td>
                            <div class="d-flex align-items-center">
                               
                                <span class="ml-3">
                                    
                                    <div>{{'+'.str_replace("+","",$datarow->dial_code.' '.$datarow->phone)}}</div>
                                </span>
                            </div>
                        </td>
                        
                        <td>
                            <div class="d-flex align-items-center">
                                
                                <span class="ml-3">
                                    
                                    <div>{{$datarow->email}}</div>
                                    
                                </span>
                            </div>
                        </td>
                        
                        <td>{{web_date_in_timezone($datarow->created_at,'d-M-Y h:i A')}}</td>
                    
                        <td>
                            <label class="switch s-icons s-outline  s-outline-warning mb-2 mt-2 mr-2">
                                        <input type="checkbox" class="change_status" data-id="{{ $datarow->id }}"
                                            data-url="{{ url('admin/customers/change_status') }}"
                                            @if ($datarow->active) checked @endif>
                                        <span class="slider round"></span>
                            </label>
                        </td>
                       
                        <td class="text-center">
                            <div class="dropdown custom-dropdown">
                                <a class="dropdown-toggle" href="#" role="button" id="dropdownMenuLink7" data-toggle="dropdown" aria-haspopup="true" aria-expanded="true">
                                    <i class="flaticon-dot-three"></i>
                                </a>

                                <div class="dropdown-menu" aria-labelledby="dropdownMenuLink7">
                                     @can('customers-edit')
                                    <a class="dropdown-item" href="{{url('admin/customers/'.$datarow->id.'/edit')}}?view=1"><i class="flaticon-plus"></i> View</a>
                                    @endcan
                                    @if(request('show_report')!=1)
                                        @can('customers-edit')
                                        <a class="dropdown-item" href="{{url('admin/customers/'.$datarow->id.'/edit')}}"><i class="flaticon-pencil-1"></i> Edit</a>
                                        @endcan

                                        @can('bookings')
                                        <a class="dropdown-item" href="{{url('admin/orders?customer='.$datarow->id.'&view_customer=1')}}"><i class="flaticon-pencil-1"></i>Orders ({{$datarow->orders_count}})</a>
                                        @endcan
                                        @can('Subscriptions')
                                        <a class="dropdown-item" href="{{url('admin/customer/member_ships?user_id='.$datarow->id)}}"><i class="flaticon-pencil-1"></i>Subscriptions </a>
                                        @endcan
                                        
                                    
                                    
                                   
                                        @can('customers-delete')
                                        <a class="dropdown-item" data-role="unlink"
                                        data-message="Do you want to remove this Customer?"
                                        href="{{ url('admin/customers/' . $datarow->id) }}"><i
                                            class="flaticon-delete-1"></i> Delete</a>
                                        @endcan

                                        <a class="dropdown-item" href="{{url('admin/vehicle?customer='.$datarow->id)}}"><i class="flaticon-view"></i> My Vehicles</a>
                                  
                                    @endif
                                    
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

@section("script")
<script src="{{asset('')}}admin-assets/plugins/table/datatable/datatables.js"></script>
<script>
    let fromDatePicker = flatpickr("#from_date", {
        dateFormat: "Y-m-d",
        onChange: function(selectedDates, dateStr, instance) {
            if (dateStr) {
                toDatePicker.set("minDate", dateStr); // Set min of "to_date" based on "from_date"
            }
        }
    });

    let toDatePicker = flatpickr("#to_date", {
        dateFormat: "Y-m-d",
        onChange: function(selectedDates, dateStr, instance) {
            if (dateStr) {
                fromDatePicker.set("maxDate", dateStr); // Optional: set max of "from_date" to prevent future errors
            }
        }
    });
</script>

<!-- Include Moment.js -->
<script src="https://cdnjs.cloudflare.com/ajax/libs/moment.js/2.29.4/moment.min.js"></script>

<!-- DataTables datetime sorting plugin -->
<script src="https://cdn.datatables.net/plug-ins/1.13.6/sorting/datetime-moment.js"></script>

<script>
  $(document).ready(function () {
    // Register datetime format with DataTables
    $.fn.dataTable.moment("DD-MMM-YYYY hh:mm A"); 
    
    $('#example2').DataTable({
      "paging": true,
      "searching": true,
      "ordering": true,
      "info": true,
      "autoWidth": true,
      "responsive": true,
    });
  });
</script>

    <script>
        App.initFormView();
        $('body').off('submit', '#admin-form');
        $('body').on('submit', '#admin-form', function(e) {
            e.preventDefault();
            var $form = $(this);
            var formData = new FormData(this);
            $(".invalid-feedback").remove();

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
                            window.location.href = App.siteUrl('/admin/customers');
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
    
    <script>
  document.getElementById("reset").addEventListener("click", function (e) {
    e.preventDefault(); // prevent the default link behavior

    const form = document.getElementById("search_form");

    // Clear all input fields
    form.querySelectorAll("input").forEach(input => {
      input.value = "";
    });

    // Clear all selects
    form.querySelectorAll("select").forEach(select => {
      select.selectedIndex = 0;
    });

    // Submit the form
    form.submit();
  });
</script>

@stop