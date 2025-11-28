@extends('admin.template.layout')
<style>
    span.text-muted {
        margin-bottom: 5px;
        display: inline-block;
    }
</style>

 <?php
                    
                                $user = DB::table('users')->select('*')->where('id', $list->user_id)->first();
                                if(!empty($list->ninja_id)){
                                    $ninja = DB::table('users')->select('*')->where('id', $list->ninja_id)->first();
                                }
                                
                                $country = DB::table('country')->select('*')->where('id', $user->country_id)->first();
                                $category = DB::table('services')->select('*')->where('id', $list->service_id)->first();
                                
                                $categoryservice = DB::table('category')->select('*')->where('id', $list->service_category_id)->first();
                                if(!empty($list->ninja_id)){
                                $ninjacountry = DB::table('country')->select('*')->where('id', $ninja->country_id)->first();
                                }
                                $vehicles = DB::table('vehicles')->select('*')->where('id', $list->vehicle_id)->first();
                                
                               
                                ?>

@section('content')
    <div class="order-detail-page">
        <div class="dataTables_wrapper container-fluid dt-bootstrap4">
            <div class="order-totel-details">
                <div class="row" style="color: black; font-size: bold;">
            <!-- Booking Details -->
            
            <div class="col-xl-6 col-lg-6 mb-4">
                <div class="row">
                    <div class="col-12 mb-4">
                        <div class="card">
                    <h5 class="card-header">Booking Details - {{ $category->name??'' }}</h5>
                    <div class="card-body">
                        <div class="row">
                            <div class="col-12">
                                <div class="d-flex align-items-center justify-content-between guest-hours-list">
                                    <div>
                                        <span class="text-muted">Booking Id</span>
                                        <h6 class="fw-bold"><b>{{$list->booking_id}}</b></h6>
                                    </div>
                                    <div class="text-right">
                                        <span class="text-muted">Booking Date</span>
                                        <h6 class="fw-bold"><b>{{ get_date_in_timezone($list->created_at) }}</b></h6>
                                    </div>
                                </div>
                            </div>
                            <div class="col-12">
                                <hr class="mt-2 mb-2">
                            </div>
                            <div class="col-12">
                                <div class="d-flex align-items-center justify-content-between guest-hours-list">
                                    <div>
                                        <span class="text-muted">Booking Status</span>
                                        <h6 class="fw-bold"><span class="badge badge-primary mb-0 text-capitalize m-0" style="padding: 2px 6px; font-size: 16px; display: block; margin-left: auto; width: fit-content;">{{status($list->status)}}</span></h6>
                                    </div>
                                    <div class="text-right">
                                        <span class="text-muted">Sub Total</span>
                                        <h6 class="fw-bold"><b>{{ $list->price }}</b></h6>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
                    </div>
                    
                     @if($list->service_id != 3 &&  $list->service_id != 4 &&  $list->service_category_id != 6)
                    <!-- Ninja Details -->
                    @if ($list->ninja_id != '')
                    <div class="col-12 mb-4">
                        <div class="card">
                            <h5 class="card-header">Ninja Details</h5>
                            <div class="card-body">
                                <div class="row">
                                    <div class="col-12">
                                        <div class="d-flex align-items-center justify-content-between">
                                            <div>
                                                <span>Name</span>
                                            </div>
                
                                            <div class="text-right">
                                                <h6><b>{{ $ninja->name }}</b></h6>
                                            </div>
                
                
                                        </div>
                                    </div>
                                    <div class="col-12">
                                        <hr class="mt-2 mb-2">
                                    </div>
                                    <div class="col-12">
                                        <div class="d-flex align-items-center justify-content-between">
                                            <div>
                                                <span>Email</span>
                                            </div>
                                            <div class="text-right">
                                                <h6><b>{{ $ninja->email }}</b></h6>
                                            </div>
                                        </div>
                                    </div>
                                    <div class="col-12">
                                        <hr class="mt-2 mb-2">
                                    </div>
                                    <div class="col-12">
                                        <div class="d-flex align-items-center justify-content-between">
                                            <div>
                                                <span>Phone Number</span>
                                            </div>
                                            <div class="text-right">
                                                <h6><b>{{ $ninja->dial_code . $ninja->phone }}</b></h6>
                                            </div>
                                        </div>
                                    </div>
                                    @if(!empty($ninjacountry->name))
                                    <div class="col-12">
                                        <hr class="mt-2 mb-2">
                                    </div>
                                    <div class="col-12">
                                        <div class="d-flex align-items-center justify-content-between">
                                            <div>
                                                <span>Country</span>
                                            </div>
                                            <div class="text-right">
                                                <h6><b>{{ $ninjacountry->name }}</b></h6>
                                            </div>
                                        </div>
                                    </div>
                                    @endif
                                </div>
                            </div>
                        </div>
                    </div>
                    @endif
            
                    @endif
                  
                    @if ($list->vehicle_id != 0 && $list->service_category_id != 6)
                    <?php 
                       $country = DB::table('country')->where('id', $vehicles->country_id)->value('name')??'';
                       $city = DB::table('cities')->where('id', $vehicles->city_id)->value('name')??'';
                       $type = DB::table('vehicle_types')->where('id', $vehicles->type_id)->value('model')??'';
                       $color = DB::table('skin_colors')->where('id', $vehicles->color_id)->value('name')??'';
                    ?>
                    <div class="col-12 mb-4">
                        <div class="card">
                            <h5 class="card-header">Vehicle Details</h5>
                            <div class="card-body">
                                @foreach($list->vehicle_list as $key=> $vehvalue)
                           <strong> <h6>Vehicle {{$key + 1}} - {{ $vehvalue->vehicle_data->manufacturer->name??'' }} - {{ $vehvalue->vehicle_data->model->model??'' }}</h6></strong>
                                 <div class="row">
                                   
                                    
                                    <div class="col-12">
                                        <div class="d-flex align-items-center justify-content-between guest-hours-list">
                                            <div>
                                                <span class="text-muted">Plate Code</span>
                                                <h6 class="fw-bold"><b>{{ $vehvalue->vehicle_data->plate_code??'' }}</b></h6>
                                            </div>
                                             <div class="text-right">
                                                <span class="text-muted">Plate Number</span>
                                                <h6 class="fw-bold"><b>{{ $vehvalue->vehicle_data->plate_number??'' }}</b></h6>
                                            </div>
                                           
                                        </div>
                                    </div>
                                    <div class="col-12">
                                        <hr class="mt-2 mb-2">
                                    </div>

                                    <div class="col-12">
                                        <div class="d-flex align-items-center justify-content-between guest-hours-list">
                                            <div>
                                                <span class="text-muted">Type</span>
                                                <h6 class="fw-bold"><b>{{ $vehvalue->vehicle_data->model->type_data->model??'' }}</b></h6>
                                            </div>
                                            <div class="text-right">
                                                <span class="text-muted">Model Year</span>
                                                <h6 class="fw-bold"><b>{{ $vehvalue->vehicle_data->year??'' }}</b></h6>
                                            </div>
                                        </div>
                                    </div>
                                    <div class="col-12">
                                        <hr class="mt-2 mb-2">
                                    </div>    
                                    
                                
                                    
                                    <div class="col-12">
                                        <div class="d-flex align-items-center justify-content-between guest-hours-list">
                                            <div>
                                                <span class="text-muted">Country</span>
                                                <h6 class="fw-bold"><b>{{ $vehvalue->vehicle_data->country_data->name??'' }}</b></h6>
                                            </div>
                                            <div class="text-right">
                                                <span class="text-muted">City</span>
                                                <h6 class="fw-bold"><b>{{ $vehvalue->vehicle_data->city_data->name??'' }}</b></h6>
                                            </div>
                                        </div>
                                    </div>

                                    <div class="col-12">
                                        <hr class="mt-2 mb-2">
                                    </div>
                                    
                            </div>
                                 @endforeach
                
                
                
           
                            </div>
                        </div>
                    </div>
                    
                     @endif
                     
                     
                     
                   
                    <div class="col-12 mb-4">
                        <div class="card">
                            <h5 class="card-header">Time Details</h5>
                            <div class="card-body">
                                 <div class="row">
                                   <div class="col-12">
                                        <div class="d-flex align-items-center justify-content-between guest-hours-list">
                                            <div>
                                                <span class="text-muted">Scheduled Date</span>
                                                <h6 class="fw-bold"><b>{{date('F d, Y', strtotime($list->booking_date))}}</b></h6>
                                            </div>
                                            <div class="text-right">
                                                <span class="text-muted">Scheduled Time</span>
                                                <h6 class="fw-bold"><b>{{date('h:i A', strtotime($list->time_slot))}}</b></h6>
                                            </div>
                                        </div>
                                    </div>
                                    <div class="col-12">
                                        <div class="d-flex align-items-center justify-content-between guest-hours-list">
                                            <div>
                                                <span class="text-muted">Start Time</span>
                                                @if(!empty($list->start_time))
                                                <h6 class="fw-bold"><b>{{ get_date_in_timezone($list->start_time) }}</b></h6>
                                                @else
                                                <h6 class="fw-bold"><b>-</b></h6>
                                                @endif
                                            </div>
                                            <div class="text-right">
                                                <span class="text-muted">End Time</span>
                                                @if(!empty($list->completed_time))
                                                <h6 class="fw-bold"><b>{{ get_date_in_timezone($list->completed_time) }}</b></h6>
                                                @else
                                                <h6 class="fw-bold"><b>-</b></h6>
                                                @endif
                                            </div>
                                        </div>
                                    </div>
                                  
                                    <div class="col-12">
                                        <hr class="mt-2 mb-2">
                                    </div>
                                    
                                    <div class="col-12">
                                  @php
                                  if(!empty($list->completed_time) && !empty($list->start_time))
                                  {
// Define the start and end dates and times
$start_datetime = new DateTime($list->start_time);
$end_datetime = new DateTime($list->completed_time);

// Calculate the difference
$interval = $end_datetime->diff($start_datetime);

// Format and output the result
$duration =  $interval->format('%h hours, %i minutes');
                                  }
@endphp
                                        <div class="d-flex align-items-center justify-content-between guest-hours-list">
                                            <div>
                                                <span class="text-muted">Duration</span>
                                                <h6 class="fw-bold"><b>{{$duration??''}}</b></h6>
                                            </div>
                                            <div class="text-right">
                                                <span class="text-muted"></span>
                                                <h6 class="fw-bold"><b></b></h6>
                                            </div>
                                        </div>
                                    </div>
                                  
                                    <div class="col-12">
                                        <hr class="mt-2 mb-2">
                                    </div>

                                   
                                  
                                    
                            </div>
                                 
                
                
                
           
                            </div>
                        </div>
                    </div>
                    
                  
                    @if($list->service_category_id != 1)
                    <div class="col-12 mb-4">
                        <div class="card">
                            <h5 class="card-header">@if($list->service_category_id == 3) Pickup @endif Location</h5>
                            <div class="card-body">
                                @if ($list->location != '')
                                    <div class="form-group">
                                        <label class="control-label">Enter the location or Drag the marker<b class="text-danger">*</b></label>
                                        <input type="text" name="txt_location" id="txt_location" class="form-control autocomplete" placeholder="673C+VFH - Dubai - United Arab Emirates" required data-parsley-required-message="Enter Location" @if(!empty($list->id)) value="{{isset($list->location) ? $list->location: $list->location}}" @endif>
                                        <input type="hidden" id="location" name="location">
                                    </div>
                                    <div class="form-group">
                                        <div id="map_canvas" style="height: 200px;width:100%;"></div>
                                    </div>
                                @endif
                            </div>
                        </div>
                    </div>
                    @endif
                </div>
            </div>
            
            <div class="col-xl-6 col-lg-6 mb-4">
                <div class="row">
                    <div class="col-12 mb-4">
                        <div class="card">
                            <h5 class="card-header">Customer Details</h5>
                            <div class="card-body">
                                <div class="row">
                                    <div class="col-12">
                                        <div class="d-flex align-items-center justify-content-between">
                                            <div>
                                                <span>Name</span>
                                            </div>
                
                                            <div class="text-right">
                                                <h6><b>{{ $user->name }}</b></h6>
                                            </div>
                
                
                                        </div>
                                    </div>
                                    <div class="col-12">
                                        <hr class="mt-2 mb-2">
                                    </div>
                                    <div class="col-12">
                                        <div class="d-flex align-items-center justify-content-between">
                                            <div>
                                                <span>Email</span>
                                            </div>
                                            <div class="text-right">
                                                <h6><b>{{ $user->email }}</b></h6>
                                            </div>
                                        </div>
                                    </div>
                                    
                                    <div class="col-12">
                                        <hr class="mt-2 mb-2">
                                    </div>
                                    <div class="col-12">
                                        <div class="d-flex align-items-center justify-content-between">
                                            <div>
                                                <span>Phone Number</span>
                                            </div>
                                            <div class="text-right">
                                                <h6><b>{{ $user->dial_code . $user->phone }}</b></h6>
                                            </div>
                                        </div>
                                    </div>
                                    @if(!empty($country->name))
                                    <div class="col-12">
                                        <hr class="mt-2 mb-2">
                                    </div>
                                    <div class="col-12">
                                        <div class="d-flex align-items-center justify-content-between">
                                            <div>
                                                <span>Ninja Country</span>
                                            </div>
                                            <div class="text-right">
                                                <h6><b>{{ $country->name }}</b></h6>
                                            </div>
                                        </div>
                                    </div>
                                    @endif
                                </div>
                            </div>
                        </div>
                    </div>
                    <div class="col-12 mb-4">
                        <div class="card">
                            <h5 class="card-header">Price Details</h5>
                            <div class="card-body">
                                <div class="row">
                                    <div class="col-12">
                                        <div class="d-flex align-items-center justify-content-between">
                                            <div>
                                                <span>Sub Total</span>
                                            </div>
                
                                            <div class="text-right">
                                                <h6><b><img src="{{ asset('') }}front_end/image/UAE_Dirham_Symbol.png" width="60" class="img-fluid" alt="AED" /> {{ $list->price }}</b></h6>
                                            </div>
                
                
                                        </div>
                                    </div>
                                    <div class="col-12">
                                        <hr class="mt-2 mb-2">
                                    </div>
                                    {{--<div class="col-12">
                                        <div class="d-flex align-items-center justify-content-between">
                                            <div>
                                                <span>Service charge</span>
                                            </div>
                                            <div class="text-right">
                                                <h6><b>AED {{ $list->service_price }}</b></h6>
                                            </div>
                                        </div>
                                    </div>
                                    <div class="col-12">
                                        <hr class="mt-2 mb-2">
                                    </div>--}}
                                    <div class="col-12">
                                        <div class="d-flex align-items-center justify-content-between">
                                            <div>
                                                <span>Tax</span>
                                            </div>
                                            <div class="text-right">
                                                <h6><b>AED {{ $list->tax }}</b></h6>
                                            </div>
                                        </div>
                                    </div>
                                    <div class="col-12">
                                        <hr class="mt-2 mb-2">
                                    </div>
                                    <div class="col-12">
                                        <div class="d-flex align-items-center justify-content-between">
                                            <div>
                                                <span>Grand Total</span>
                                            </div>
                                            <div class="text-right">
                                                <h6><b>AED {{ $list->grand_total }}</b></h6>
                                            </div>
                                        </div>
                                    </div>
                                    <div class="col-12">
                                        <hr class="mt-2 mb-2">
                                    </div>
                                    <div class="col-12">
                                        <div class="d-flex align-items-center justify-content-between">
                                            <div>
                                                <span>Payment Type</span>
                                            </div>
                                            <div class="text-right">
                                                <h6><b>{{ payment_mode($list->payment_type) }}</b></h6>
                                            </div>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                    <div class="col-12 mb-4">
                        <div class="card">
                            <h5 class="card-header">Booking Details</h5>
                            <div class="card-body">
                                <div class="row">
                                <div class="col-12">
                                        <div class="d-flex align-items-center justify-content-between">
                                            <div>
                                                <span>Booking Image</span>
                                            </div>
                
                                            <div class="text-right">
                                                @if(!empty($list->image))
                                            <img src="{{$list->image}}" width="100" height="100">
                                            @endif
                                            </div>
                
                
                                        </div>
                                    </div>
                                    <div class="col-12">
                                        <hr class="mt-2 mb-2">
                                    </div>
                                    <div class="col-12">
                                        <div class="d-flex align-items-center justify-content-between">
                                            <div>
                                                <span>Note</span>
                                            </div>
                
                                            <div class="text-right">
                                                @if(!empty($list->description))
                                                <h6><b>{{$list->description??'-'}}</b></h6>
                                            @else
                                            <h6><b>-</b></h6>
                                            @endif
                                            </div>
                
                
                                        </div>
                                    </div>
                                    <div class="col-12">
                                        <hr class="mt-2 mb-2">
                                    </div>
                                    <div class="col-12">
                                        <div class="d-flex align-items-center justify-content-between">
                                            <div>
                                                <span>Starting Image</span>
                                            </div>
                        
                                            <div class="text-right">
                                                @if(!empty($list->starting_image))
                                            <img src="{{$list->starting_image}}" width="100" height="100">
                                            @endif
                                            </div>
                
                
                                        </div>
                                    </div>
                                    <div class="col-12">
                                        <hr class="mt-2 mb-2">
                                    </div>
                                    <div class="col-12">
                                        <div class="d-flex align-items-center justify-content-between">
                                            <div>
                                                <span>Completed Image</span>
                                            </div>
                                            <div class="text-right">
                                            @if(!empty($list->completed_image))
                                            <img src="{{$list->completed_image}}" width="100" height="100">
                                            @endif
                                            </div>
                                        </div>
                                    </div>
                                    
                                    
                                   
                                   
                                    
                                    
                                </div>
                            </div>
                        </div>
                    </div>
                    @if($list->service_category_id == 3)
                    <div class="col-12 mb-4">
                        <div class="card">
                            <h5 class="card-header">Drop off location</h5>
                            <div class="card-body">
                                @if ($list->location1 != '')
                                    <div class="form-group">
                                        <label class="control-label">Drop Off location<b class="text-danger">*</b></label>
                                        <input type="text" name="txt_location1" id="txt_location1" class="form-control autocomplete" placeholder="673C+VFH - Dubai - United Arab Emirates" required data-parsley-required-message="Enter Location" @if(!empty($list->id)) value="{{isset($list->location1) ? $list->location1: $list->location1}}" @endif>
                                        <input type="hidden" id="location1" name="location1">
                                    </div>
                                    <div class="form-group">
                                        <div id="map_canvas1" style="height: 200px;width:100%;"></div>
                                    </div>
                                @endif
                            </div>
                        </div>
                    </div>
                    
                    @endif
                </div>
            </div>

            
            
            <div class="col-xl-6 col-lg-6 col-md-6 col-sm-12 mb-3 d-none">
                <h5>Booking Details -  {{ $category->name??'' }}</h5>
                <div class="delivery-status-block row">
                    <div class="form-group col-md-12">
                        <label class="control-label"><b>Booking </b></label>
                        <p><h4><strong><span>CL-202405{{$list->id}}</span></strong></h4></p>
                    </div>
                    <div class="form-group col-md-12">
                        <label class="control-label"><b>Booking Date</b></label>
                        <p><span>{{ get_date_in_timezone($list->created_at) }}</span></p>
                    </div>
                    <div class="form-group col-md-12">
                        <label class="control-label"><b>Booking Status</b></label>
                        <p><span>Pending</span></p>
                    </div>
                    <div class="form-group col-md-12">
                        <label class="control-label"><b>Sub Total</b></label>
                        <p><span>{{ $list->price }}</span></p>
                    </div>
                   {{-- <div class="form-group col-md-12">
                        <label class="control-label"><b>Service charge</b></label>
                        <p><span>{{ $list->service_price }}</span></p>
                    </div>--}}

                    <div class="form-group col-md-12">
                        <label class="control-label"><b>TAX</b></label>
                        <p><span>{{ $list->tax }}</span></p>
                    </div>
                    <div class="form-group col-md-12">
                        <label class="control-label"><b>Grand Total</b></label>
                        <p><span>{{ $list->grand_total }}</span></p>
                    </div>
                    
                </div>
            </div>
           
            
            <!-- Customer Details -->
            <div class="col-xl-6 col-lg-6 col-md-6 col-sm-12 mb-3 d-none">
                <h5>Customer Details</h5>
                <div class="form-group col-md-12">
                    <label class="control-label"><b>Name</b></label>
                    <p><span>{{ $user->name }}</span></p>
                </div>
                <div class="form-group col-md-12">
                    <label class="control-label"><b>Email</b></label>
                    <p><span>{{ $user->email }}</span></p>
                </div>
                <div class="form-group col-md-12">
                    <label class="control-label"><b>Phone #</b></label>
                    <p><span>{{ $user->dial_code . $user->phone }}</span></p>
                </div>
                @if(!empty($country->name))
                    <div class="form-group col-md-12">
                        <label class="control-label"><b>Ninja Country</b></label>
                        <p><span>{{ $country->name }}</span></p>
                    </div>
                @endif
            </div>
            
            
            @if($list->service_id != 3 &&  $list->service_id != 4)
            <!-- Ninja Details -->
            @if ($list->ninja_id != '')
            <div class="col-xl-6 col-lg-6 col-md-6 col-sm-12 mb-3 d-none">
                <h5>Ninja Details</h5>
                <div class="form-group col-md-12">
                    <label class="control-label"><b>Name</b></label>
                    <p><span>{{ $ninja->name }}</span></p>
                </div>
                <div class="form-group col-md-12">
                    <label class="control-label"><b>Email</b></label>
                    <p><span>{{ $ninja->email }}</span></p>
                </div>
                <div class="form-group col-md-12">
                    <label class="control-label"><b>Phone #</b></label>
                    <p><span>{{ $ninja->dial_code . $ninja->phone }}</span></p>
                </div>
                @if(!empty($ninjacountry->name))
                    <div class="form-group col-md-12">
                        <label class="control-label"><b>Ninja Country</b></label>
                        <p><span>{{ $ninjacountry->name }}</span></p>
                    </div>
                @endif
            </div>
            @endif
            
            @endif
           
            
            @if ($list->vehicle_id != 0)
            <?php 
               $country = DB::table('country')->where('id', $vehicles->country_id)->value('name');
               $city = DB::table('cities')->where('id', $vehicles->city_id)->value('name');
               $type = DB::table('vehicle_types')->where('id', $vehicles->type_id)->value('model');
               $color = DB::table('skin_colors')->where('id', $vehicles->color_id)->value('name');
            ?>
            <div class="col-xl-6 col-lg-6 col-md-6 col-sm-12 mb-3 d-none">
                <h5>Vehicle Details</h5>
                <div class="form-group col-md-12">
                    <label class="control-label"><b> Name</b></label>
                    <p><span>{{ $vehicles->name }}</span></p>
                </div>
                <div class="form-group col-md-12">
                        <label class="control-label"><b>Color</b></label>
                        <p><span>{{ $color }}</span></p>
                    </div>
                <div class="form-group col-md-12">
                    <label class="control-label"><b>Number Plate</b></label>
                    <p><span>{{ $vehicles->plate_number }}</span></p>
                </div>
                <div class="form-group col-md-12">
                    <label class="control-label"><b>Chassis Number</b></label>
                    <p><span>{{ $vehicles->chassis_number }}</span></p>
                </div>
                
                    <div class="form-group col-md-12">
                        <label class="control-label"><b>Plate Number</b></label>
                        <p><span>{{ $vehicles->plate_number }}</span></p>
                    </div>
                    <div class="form-group col-md-12">
                        <label class="control-label"><b>Model Year</b></label>
                        <p><span>{{ $vehicles->year }}</span></p>
                    </div>

                    <div class="form-group col-md-12">
                        <label class="control-label"><b>Country</b></label>
                        <p><span>{{ $country }}</span></p>
                    </div>
                    <div class="form-group col-md-12">
                        <label class="control-label"><b>City</b></label>
                        <p><span>{{ $city }}</span></p>
                    </div>
                    <div class="form-group col-md-12">
                        <label class="control-label"><b>Type</b></label>
                        <p><span>{{ $type }}</span></p>
                    </div>
                
            </div>
            @endif
            
           {{-- <!-- Service Details -->
            <div class="col-xl-6 col-lg-6 col-md-6 col-sm-12 mb-3">
                <h5>Service Details</h5>
                <div class="form-group col-md-12">
                    <label class="control-label"><b>Service Name</b></label>
                    <p><span>{{ $category->name }}</span></p>
                </div>
                <div class="form-group col-md-12" style="display:none;">
                    <label class="control-label"><b>Service Charge</b></label>
                    <p><span>{{ $categoryservice->service_charge }}</span></p>
                </div>
                <div class="form-group col-md-12">
                    <label class="control-label"><b>Service Category</b></label>
                    <p><span>{{ $categoryservice->name }}</span></p>
                </div>
                <div class="form-group col-md-12" style="display:none;">
                    <label class="control-label"><b>Service Price</b></label>
                    <p><span>{{ $category->price }}</span></p>
                </div>
            </div>--}}

           
            <div class="col-xl-12 col-lg-12 col-md-12 col-sm-12 mb-3 d-none">
                <h5>@if($list->service_category_id == 3) Recovery Pickup @endif Location</h5>
                <div class="col-xl-12 col-lg-12 col-md-12 col-sm-12 mb-3">
                                @if ($list->location != '')
                                    <div class="form-group col-md-12">
                                        <label class="control-label">Enter the location or Drag the marker<b class="text-danger">*</b></label>
                                        <input type="text" name="txt_location" id="txt_location" class="form-control autocomplete" placeholder="673C+VFH - Dubai - United Arab Emirates" required data-parsley-required-message="Enter Location" @if(!empty($list->id)) value="{{isset($list->location) ? $list->location: $list->location}}" @endif>
                                        <input type="hidden" id="location" name="location">
                                    </div>
                                    <div class="form-group col-md-12">
                                        <div id="map_canvas" style="height: 200px;width:100%;"></div>
                                    </div>
                                @endif
                            </div>
                
            </div>
            
            @if($list->service_category_id == 3)

            <div class="col-xl-12 col-lg-12 col-md-12 col-sm-12 mb-3 d-none">
                <h5>Drop off location</h5>
                <div class="col-xl-12 col-lg-12 col-md-12 col-sm-12 mb-3">
                                @if ($list->location1 != '')
                                    <div class="form-group col-md-12">
                                        <label class="control-label">Drop Off location<b class="text-danger">*</b></label>
                                        <input type="text" name="txt_location1" id="txt_location1" class="form-control autocomplete" placeholder="673C+VFH - Dubai - United Arab Emirates" required data-parsley-required-message="Enter Location" @if(!empty($list->id)) value="{{isset($list->location1) ? $list->location1: $list->location1}}" @endif>
                                        <input type="hidden" id="location1" name="location1">
                                    </div>
                                    <div class="form-group col-md-12">
                                        <div id="map_canvas1" style="height: 200px;width:100%;"></div>
                                    </div>
                                @endif
                            </div>
                
            </div>
            @endif
        </div>
            </div>
        </div>
    </div>
@stop

@section('script')
<script src="//jonthornton.github.io/jquery-timepicker/jquery.timepicker.js"></script>
<script type="text/javascript" src="https://maps.googleapis.com/maps/api/js?key=AIzaSyDpeMGQV5I2tOkgkUL4TQhdyHIbn68pSF0&v=weekly&libraries=places"></script>
<script>
    @if ($list->location != '' )
        var currentLat = {{empty($list->latitude) ? 25.204819: $list->latitude}};
        var currentLong = {{empty($list->longitude) ? 55.270931: $list->longitude}};
    @endif
   
    $("#location").val(currentLat+","+currentLong);

    currentlocation = {
        "lat": currentLat,
        "lng": currentLong,
    };
    initMap();
    initAutocomplete();
    function initMap() {
    map2 = new google.maps.Map(document.getElementById('map_canvas'), {
        center: {
            lat: currentlocation.lat,
            lng: currentlocation.lng
        },
        zoom: 14,
        gestureHandling: 'greedy',
        mapTypeControl: false,
        mapTypeControlOptions: {
            style: google.maps.MapTypeControlStyle.DROPDOWN_MENU
        },
        streetViewControlOptions: {
            position: google.maps.ControlPosition.LEFT_BOTTOM
        },
    });

    geocoder = new google.maps.Geocoder();

    // geocoder2 = new google.maps.Geocoder;
    usermarker = new google.maps.Marker({
        position: {
            lat: currentlocation.lat,
            lng: currentlocation.lng
        },
        map: map2,
        draggable: true,

        animation: google.maps.Animation.BOUNCE
    });


    //map click
    google.maps.event.addListener(map2, 'click', function(event) {
        updatepostition(event.latLng, "movemarker");
        //drag end event
        usermarker.addListener('dragend', function(event) {
            // alert();
            updatepostition(event.latLng, "movemarker");

        });
    });

    //drag end event
    usermarker.addListener('dragend', function(event) {
        // alert();
        updatepostition(event.latLng);

    });
}
updatepostition = function(position, movemarker) {
    geocodePosition(position);
    usermarker.setPosition(position);
    map2.panTo(position);
    map2.setZoom(15);
    let createLatLong = position.lat()+","+position.lng();
    console.log("Address Lat/long="+createLatLong);
    $("#location").val(createLatLong);
}
function geocodePosition(pos) {
    geocoder.geocode({
        latLng: pos
    }, function(responses) {
        if (responses && responses.length > 0) {
            usermarker.formatted_address = responses[0].formatted_address;
        } else {
            usermarker.formatted_address = 'Cannot determine address at this location.';
        }
        $('#txt_location').val(usermarker.formatted_address);
    });
}
function initAutocomplete() {
    // Create the search box and link it to the UI element.
    var input2 = document.getElementById('txt_location');
    var searchBox2 = new google.maps.places.SearchBox(input2);

    map2.addListener('bounds_changed', function() {
        searchBox2.setBounds(map2.getBounds());
    });

    searchBox2.addListener('places_changed', function() {
        var places2 = searchBox2.getPlaces();

        if (places2.length == 0) {
            return;
        }
        $('#txt_location').val(input2.value)

        var bounds2 = new google.maps.LatLngBounds();
        places2.forEach(function(place) {
            if (!place.geometry) {
                console.log("Returned place contains no geometry");
                return;
            }

            updatepostition(place.geometry.location);

            if (place.geometry.viewport) {
                // Only geocodes have viewport.
                bounds2.union(place.geometry.viewport);
            } else {
                bounds2.extend(place.geometry.location);
            }
        });
        map2.fitBounds(bounds2);
    });
}
updatepostition = function(position, movemarker) {
    console.log(position);
    geocodePosition(position);
    usermarker.setPosition(position);
    map2.panTo(position);
    map2.setZoom(15);
    let createLatLong = position.lat()+","+position.lng();
    // console.log("Address Lat/long="+createLatLong);
    $("#location").val(createLatLong);
}











@if ($list->location1 != '' )
        var currentLat1 = {{empty($list->latitude1) ? 25.204819: $list->latitude1}};
        var currentLong1 = {{empty($list->longitude1) ? 55.270931: $list->longitude1}};
    @endif
   
    $("#location1").val(currentLat1+","+currentLong1);

    currentlocation1 = {
        "lat": currentLat1,
        "lng": currentLong1,
    };
    initMap1();
    initAutocomplete1();
    function initMap1() {
    map23 = new google.maps.Map(document.getElementById('map_canvas1'), {
        center: {
            lat: currentlocation1.lat,
            lng: currentlocation1.lng
        },
        zoom: 14,
        gestureHandling: 'greedy',
        mapTypeControl: false,
        mapTypeControlOptions: {
            style: google.maps.MapTypeControlStyle.DROPDOWN_MENU
        },
        streetViewControlOptions: {
            position: google.maps.ControlPosition.LEFT_BOTTOM
        },
    });

    geocoder = new google.maps.Geocoder();

    // geocoder2 = new google.maps.Geocoder;
    usermarker = new google.maps.Marker({
        position: {
            lat: currentlocation1.lat,
            lng: currentlocation1.lng
        },
        map: map23,
        draggable: true,

        animation: google.maps.Animation.BOUNCE
    });


    //map click
    google.maps.event.addListener(map23, 'click', function(event) {
        updatepostition1(event.latLng, "movemarker");
        //drag end event
        usermarker.addListener('dragend', function(event) {
            // alert();
            updatepostition1(event.latLng, "movemarker");

        });
    });

    //drag end event
    usermarker.addListener('dragend', function(event) {
        // alert();
        updatepostition1(event.latLng);

    });
}
updatepostition1 = function(position, movemarker) {
    geocodePosition1(position);
    usermarker.setPosition(position);
    map23.panTo(position);
    map23.setZoom(15);
    let createLatLong1 = position.lat()+","+position.lng();
    console.log("Address Lat/long="+createLatLong1);
    $("#location").val(createLatLong1);
}
function geocodePosition1(pos) {
    geocoder.geocode({
        latLng: pos
    }, function(responses) {
        if (responses && responses.length > 0) {
            usermarker.formatted_address = responses[0].formatted_address;
        } else {
            usermarker.formatted_address = 'Cannot determine address at this location.';
        }
        $('#txt_location1').val(usermarker.formatted_address);
    });
}
function initAutocomplete1() {
    // Create the search box and link it to the UI element.
    var input2 = document.getElementById('txt_location1');
    var searchBox2 = new google.maps.places.SearchBox(input2);

    map2.addListener('bounds_changed', function() {
        searchBox2.setBounds(map23.getBounds());
    });

    searchBox2.addListener('places_changed', function() {
        var places2 = searchBox2.getPlaces();

        if (places2.length == 0) {
            return;
        }
        $('#txt_location1').val(input2.value)

        var bounds2 = new google.maps.LatLngBounds();
        places2.forEach(function(place) {
            if (!place.geometry) {
                console.log("Returned place contains no geometry");
                return;
            }

            updatepostition1(place.geometry.location);

            if (place.geometry.viewport) {
                // Only geocodes have viewport.
                bounds2.union(place.geometry.viewport);
            } else {
                bounds2.extend(place.geometry.location);
            }
        });
        map2.fitBounds(bounds2);
    });
}
updatepostition1 = function(position, movemarker) {
    console.log(position);
    geocodePosition(position);
    usermarker.setPosition(position);
    map23.panTo(position);
    map23.setZoom(15);
    let createLatLong1 = position.lat()+","+position.lng();
    // console.log("Address Lat/long="+createLatLong);
    $("#location1").val(createLatLong1);
}
</script>
@stop
