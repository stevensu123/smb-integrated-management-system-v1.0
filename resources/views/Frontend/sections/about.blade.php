 <!-- About us Section Starts -->
 <section class="about-us">
     <div class="container">
         <div class="row">
             <div class="col-md-12">
                 <!-- Section title start -->
                 <div class="section-title">
                     <h2 class="color-orange">About Us</h2>
                     <p>Lorem ipsum dolor sit amet, ipsum dolor sit amet</p>
                 </div>
                 <!-- Section title end -->
             </div>
         </div>

         <div class="row">
             <div class="col-md-4">
                 <!-- About Image Start -->
                 <div class="about-image wow fadeInLeft" data-wow-delay="0.3s">
                     <img src="{{ asset('Frontend/images/about.jpg') }}" />
                 </div>
                 <!-- About Image End -->
             </div>

             <div class="col-md-8">
                 <!-- About Content Start -->
                 <div class="about-content wow fadeInUp" data-wow-delay="0.6s">
                     <h3>Our Philosophy</h3>

                     <p>Dictumst non commodo consectetuer mi natoque porta senectus montes, scelerisque. Pede volutpat
                         natoque eros dictumst. Enim hac hac imperdiet dictumst primis pulvinar sociis. Ac rutrum
                         venenatis pede potenti nisl mi elit semper montes diam. Placerat Curae..</p>

                     <p>Nam molestie fringilla lorem, sociosqu tempus, mi. Bibendum. Tellus nullam vitae velit magna
                         fringilla interdum tellus imperdiet. Ut congue pellentesque gravida ultrices auctor mauris nunc
                         facilisis maecenas gravida pulvinar molestie magna.</p>
                 </div>
                 <!-- About Content End -->

                 <!-- About Social Link Starts -->
                 <div class="about-social-links">
                     @if ($about)
                         <div class="about-social-links">

                             @if ($about->facebook_active && $about->facebook_url)
                                 <a href="{{ $about->facebook_url }}"><i class="fa fa-facebook"></i></a>
                             @endif

                             @if ($about->twitter_active && $about->twitter_url)
                                 <a href="{{ $about->twitter_url }}"><i class="fa fa-twitter"></i></a>
                             @endif

                             @if ($about->linkedin_active && $about->linkedin_url)
                                 <a href="{{ $about->linkedin_url }}"><i class="fa fa-linkedin"></i></a>
                             @endif

                             @if ($about->instagram_active && $about->instagram_url)
                                 <a href="{{ $about->instagram_url }}"><i class="fa fa-instagram"></i></a>
                             @endif

                         </div>
                     @endif
                 </div>
                 <!-- About Social Link Ends -->
             </div>
         </div>
     </div>
 </section>
 <!-- About us Section Ends -->
