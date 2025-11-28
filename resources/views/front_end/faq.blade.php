@extends('front_end.template.layout')
@section('header')
   
@stop

@section('content')

<section class="dark-bg">
    <div class="container">
        <div class="row justify-content-center mt-4 mt-lg-5">
            <div class="col-lg-8 text-center">
                <h1 class="text-white mb-0 fs-1">FAQ</h1>
            </div>
        </div>
    </div>
</section>

<section>
    <div class="container">
        <div class="row justify-content-center">
            <div class="col-12">


              
              <div class="accordion" id="accordion">
              <!-- 📅 Booking & Scheduling -->
              <div class="accordion-header category-header">
                <h4>📅 Booking & Scheduling</h4>
              </div>
              
              <!--<div class="accordion-item">-->
              <!--  <h3 class="accordion-header" id="heading1">-->
              <!--    <button class="accordion-button shadow-none mb-0 bg-transparent" type="button" data-bs-toggle="collapse" data-bs-target="#collapse1" aria-expanded="true" aria-controls="collapse1">How do I book a car wash?</button>-->
              <!--  </h3>-->
              <!--  <div id="collapse1" class="accordion-collapse border-0 collapse show" aria-labelledby="heading1" data-bs-parent="#accordion">-->
              <!--    <div class="accordion-body">Download the AutoSplash app, select your preferred service, choose a time and location, and confirm your booking—all in a few taps.</div>-->
              <!--  </div>-->
              <!--</div>-->

              <!--<div class="accordion-item">-->
              <!--  <h3 class="accordion-header" id="heading2">-->
              <!--    <button class="accordion-button shadow-none mb-0 bg-transparent collapsed" type="button" data-bs-toggle="collapse" data-bs-target="#collapse2" aria-expanded="false" aria-controls="collapse2">Can I book for multiple vehicles?</button>-->
              <!--  </h3>-->
              <!--  <div id="collapse2" class="accordion-collapse border-0 collapse" aria-labelledby="heading2" data-bs-parent="#accordion">-->
              <!--    <div class="accordion-body">Yes! You can schedule multiple bookings individually within the app. Each vehicle may be handled by a different crew depending on availability.</div>-->
              <!--  </div>-->
              <!--</div>-->

              <!--<div class="accordion-item">-->
              <!--  <h3 class="accordion-header" id="heading3">-->
              <!--    <button class="accordion-button shadow-none mb-0 bg-transparent collapsed" type="button" data-bs-toggle="collapse" data-bs-target="#collapse3" aria-expanded="false" aria-controls="collapse3">How do I modify an active order?</button>-->
              <!--  </h3>-->
              <!--  <div id="collapse3" class="accordion-collapse border-0 collapse" aria-labelledby="heading3" data-bs-parent="#accordion">-->
              <!--    <div class="accordion-body">Open the app, go to Menu (≡) > My Orders > Upcoming, select the order you want to change, and choose 'Modify'. Changes can be made up to 1 hour before your scheduled time.</div>-->
              <!--  </div>-->
              <!--</div>-->

              <!--<div class="accordion-item">-->
              <!--  <h3 class="accordion-header" id="heading4">-->
              <!--    <button class="accordion-button shadow-none mb-0 bg-transparent collapsed" type="button" data-bs-toggle="collapse" data-bs-target="#collapse4" aria-expanded="false" aria-controls="collapse4">Can I cancel a booking?</button>-->
              <!--  </h3>-->
              <!--  <div id="collapse4" class="accordion-collapse border-0 collapse" aria-labelledby="heading4" data-bs-parent="#accordion">-->
              <!--    <div class="accordion-body">Yes. Navigate to Menu (≡) > My Orders > Upcoming, select the booking, and tap 'Cancel Order'. Cancellations are free if made 2 hours before the scheduled time.</div>-->
              <!--  </div>-->
              <!--</div>-->

              <!--<div class="accordion-item">-->
              <!--  <h3 class="accordion-header" id="heading5">-->
              <!--    <button class="accordion-button shadow-none mb-0 bg-transparent collapsed" type="button" data-bs-toggle="collapse" data-bs-target="#collapse5" aria-expanded="false" aria-controls="collapse5">Do I need to be present for the service?</button>-->
              <!--  </h3>-->
              <!--  <div id="collapse5" class="accordion-collapse border-0 collapse" aria-labelledby="heading5" data-bs-parent="#accordion">-->
              <!--    <div class="accordion-body">No. As long as your vehicle is accessible and the booking details are accurate, our team can complete the service without your presence.</div>-->
              <!--  </div>-->
              <!--</div>-->
              
               <div class="accordion-item">
                    <h3 class="accordion-header" id="heading1">
                      <button class="accordion-button shadow-none mb-0 bg-transparent" type="button" data-bs-toggle="collapse" data-bs-target="#collapse1" aria-expanded="true" aria-controls="collapse1">
                        How do I book a car wash?
                      </button>
                    </h3>
                    <div id="collapse1" class="accordion-collapse border-0 collapse show" aria-labelledby="heading1" data-bs-parent="#accordion">
                      <div class="accordion-body">
                        Download the AutoSplash app, select your preferred service, choose a time and location, and confirm your booking—all in a few taps.
                      </div>
                    </div>
                  </div>
                
                  <div class="accordion-item">
                    <h3 class="accordion-header" id="heading2">
                      <button class="accordion-button shadow-none mb-0 bg-transparent collapsed" type="button" data-bs-toggle="collapse" data-bs-target="#collapse2" aria-expanded="false" aria-controls="collapse2">
                        Can I book for multiple vehicles?
                      </button>
                    </h3>
                    <div id="collapse2" class="accordion-collapse border-0 collapse" aria-labelledby="heading2" data-bs-parent="#accordion">
                      <div class="accordion-body">
                        Yes! You can schedule multiple bookings individually within the app. A different crew may handle each vehicle depending on availability.
                      </div>
                    </div>
                  </div>
                
                  <div class="accordion-item">
                    <h3 class="accordion-header" id="heading3">
                      <button class="accordion-button shadow-none mb-0 bg-transparent collapsed" type="button" data-bs-toggle="collapse" data-bs-target="#collapse3" aria-expanded="false" aria-controls="collapse3">
                        How do I modify an active order?
                      </button>
                    </h3>
                    <div id="collapse3" class="accordion-collapse border-0 collapse" aria-labelledby="heading3" data-bs-parent="#accordion">
                      <div class="accordion-body">
                        Open the app, go to Profile &gt; My Orders &gt; Upcoming, select the order you want to change, and choose 'Modify'. Changes can be made up to 1 hour before your scheduled time.
                      </div>
                    </div>
                  </div>
                
                  <div class="accordion-item">
                    <h3 class="accordion-header" id="heading4">
                      <button class="accordion-button shadow-none mb-0 bg-transparent collapsed" type="button" data-bs-toggle="collapse" data-bs-target="#collapse4" aria-expanded="false" aria-controls="collapse4">
                        Can I cancel a booking?
                      </button>
                    </h3>
                    <div id="collapse4" class="accordion-collapse border-0 collapse" aria-labelledby="heading4" data-bs-parent="#accordion">
                      <div class="accordion-body">
                        Yes. Navigate to Profile &gt; My Orders &gt; Upcoming, select the booking, and tap 'Cancel Order'. Cancellations are free if made at least 2 hours before the scheduled time.
                      </div>
                    </div>
                  </div>
                
                  <div class="accordion-item">
                    <h3 class="accordion-header" id="heading5">
                      <button class="accordion-button shadow-none mb-0 bg-transparent collapsed" type="button" data-bs-toggle="collapse" data-bs-target="#collapse5" aria-expanded="false" aria-controls="collapse5">
                        Do I need to be present for the service?
                      </button>
                    </h3>
                    <div id="collapse5" class="accordion-collapse border-0 collapse" aria-labelledby="heading5" data-bs-parent="#accordion">
                      <div class="accordion-body">
                        Preferably, but not mandatory. As long as your vehicle is accessible and the booking details are accurate, our team can complete the service without your presence.
                      </div>
                    </div>
                  </div>
            

              <!-- 💳 Payments & Refunds -->
              <div class="accordion-header category-header mt-5">
                <h4>💳 Payments & Refunds</h4>
              </div>

              <!--<div class="accordion-item">-->
              <!--  <h3 class="accordion-header" id="heading6">-->
              <!--    <button class="accordion-button shadow-none mb-0 bg-transparent collapsed" type="button" data-bs-toggle="collapse" data-bs-target="#collapse6" aria-expanded="false" aria-controls="collapse6">What payment methods do you accept?</button>-->
              <!--  </h3>-->
              <!--  <div id="collapse6" class="accordion-collapse border-0 collapse" aria-labelledby="heading6" data-bs-parent="#accordion">-->
              <!--    <div class="accordion-body">We accept credit and debit cards via the app. Apple Pay and Samsung Pay support is coming soon. Cash on delivery is not accepted.</div>-->
              <!--  </div>-->
              <!--</div>-->

              <!--<div class="accordion-item">-->
              <!--  <h3 class="accordion-header" id="heading7">-->
              <!--    <button class="accordion-button shadow-none mb-0 bg-transparent collapsed" type="button" data-bs-toggle="collapse" data-bs-target="#collapse7" aria-expanded="false" aria-controls="collapse7">When will I be charged?</button>-->
              <!--  </h3>-->
              <!--  <div id="collapse7" class="accordion-collapse border-0 collapse" aria-labelledby="heading7" data-bs-parent="#accordion">-->
              <!--    <div class="accordion-body">Payment is processed at the time of booking through the app.</div>-->
              <!--  </div>-->
              <!--</div>-->

              <!--<div class="accordion-item">-->
              <!--  <h3 class="accordion-header" id="heading8">-->
              <!--    <button class="accordion-button shadow-none mb-0 bg-transparent collapsed" type="button" data-bs-toggle="collapse" data-bs-target="#collapse8" aria-expanded="false" aria-controls="collapse8">How do refunds work?</button>-->
              <!--  </h3>-->
              <!--  <div id="collapse8" class="accordion-collapse border-0 collapse" aria-labelledby="heading8" data-bs-parent="#accordion">-->
              <!--    <div class="accordion-body">If we are unable to complete your wash, the amount will be refunded automatically to your original payment method within 5–7 business days.</div>-->
              <!--  </div>-->
              <!--</div>-->
              
              <div class="accordion-item">
                  <h3 class="accordion-header" id="heading6">
                    <button class="accordion-button shadow-none mb-0 bg-transparent collapsed" type="button" data-bs-toggle="collapse" data-bs-target="#collapse6" aria-expanded="false" aria-controls="collapse6">
                      What payment methods do you accept?
                    </button>
                  </h3>
                  <div id="collapse6" class="accordion-collapse border-0 collapse" aria-labelledby="heading6" data-bs-parent="#accordion">
                    <div class="accordion-body">
                      We accept credit and debit cards via the app. Apple Pay and Samsung Pay support is coming soon. Cash on delivery is not accepted.
                    </div>
                  </div>
                </div>
                
                <div class="accordion-item">
                  <h3 class="accordion-header" id="heading7">
                    <button class="accordion-button shadow-none mb-0 bg-transparent collapsed" type="button" data-bs-toggle="collapse" data-bs-target="#collapse7" aria-expanded="false" aria-controls="collapse7">
                      When will I be charged?
                    </button>
                  </h3>
                  <div id="collapse7" class="accordion-collapse border-0 collapse" aria-labelledby="heading7" data-bs-parent="#accordion">
                    <div class="accordion-body">
                      Payment is processed at the time of booking through the app.
                    </div>
                  </div>
                </div>
                
                <div class="accordion-item">
                  <h3 class="accordion-header" id="heading8">
                    <button class="accordion-button shadow-none mb-0 bg-transparent collapsed" type="button" data-bs-toggle="collapse" data-bs-target="#collapse8" aria-expanded="false" aria-controls="collapse8">
                      How do refunds work?
                    </button>
                  </h3>
                  <div id="collapse8" class="accordion-collapse border-0 collapse" aria-labelledby="heading8" data-bs-parent="#accordion">
                    <div class="accordion-body">
                      If we are unable to complete your wash, the amount will be refunded automatically to your original payment method within 5–7 business days.
                    </div>
                  </div>
                </div>


              <!-- 🚗 Services -->
              <div class="accordion-header category-header mt-5">
                <h4>🚗 Services</h4>
              </div>

              <!--<div class="accordion-item">-->
              <!--  <h3 class="accordion-header" id="heading9">-->
              <!--    <button class="accordion-button shadow-none mb-0 bg-transparent collapsed" type="button" data-bs-toggle="collapse" data-bs-target="#collapse9" aria-expanded="false" aria-controls="collapse9">What services do you offer?</button>-->
              <!--  </h3>-->
              <!--  <div id="collapse9" class="accordion-collapse border-0 collapse" aria-labelledby="heading9" data-bs-parent="#accordion">-->
              <!--    <div class="accordion-body">We offer Express Washes, Premium Detailing, Full Interior & Exterior services, and Eco-Friendly Waterless options. Full details are available in the app.</div>-->
              <!--  </div>-->
              <!--</div>-->

              <!--<div class="accordion-item">-->
              <!--  <h3 class="accordion-header" id="heading10">-->
              <!--    <button class="accordion-button shadow-none mb-0 bg-transparent collapsed" type="button" data-bs-toggle="collapse" data-bs-target="#collapse10" aria-expanded="false" aria-controls="collapse10">Do you use eco-friendly products?</button>-->
              <!--  </h3>-->
              <!--  <div id="collapse10" class="accordion-collapse border-0 collapse" aria-labelledby="heading10" data-bs-parent="#accordion">-->
              <!--    <div class="accordion-body">Yes! Our waterless options and detailing products are eco-conscious and safe for your vehicle and the environment.</div>-->
              <!--  </div>-->
              <!--</div>-->

              <!--<div class="accordion-item">-->
              <!--  <h3 class="accordion-header" id="heading11">-->
              <!--    <button class="accordion-button shadow-none mb-0 bg-transparent collapsed" type="button" data-bs-toggle="collapse" data-bs-target="#collapse11" aria-expanded="false" aria-controls="collapse11">How long does a typical service take?</button>-->
              <!--  </h3>-->
              <!--  <div id="collapse11" class="accordion-collapse border-0 collapse" aria-labelledby="heading11" data-bs-parent="#accordion">-->
              <!--    <div class="accordion-body">Services range from 20 minutes (Express) to 90 minutes (Full Detail), depending on the package.</div>-->
              <!--  </div>-->
              <!--</div>-->

              <!--<div class="accordion-item">-->
              <!--  <h3 class="accordion-header" id="heading12">-->
              <!--    <button class="accordion-button shadow-none mb-0 bg-transparent collapsed" type="button" data-bs-toggle="collapse" data-bs-target="#collapse12" aria-expanded="false" aria-controls="collapse12">What if my car is very dirty?</button>-->
              <!--  </h3>-->
              <!--  <div id="collapse12" class="accordion-collapse border-0 collapse" aria-labelledby="heading12" data-bs-parent="#accordion">-->
              <!--    <div class="accordion-body">No problem! Our technicians are trained to handle all conditions. However, extra dirty vehicles may require additional time.</div>-->
              <!--  </div>-->
              <!--</div>-->
              
              <div class="accordion-item">
              <h3 class="accordion-header" id="heading9">
                <button class="accordion-button shadow-none mb-0 bg-transparent collapsed" type="button" data-bs-toggle="collapse" data-bs-target="#collapse9" aria-expanded="false" aria-controls="collapse9">
                  What services do you offer?
                </button>
              </h3>
              <div id="collapse9" class="accordion-collapse border-0 collapse" aria-labelledby="heading9" data-bs-parent="#accordion">
                <div class="accordion-body">
                  We offer Express Washes, Premium Detailing, and Full Interior &amp; Exterior services. Full details are available in the app.
                </div>
              </div>
            </div>
            
            <div class="accordion-item">
              <h3 class="accordion-header" id="heading10">
                <button class="accordion-button shadow-none mb-0 bg-transparent collapsed" type="button" data-bs-toggle="collapse" data-bs-target="#collapse10" aria-expanded="false" aria-controls="collapse10">
                  Do you use eco-friendly products?
                </button>
              </h3>
              <div id="collapse10" class="accordion-collapse border-0 collapse" aria-labelledby="heading10" data-bs-parent="#accordion">
                <div class="accordion-body">
                  Yes! Our water-based detailing products are eco-conscious and safe for your vehicle and the environment.
                </div>
              </div>
            </div>
            
            <div class="accordion-item">
              <h3 class="accordion-header" id="heading11">
                <button class="accordion-button shadow-none mb-0 bg-transparent collapsed" type="button" data-bs-toggle="collapse" data-bs-target="#collapse11" aria-expanded="false" aria-controls="collapse11">
                  How long does a typical service take?
                </button>
              </h3>
              <div id="collapse11" class="accordion-collapse border-0 collapse" aria-labelledby="heading11" data-bs-parent="#accordion">
                <div class="accordion-body">
                  Services range from 20 minutes (Express) to 90 minutes (Full Detail), depending on the package.
                </div>
              </div>
            </div>
            
            <div class="accordion-item">
              <h3 class="accordion-header" id="heading12">
                <button class="accordion-button shadow-none mb-0 bg-transparent collapsed" type="button" data-bs-toggle="collapse" data-bs-target="#collapse12" aria-expanded="false" aria-controls="collapse12">
                  What if my car is very dirty?
                </button>
              </h3>
              <div id="collapse12" class="accordion-collapse border-0 collapse" aria-labelledby="heading12" data-bs-parent="#accordion">
                <div class="accordion-body">
                  No problem! Our technicians are trained to handle all conditions. However, extra dirty vehicles may require additional time.
                </div>
              </div>
            </div>


              <!-- 📱 App & Account -->
              <div class="accordion-header category-header mt-5">
                <h4>📱 App & Account</h4>
              </div>

              <!--<div class="accordion-item">-->
              <!--  <h3 class="accordion-header" id="heading13">-->
              <!--    <button class="accordion-button shadow-none mb-0 bg-transparent collapsed" type="button" data-bs-toggle="collapse" data-bs-target="#collapse13" aria-expanded="false" aria-controls="collapse13">Why can't I download the app?</button>-->
              <!--  </h3>-->
              <!--  <div id="collapse13" class="accordion-collapse border-0 collapse" aria-labelledby="heading13" data-bs-parent="#accordion">-->
              <!--    <div class="accordion-body">Ensure your device meets the requirements. You can download from the App Store [iOS] or Google Play [Android]. Still having trouble? Contact our support team.</div>-->
              <!--  </div>-->
              <!--</div>-->

              <!--<div class="accordion-item">-->
              <!--  <h3 class="accordion-header" id="heading14">-->
              <!--    <button class="accordion-button shadow-none mb-0 bg-transparent collapsed" type="button" data-bs-toggle="collapse" data-bs-target="#collapse14" aria-expanded="false" aria-controls="collapse14">How do I update my personal info?</button>-->
              <!--  </h3>-->
              <!--  <div id="collapse14" class="accordion-collapse border-0 collapse" aria-labelledby="heading14" data-bs-parent="#accordion">-->
              <!--    <div class="accordion-body">In the app, go to Menu (≡) > Profile to update your contact and vehicle details.</div>-->
              <!--  </div>-->
              <!--</div>-->

              <!--<div class="accordion-item">-->
              <!--  <h3 class="accordion-header" id="heading15">-->
              <!--    <button class="accordion-button shadow-none mb-0 bg-transparent collapsed" type="button" data-bs-toggle="collapse" data-bs-target="#collapse15" aria-expanded="false" aria-controls="collapse15">How do I reset my password?</button>-->
              <!--  </h3>-->
              <!--  <div id="collapse15" class="accordion-collapse border-0 collapse" aria-labelledby="heading15" data-bs-parent="#accordion">-->
              <!--    <div class="accordion-body">Tap 'Forgot Password' on the login screen and follow the instructions to reset via email.</div>-->
              <!--  </div>-->
              <!--</div>-->
              
                <div class="accordion-item">
                  <h3 class="accordion-header" id="heading13">
                    <button class="accordion-button shadow-none mb-0 bg-transparent collapsed" type="button" data-bs-toggle="collapse" data-bs-target="#collapse13" aria-expanded="false" aria-controls="collapse13">
                      Why can’t I download the app?
                    </button>
                  </h3>
                  <div id="collapse13" class="accordion-collapse border-0 collapse" aria-labelledby="heading13" data-bs-parent="#accordion">
                    <div class="accordion-body">
                      Ensure your device meets the requirements. You can download from the App Store [iOS] or Google Play [Android]. Still having trouble? Contact our support team.
                    </div>
                  </div>
                </div>
                
                <div class="accordion-item">
                  <h3 class="accordion-header" id="heading14">
                    <button class="accordion-button shadow-none mb-0 bg-transparent collapsed" type="button" data-bs-toggle="collapse" data-bs-target="#collapse14" aria-expanded="false" aria-controls="collapse14">
                      How do I update my personal info?
                    </button>
                  </h3>
                  <div id="collapse14" class="accordion-collapse border-0 collapse" aria-labelledby="heading14" data-bs-parent="#accordion">
                    <div class="accordion-body">
                      In the app, go to Menu (≡) &gt; Profile to update your contact and vehicle details.
                    </div>
                  </div>
                </div>
                
                <div class="accordion-item">
                  <h3 class="accordion-header" id="heading15">
                    <button class="accordion-button shadow-none mb-0 bg-transparent collapsed" type="button" data-bs-toggle="collapse" data-bs-target="#collapse15" aria-expanded="false" aria-controls="collapse15">
                      How do I reset my password?
                    </button>
                  </h3>
                  <div id="collapse15" class="accordion-collapse border-0 collapse" aria-labelledby="heading15" data-bs-parent="#accordion">
                    <div class="accordion-body">
                      No password is required; an OTP (One Time Pin) will be sent to your phone number via SMS.
                    </div>
                  </div>
                </div>


              <!-- 🎁 Referral Program -->
              <div class="accordion-header category-header mt-5">
                <h4>🛠 Support & Issues</h4>
              </div>

              <!--<div class="accordion-item">-->
              <!--  <h3 class="accordion-header" id="heading16">-->
              <!--    <button class="accordion-button shadow-none mb-0 bg-transparent collapsed" type="button" data-bs-toggle="collapse" data-bs-target="#collapse16" aria-expanded="false" aria-controls="collapse16">How does the referral program work?</button>-->
              <!--  </h3>-->
              <!--  <div id="collapse16" class="accordion-collapse border-0 collapse" aria-labelledby="heading16" data-bs-parent="#accordion">-->
              <!--    <div class="accordion-body">Invite friends using your referral code in the app. When they complete their first wash, you both earn credits toward future services.</div>-->
              <!--  </div>-->
              <!--</div>-->

              <!--<div class="accordion-item">-->
              <!--  <h3 class="accordion-header" id="heading17">-->
              <!--    <button class="accordion-button shadow-none mb-0 bg-transparent collapsed" type="button" data-bs-toggle="collapse" data-bs-target="#collapse17" aria-expanded="false" aria-controls="collapse17">Where can I find my referral code?</button>-->
              <!--  </h3>-->
              <!--  <div id="collapse17" class="accordion-collapse border-0 collapse" aria-labelledby="heading17" data-bs-parent="#accordion">-->
              <!--    <div class="accordion-body">Open the app, go to Menu (≡) > Refer a Friend. You'll find your code and sharing options.</div>-->
              <!--  </div>-->
              <!--</div>-->

              <!--<div class="accordion-item">-->
              <!--  <h3 class="accordion-header" id="heading18">-->
              <!--    <button class="accordion-button shadow-none mb-0 bg-transparent collapsed" type="button" data-bs-toggle="collapse" data-bs-target="#collapse18" aria-expanded="false" aria-controls="collapse18">When are credits applied?</button>-->
              <!--  </h3>-->
              <!--  <div id="collapse18" class="accordion-collapse border-0 collapse" aria-labelledby="heading18" data-bs-parent="#accordion">-->
              <!--    <div class="accordion-body">Credits are applied after your friend completes their first booking.</div>-->
              <!--  </div>-->
              <!--</div>-->

              <!-- 🛠 Support & Issues -->
              <!--<div class="accordion-header category-header mt-5">-->
              <!--  <h4>🛠 Support & Issues</h4>-->
              <!--</div>-->

              <!--<div class="accordion-item">-->
              <!--  <h3 class="accordion-header" id="heading19">-->
              <!--    <button class="accordion-button shadow-none mb-0 bg-transparent collapsed" type="button" data-bs-toggle="collapse" data-bs-target="#collapse19" aria-expanded="false" aria-controls="collapse19">What if there's a problem with my service?</button>-->
              <!--  </h3>-->
              <!--  <div id="collapse19" class="accordion-collapse border-0 collapse" aria-labelledby="heading19" data-bs-parent="#accordion">-->
              <!--    <div class="accordion-body">We're here to help. Please contact us through the app or email support@autosplash.ae, and we'll resolve it promptly.</div>-->
              <!--  </div>-->
              <!--</div>-->

              <!--<div class="accordion-item">-->
              <!--  <h3 class="accordion-header" id="heading20">-->
              <!--    <button class="accordion-button shadow-none mb-0 bg-transparent collapsed" type="button" data-bs-toggle="collapse" data-bs-target="#collapse20" aria-expanded="false" aria-controls="collapse20">Will the crew call me when they arrive?</button>-->
              <!--  </h3>-->
              <!--  <div id="collapse20" class="accordion-collapse border-0 collapse" aria-labelledby="heading20" data-bs-parent="#accordion">-->
              <!--    <div class="accordion-body">Our crew operates efficiently and will only call if there is a difficulty locating your vehicle.</div>-->
              <!--  </div>-->
              <!--</div>-->

              <!--<div class="accordion-item">-->
              <!--  <h3 class="accordion-header" id="heading21">-->
              <!--    <button class="accordion-button shadow-none mb-0 bg-transparent collapsed" type="button" data-bs-toggle="collapse" data-bs-target="#collapse21" aria-expanded="false" aria-controls="collapse21">How can I contact customer support?</button>-->
              <!--  </h3>-->
              <!--  <div id="collapse21" class="accordion-collapse border-0 collapse" aria-labelledby="heading21" data-bs-parent="#accordion">-->
              <!--    <div class="accordion-body">You can reach us via the app chat feature or email. Support hours are 9AM–6PM, Sunday to Friday.</div>-->
              <!--  </div>-->
              <!--</div>-->
              
                <div class="accordion-item">
                  <h3 class="accordion-header" id="heading16">
                    <button class="accordion-button shadow-none mb-0 bg-transparent collapsed" type="button" data-bs-toggle="collapse" data-bs-target="#collapse16" aria-expanded="false" aria-controls="collapse16">
                      What if there’s a problem with my service?
                    </button>
                  </h3>
                  <div id="collapse16" class="accordion-collapse border-0 collapse" aria-labelledby="heading16" data-bs-parent="#accordion">
                    <div class="accordion-body">
                      We’re here to help. Please contact us through the app or email <a href="mailto:support@autosplash.ae">support@autosplash.ae</a>, and we’ll resolve it promptly.
                    </div>
                  </div>
                </div>
                
                <div class="accordion-item">
                  <h3 class="accordion-header" id="heading17">
                    <button class="accordion-button shadow-none mb-0 bg-transparent collapsed" type="button" data-bs-toggle="collapse" data-bs-target="#collapse17" aria-expanded="false" aria-controls="collapse17">
                      Will the crew call me when they arrive?
                    </button>
                  </h3>
                  <div id="collapse17" class="accordion-collapse border-0 collapse" aria-labelledby="heading17" data-bs-parent="#accordion">
                    <div class="accordion-body">
                      Our crew operates efficiently and will only call if there is a difficulty locating your vehicle.
                    </div>
                  </div>
                </div>
                
                <div class="accordion-item">
                  <h3 class="accordion-header" id="heading18">
                    <button class="accordion-button shadow-none mb-0 bg-transparent collapsed" type="button" data-bs-toggle="collapse" data-bs-target="#collapse18" aria-expanded="false" aria-controls="collapse18">
                      How can I contact customer support?
                    </button>
                  </h3>
                  <div id="collapse18" class="accordion-collapse border-0 collapse" aria-labelledby="heading18" data-bs-parent="#accordion">
                    <div class="accordion-body">
                      Feel free to reach out to us through the WhatsApp chat feature or email. For support, please email us at <a href="mailto:support@autosplash.ae">support@autosplash.ae</a>. Our office hours are 8:00&nbsp;AM–18:00&nbsp;PM, Monday–Sunday.
                    </div>
                  </div>
                </div>
                
                
                <div class="accordion-header category-header mt-5">
                    <h4>General</h4>
                </div>
                
                <div class="accordion-item">
                  <h3 class="accordion-header" id="heading19">
                    <button class="accordion-button shadow-none mb-0 bg-transparent collapsed" type="button" data-bs-toggle="collapse" data-bs-target="#collapse19" aria-expanded="false" aria-controls="collapse19">
                      🧴 1. What products do you use?
                    </button>
                  </h3>
                  <div id="collapse19" class="accordion-collapse border-0 collapse" aria-labelledby="heading19" data-bs-parent="#accordion">
                    <div class="accordion-body">
                      We use premium SONAX products — eco-friendly, biodegradable, and safe for all vehicles. They’re specially designed for deep cleaning and long-lasting shine without damaging paint, vinyl, or ceramic coatings. 🌿✨
                      <br><br>
                      <strong>Quick Reply Options:</strong><br>
                      • View our packages<br>
                      • Book a wash<br>
                      • Talk to our support team
                    </div>
                  </div>
                </div>
                
                <div class="accordion-item">
                  <h3 class="accordion-header" id="heading20">
                    <button class="accordion-button shadow-none mb-0 bg-transparent collapsed" type="button" data-bs-toggle="collapse" data-bs-target="#collapse20" aria-expanded="false" aria-controls="collapse20">
                      📦 2. Can you send me the packages?
                    </button>
                  </h3>
                  <div id="collapse20" class="accordion-collapse border-0 collapse" aria-labelledby="heading20" data-bs-parent="#accordion">
                    <div class="accordion-body">
                      Here’s a quick look at our package details:
                      <br><br>
                      🚘 <strong>Basic:</strong> Exterior foam wash – AED 55<br>
                      🚗 <strong>Blue:</strong> Basic + interior vacuum & dashboard wipe – AED 65<br>
                      🚙 <strong>Gold:</strong> Blue + tire shine & pressure wash – AED 75<br>
                      🏎️ <strong>Diamond:</strong> Full detailing (interior + exterior, seat shampooing, steam cleaning, etc.) – AED 150
                      <br><br>
                      <strong>Quick Reply Options:</strong><br>
                      • Download the App<br>
                      • View Price List<br>
                      • Book a Wash
                    </div>
                  </div>
                </div>
                
                <div class="accordion-item">
                  <h3 class="accordion-header" id="heading21">
                    <button class="accordion-button shadow-none mb-0 bg-transparent collapsed" type="button" data-bs-toggle="collapse" data-bs-target="#collapse21" aria-expanded="false" aria-controls="collapse21">
                      💰 3. What are the prices?
                    </button>
                  </h3>
                  <div id="collapse21" class="accordion-collapse border-0 collapse" aria-labelledby="heading21" data-bs-parent="#accordion">
                    <div class="accordion-body">
                      Prices start from AED 55 for the Basic Wash and vary depending on your vehicle and chosen package.
                      <br><br>
                      You can check the exact pricing and book instantly through our WhatsApp channel or download our AutoSplash App.
                      <br><br>
                      <strong>Quick Reply Options:</strong><br>
                      • Download the App<br>
                      • View Packages<br>
                      • Speak to Support
                    </div>
                  </div>
                </div>
                
                <div class="accordion-item">
                  <h3 class="accordion-header" id="heading22">
                    <button class="accordion-button shadow-none mb-0 bg-transparent collapsed" type="button" data-bs-toggle="collapse" data-bs-target="#collapse22" aria-expanded="false" aria-controls="collapse22">
                      🧽 4. How is the procedure?
                    </button>
                  </h3>
                  <div id="collapse22" class="accordion-collapse border-0 collapse" aria-labelledby="heading22" data-bs-parent="#accordion">
                    <div class="accordion-body">
                      It’s simple — we come to you!
                      <br><br>
                      1️⃣ Book through the AutoSplash App or WhatsApp.<br>
                      2️⃣ Choose your time and location and add your vehicle.<br>
                      3️⃣ Our professional team arrives and completes the selected service.
                      <br><br>
                      Fast, convenient, and spotless every time. 🚘💦
                      <br><br>
                      <strong>Quick Reply Options:</strong><br>
                      • Book Now<br>
                      • View Packages<br>
                      • Contact Support
                    </div>
                  </div>
                </div>
                
                <div class="accordion-item">
                  <h3 class="accordion-header" id="heading23">
                    <button class="accordion-button shadow-none mb-0 bg-transparent collapsed" type="button" data-bs-toggle="collapse" data-bs-target="#collapse23" aria-expanded="false" aria-controls="collapse23">
                      💎 5. What’s included in each package?
                    </button>
                  </h3>
                  <div id="collapse23" class="accordion-collapse border-0 collapse" aria-labelledby="heading23" data-bs-parent="#accordion">
                    <div class="accordion-body">
                      Here’s a quick summary:
                      <br><br>
                      ✨ <strong>Basic:</strong> Exterior foam wash<br>
                      ✨ <strong>Blue:</strong> Basic + interior vacuum & dashboard wipe<br>
                      ✨ <strong>Gold:</strong> Blue + tire shine & detailed surface cleaning<br>
                      ✨ <strong>Diamond:</strong> Gold + full detailing, seat shampoo, carpet steam clean, and polish
                      <br><br>
                      <strong>Quick Reply Options:</strong><br>
                      • View Full Package List<br>
                      • Book Now<br>
                      • Speak to Support
                    </div>
                  </div>
                </div>
                
                <div class="accordion-item">
                  <h3 class="accordion-header" id="heading24">
                    <button class="accordion-button shadow-none mb-0 bg-transparent collapsed" type="button" data-bs-toggle="collapse" data-bs-target="#collapse24" aria-expanded="false" aria-controls="collapse24">
                      🎁 6. Why isn’t the Diamond Package included in the promo?
                    </button>
                  </h3>
                  <div id="collapse24" class="accordion-collapse border-0 collapse" aria-labelledby="heading24" data-bs-parent="#accordion">
                    <div class="accordion-body">
                      Our Diamond Package is a premium, detailing service that requires extra time and specialized care. This package has been discounted already; however, it is available for a limited period.
                      <br><br>
                      <strong>Quick Reply Options:</strong><br>
                      • View Active Promos<br>
                      • Book Other Packages<br>
                      • Contact Support
                    </div>
                  </div>
                </div>

                <div class="accordion-item">
                  <h3 class="accordion-header" id="heading25">
                    <button class="accordion-button shadow-none mb-0 bg-transparent collapsed" type="button" data-bs-toggle="collapse" data-bs-target="#collapse25" aria-expanded="false" aria-controls="collapse25">
                      🌍 7. Do you service areas outside Dubai?
                    </button>
                  </h3>
                  <div id="collapse25" class="accordion-collapse border-0 collapse" aria-labelledby="heading25" data-bs-parent="#accordion">
                    <div class="accordion-body">
                      Currently, AutoSplash operates only within Dubai.<br>
                      We’ll be expanding to other emirates in the near future — follow us on social media or enable app notifications to stay updated!
                      <br><br>
                      <strong>Quick Reply Options:</strong><br>
                      • View Service Areas<br>
                      • Follow Us<br>
                      • Contact Support
                    </div>
                  </div>
                </div>
                
                






              
              
              
              
            </div>



            </div>
        </div>
    </div>
</section>

 
@stop

@section('script')
@stop