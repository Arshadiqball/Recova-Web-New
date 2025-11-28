@extends('admin.template.layout')
@section('header')
@stop
@section('content')
<script src="https://code.jquery.com/jquery-3.6.0.min.js"></script>
<link href="https://cdnjs.cloudflare.com/ajax/libs/select2/4.0.13/css/select2.min.css" rel="stylesheet" />
<script src="https://cdnjs.cloudflare.com/ajax/libs/select2/4.0.13/js/select2.min.js"></script>

<div class="card mb-5">
  <div class="card-body">
    <h4>Manual Booking Creation</h4>

    <form method="post" id="manual-booking-form" action="{{ url('admin/storemanualbooking') }}" enctype="multipart/form-data" data-parsley-validate="true">
      @csrf()
      <div class="row">
         <div class="col-md-6">
          <div class="form-group">
            <label>Select Customer</label>
            <select name="user_id" id="user_id" data-role="user-change" class="form-control" data-input-user="vehicle_id">
              <option value="">Select User</option>
              @foreach($customers as $customer)
              @if($customer->name)
                <option value="{{ $customer->id }}">{{ $customer->name }}</option>
                @endif 
              @endforeach
            </select>
          </div>
        </div>

        

        
        

        <div class="col-md-6">
          <div class="form-group">
            <label>Car Type *</label>
            <select name="vehicle_id" id="vehicle_id" class="form-control" required data-parsley-required-message="Select vehicle type">
              <option value="">Select Vehicle</option>
             
            </select>
          </div>
        </div>
        
        <div class="col-md-6">
          <div class="form-group">
            <label>Date *</label>
           
            
            <input type="text" class="form-control " data-date-format="yyyy-mm-dd"
                            name="booking_date" id="to_date" data-input-user="time_slot_id"
                            
                            required data-parsley-required-message="Booking Date">
          </div>
        </div>

        <div class="col-md-6">
          <div class="form-group">
            <label>Service *</label>
            <select name="service_id" id="service_id"  data-role="service-change" class="form-control price-calculation" required data-parsley-required-message="Select service" data-input-user="time_slot_id">
              <option value="">Select Service</option>
              @foreach($categories as $service)
                <option value="{{ $service->id }}">{{ $service->name }}</option>
              @endforeach
            </select>
          </div>
        </div>

        <div class="col-md-6 d-none">
          <div class="form-group">
            <label>Assign Staff</label>
            <select name="ninja_id" id="ninja_id" class="form-control">
              <option value="">Select Staff</option>
              @foreach($ninjas as $ninja)
                <option value="{{ $ninja->id }}">{{ $ninja->name }}</option>
              @endforeach
            </select>
          </div>
        </div>
        
        

        

        <div class="col-md-6">
          <div class="form-group">
            <label>Time Slot *</label>
            <select name="time_slot" id="time_slot_id" class="form-control"  required>
              <option value="">Select Time Slot</option>
              
            </select>
          </div>
        </div>


        <!-- Dropoff -->
        
        
         <div class="form-group col-md-12">
  <label class="control-label">
    Location <b class="text-danger">*</b>
  </label>

  <!-- Visible input for user typing/searching -->
  <input type="text"
         name="txt_location1"
         id="txt_location1"
         class="form-control autocomplete1"
         placeholder="Enter location"
         required
         data-parsley-required-message="Enter Location"
        >

  <!-- Hidden fields -->
  <input type="hidden" id="location1_address" name="location1_address"
        >
  <input type="hidden" id="location1_lat" name="location1_lat"
         >
  <input type="hidden" id="location1_lng" name="location1_lng"
         >
</div>

     
        <div class="col-md-6">
            <div class="form-group">
                <label>Payment Method *</label>
                <select name="payment_method" id="payment_method" class="form-control" required>
                <option value="3">Cash</option>
                <option value="1">Card</option>
                </select>
            </div>
        </div>


        <div class="col-md-12 mt-3">
          <div class="form-group">
            <button type="submit" class="btn btn-primary">Create Booking</button>
          </div>
        </div>

      </div>
    </form>

  </div>
</div>
@stop

@section('script')
<script
  src="https://maps.googleapis.com/maps/api/js?key={{ env('GOOGLE_MAPS_API_KEY') }}&libraries=places&v=weekly&callback=initAutocomplete"
  async
  defer>
</script>


<script>

function initAutocomplete() {
    const input = document.getElementById('txt_location1');
   
    if (!input) return;

    const autocomplete = new google.maps.places.Autocomplete(input, {
        fields: ['formatted_address', 'geometry', 'name'],
        // optional: restrict to specific country
        componentRestrictions: { country: 'ae' }
    });

    autocomplete.addListener('place_changed', function () {
        const place = autocomplete.getPlace();

        if (!place.geometry) {
            alert("No details available for input: '" + place.name + "'");
            return;
        }

        // Get the selected data
        const address = place.formatted_address || '';
        const lat = place.geometry.location.lat();
        const lng = place.geometry.location.lng();

        // Fill the visible field and hidden fields
        document.getElementById('txt_location1').value = address;
        document.getElementById('location1_address').value = address;
        document.getElementById('location1_lat').value = lat;
        document.getElementById('location1_lng').value = lng;

        console.log('Selected location:', { address, lat, lng });
    });
}
$(document).ready(function(){
   
// Run after Google Maps script has loaded
google.maps.event.addDomListener(window, 'load', initAutocomplete);
});
</script>

<script>
    const today = new Date().toISOString().split('T')[0]; // Format: YYYY-MM-DD

    let fromDatePicker = flatpickr("#from_date", {
        dateFormat: "Y-m-d",
        minDate: today,
        onChange: function(selectedDates, dateStr, instance) {
            if (dateStr) {
                toDatePicker.set("minDate", dateStr); // Set min of "to_date" based on "from_date"
            }
        }
    });

    let toDatePicker = flatpickr("#to_date", {
        dateFormat: "Y-m-d",
        minDate: today,
        onChange: function(selectedDates, dateStr, instance) {
           fetchTimeSlots();
        }
    });
    
</script>
<script>
$(document).ready(function(){
  $('#vehicle_id').select2();
  $('#service_id').select2();
  $('#ninja_id').select2();

  
  // dynamic price fetch on service change (uses your existing route)
  

  // submit form via ajax
  $('body').off('submit', '#manual-booking-form');
  $('body').on('submit', '#manual-booking-form', function(e){
    e.preventDefault();
    var $form = $(this);
    var formData = new FormData(this);

    App.loading(true);
    $form.find('button[type="submit"]').text('Saving').attr('disabled', true);

    $.ajax({
      type: "POST",
      enctype: 'multipart/form-data',
      url: $form.attr('action'),
      data: formData,
      processData: false,
      contentType: false,
      cache: false,
      timeout: 600000,
      dataType: 'json',
      success: function(res){
        App.loading(false);
        $form.find('button[type="submit"]').text('Create Booking').attr('disabled', false);

        if(res.status == "1"){
          App.alert(res.message, 'Success!');
          setTimeout(function(){ window.location.href = App.siteUrl('/admin/orders'); }, 1200);
        } else {
          App.alert(res.message || 'Failed to create booking','Oops!');
        }
      },
      error: function(e){
        App.loading(false);
        $form.find('button[type="submit"]').text('Create Booking').attr('disabled', false);
        App.alert(e.responseText || 'Error', 'Oops!');
      }
    });
  });

});
</script>
@stop
