<!-- Start Footer Area -->
<footer class="footer">
    <!-- Footer Top -->
    <div class="footer-top section">
        <div class="container">
            <div class="row">
                <div class="col-lg-5 col-md-6 col-12">
                    <!-- Single Widget -->
                    <div class="single-footer about">
                     <div class="logo text-start">
  <a href="{{ url('/') }}">
    <img src="{{ asset('frontend/images/HYADES.jpg') }}" alt="Logo" class="footer-logo">
  </a>
</div>

<style>
  .footer-logo {
    width: 140px; /* Adjust logo size as needed */
    height: auto;
    object-fit: contain;
    transition: transform 0.3s ease;
    opacity: 0.95;
  }

  .footer-logo:hover {
    transform: scale(1.05);
    opacity: 1;
  }

  /* Optional: fine-tune footer spacing/alignment */
  .logo {
    text-align: left !important;
  }

  @media (max-width: 768px) {
    .footer-logo {
      width: 110px;
    }
  }
</style>

                        @php
                            $settings = DB::table('settings')->get();
                        @endphp
                        <p class="text">
                            HYADES is an Indian-based leather goods company dedicated to crafting high-quality, stylish, and durable products for everyday use. Our collections blend contemporary design with expert craftsmanship, using carefully selected materials to deliver timeless elegance with each piece.
                        </p>
                        <p class="call">
                            Need Help? Call us 24/7
                            <span><a href="tel:9625713356">9625713356</a></span>
                        </p>
                    </div>
                    <!-- End Single Widget -->
                </div>

                <div class="col-lg-2 col-md-6 col-12">
                    <!-- Single Widget -->
                    <div class="single-footer links">
                        <h4>Information</h4>
                        <ul>
                            <li><a href="{{ route('about-us') }}">About Us</a></li>
                            <li><a href="#">Return & Refund Policy</a></li>
                            <li><a href="#">Shipping Policy</a></li>
                            <li><a href="#">Payment & Invoice</a></li>
                            <li><a href="{{ route('contact') }}">Contact Us</a></li>
                        </ul>
                    </div>
                    <!-- End Single Widget -->
                </div>

                <div class="col-lg-2 col-md-6 col-12">
                    <!-- Single Widget -->
                    <div class="single-footer links">
                        <h4>Customer Service</h4>
                        <ul>
                            <li><a href="#">FAQ</a></li>
                            <li><a href="#">Terms & Conditions</a></li>
                            <li><a href="#">Privacy Policy</a></li>
                            <li><a href="#">Help Center</a></li>
                        </ul>
                    </div>
                    <!-- End Single Widget -->
                </div>

                <div class="col-lg-3 col-md-6 col-12">
                    <!-- Single Widget -->
                    <div class="single-footer social">
                        <h4>Get In Touch</h4>
                        <!-- Single Widget -->
                        <div class="contact">
                            <ul>
                                <li>
                                    <a href="https://www.google.com/maps/place/HYADES+GROUP/@28.6487205,77.2165998,675m/data=!3m2!1e3!4b1!4m6!3m5!1s0x390cfd7f9c3cb825:0x679d5675213f832a!8m2!3d28.6487205!4d77.2165998!16s%2Fg%2F11xm5tn_d9" target="_blank">
                                        Plot No. 19, House No. 7326, G. Floor, Gali No.-1, Aram Nagar, (Near Tourist Hotel) Pahar Ganj, New Delhi-110055
                                    </a>
                                </li>
                                <li><a href="mailto:hyadesgroup62@gmail.com">hyadesgroup62@gmail.com</a></li>
                                <li><a href="tel:9625713356">9625713356</a></li>
                            </ul>
                        </div>
                        <!-- End Single Widget -->
                        <div class="sharethis-inline-follow-buttons">
                            <a href="https://www.instagram.com/hyades.group" target="_blank" style="margin-right:8px;">
                                <i class="fab fa-instagram"></i>
                            </a>
                            <a href="https://www.threads.net/@hyades.group" target="_blank" style="margin-right:8px;">
                                <i class="fab fa-threads"></i>
                            </a>
                            <a href="https://twitter.com/hyadesgroup" target="_blank" style="margin-right:8px;">
                                <i class="fab fa-twitter"></i>
                            </a>
                            <a href="https://wa.me/919625713356" target="_blank">
                                <i class="fab fa-whatsapp"></i>
                            </a>
                        </div>
                    </div>
                    <!-- End Single Widget -->
                </div>
            </div>
        </div>
    </div>
    <!-- End Footer Top -->
    <div class="copyright">
        <div class="container">
            <div class="inner">
                <div class="row">
                    <div class="col-lg-6 col-12">
                        <div class="left">
                            <p>
                                {{ date('Y') }}
                                <a href="https://hyadesgroup.com" target="_blank">Hyades Group</a> -
                                All Rights Reserved.
                            </p>
                        </div>
                    </div>
                    <div class="col-lg-6 col-12">
                        <div class="right">
                            <img src="{{ asset('backend/img/payments.png') }}" alt="#">
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</footer>
<!-- /End Footer Area -->

	<!-- /End Footer Area -->
 
	<!-- Jquery -->
    <script src="{{asset('frontend/js/jquery.min.js')}}"></script>
    <script src="{{asset('frontend/js/jquery-migrate-3.0.0.js')}}"></script>
	<script src="{{asset('frontend/js/jquery-ui.min.js')}}"></script>
	<!-- Popper JS -->
	<script src="{{asset('frontend/js/popper.min.js')}}"></script>
	<!-- Bootstrap JS -->
	<script src="{{asset('frontend/js/bootstrap.min.js')}}"></script>
	<!-- Color JS -->
	<script src="{{asset('frontend/js/colors.js')}}"></script>
	<!-- Slicknav JS -->
	<script src="{{asset('frontend/js/slicknav.min.js')}}"></script>
	<!-- Owl Carousel JS -->
	<script src="{{asset('frontend/js/owl-carousel.js')}}"></script>
	<!-- Magnific Popup JS -->
	<script src="{{asset('frontend/js/magnific-popup.js')}}"></script>
	<!-- Waypoints JS -->
	<script src="{{asset('frontend/js/waypoints.min.js')}}"></script>
	<!-- Countdown JS -->
	<script src="{{asset('frontend/js/finalcountdown.min.js')}}"></script>
	<!-- Nice Select JS -->
	<script src="{{asset('frontend/js/nicesellect.js')}}"></script>
	<!-- Flex Slider JS -->
	<script src="{{asset('frontend/js/flex-slider.js')}}"></script>
	<!-- ScrollUp JS -->
	<script src="{{asset('frontend/js/scrollup.js')}}"></script>
	<!-- Onepage Nav JS -->
	<script src="{{asset('frontend/js/onepage-nav.min.js')}}"></script>
	{{-- Isotope --}}
	<script src="{{asset('frontend/js/isotope/isotope.pkgd.min.js')}}"></script>
	<!-- Easing JS -->
	<script src="{{asset('frontend/js/easing.js')}}"></script>

	<!-- Active JS -->
	<script src="{{asset('frontend/js/active.js')}}"></script>

	
	@stack('scripts')
	<script>
		setTimeout(function(){
		  $('.alert').slideUp();
		},5000);
		$(function() {
		// ------------------------------------------------------- //
		// Multi Level dropdowns
		// ------------------------------------------------------ //
			$("ul.dropdown-menu [data-toggle='dropdown']").on("click", function(event) {
				event.preventDefault();
				event.stopPropagation();

				$(this).siblings().toggleClass("show");


				if (!$(this).next().hasClass('show')) {
				$(this).parents('.dropdown-menu').first().find('.show').removeClass("show");
				}
				$(this).parents('li.nav-item.dropdown.show').on('hidden.bs.dropdown', function(e) {
				$('.dropdown-submenu .show').removeClass("show");
				});

			});
		});
	  </script>
