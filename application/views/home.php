    <!--================Banner Area =================-->
    <section class="banner_area">
        <div class="booking_table d_flex align-items-center">
            <div class="overlay bg-parallax" data-stellar-ratio="0.9" data-stellar-vertical-offset="0"
                data-background=""></div>
            <div class="container">
                <div class="banner_content text-center">
                    <h6><b>HOTEL TARA - </b> Peace & Spiritual Serenity</h6>
                    <h2>Restful Stays for Divine Destination</h2>
                    <!-- <p>
    					Discover comfort and tranquility in the sacred town of Itkhori, home to the
    					renowned Bhadrakali Temple. Whether you’re on a spiritual journey or a peaceful
    					getaway, our hotel offers the perfect blend of devotion, comfort, and hospitality.
    				</p> -->
                    <a href="<?php echo base_url('welcome/accomodation'); ?>" class="btn theme_btn button_hover">Book
                        Your Stay
                    </a>
                </div>

            </div>
        </div>
        <div class="hotel_booking_area position">
            <div class="container">
                <!-- <form action="<?php echo base_url('availability/check'); ?>" method="GET" id="main_booking_form"> -->
                <?php echo form_open('availability/check', array('id' => 'main_booking_form')); ?>
                <div class="hotel_booking_table">
                    <div class="col-md-3">
                        <h2>Book Your<br> Room</h2>
                    </div>
                    <div class="col-md-9">
                        <div class="boking_table">
                            <div class="row">
                                <div class="col-md-4">
                                    <div class="book_tabel_item">
                                        <div class="form-group">
                                            <div class='input-group'>
                                                <input type='text' id="arrival_date" name="arrival_date"
                                                    class="form-control" placeholder="Check-in Date" readonly
                                                    required />
                                                <span class="input-group-addon"><i class="fa fa-calendar"></i></span>
                                            </div>
                                        </div>
                                        <div class="form-group">
                                            <div class='input-group'>
                                                <input type='text' id="departure_date" name="departure_date"
                                                    class="form-control" placeholder="Check-out Date" readonly
                                                    required />
                                                <span class="input-group-addon"><i class="fa fa-calendar"></i></span>
                                            </div>
                                        </div>
                                    </div>
                                </div>

                                <div class="col-md-4">
                                    <div class="book_tabel_item">
                                        <div class="input-group">
                                            <input type="number" name="adults" id="adults"
                                                class="form-control custom-input" placeholder="Adults" min="1" max="12"
                                                required>
                                        </div>

                                        <div class="input-group">
                                            <input type="number" name="children" id="children"
                                                class="form-control children-input" placeholder="Children(Below age 10)"
                                                min="0" max="10">
                                        </div>
                                    </div>
                                </div>

                                <div class="col-md-4">
                                    <div class="book_tabel_item">
                                        <div class="input-group">
                                            <select class="wide" name="rooms" required>
                                                <option value="" data-display="Rooms">Rooms</option>
                                                <option value="1">01 Room</option>
                                                <option value="2">02 Rooms</option>
                                                <option value="2">03 Rooms</option>
                                                <option value="2">04 Rooms</option>
                                                <option value="2">05 Rooms</option>
                                                <option value="2">06 Rooms</option>
                                            </select>
                                        </div>
                                        <button type="submit" class="book_now_btn button_hover"
                                            style="width:100%; border:none; cursor:pointer;">Check
                                            Availability</button>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
                <?php echo form_close(); ?>
            </div>
        </div>
    </section>
    <!--================Banner Area =================-->

    <!--================ Accomodation Area  =================-->
    <section class="accomodation_area section_gap">
        <div class="container">
            <div class="section_title text-center">
                <h2 class="title_color">Hotel Accomodation</h2>
                <p>We all live in an age that belongs to the young at heart. Life that is becoming extremely fast, </p>
            </div>
            <div class="row mb_30">
                <div class="col-lg-3 col-sm-6">
                    <div class="accomodation_item text-center">
                        <div class="hotel_img">
                            <img src="image/room1.jpg" alt="">
                        </div>
                        <a href="#">
                            <h4 class="sec_h4">Non A.C Room</h4>
                        </a>
                        <h5>₹ 799<small>/night</small></h5>
                    </div>
                </div>
                <div class="col-lg-3 col-sm-6">
                    <div class="accomodation_item text-center">
                        <div class="hotel_img">
                            <img src="image/room2.jpg" alt="">
                        </div>
                        <a href="#">
                            <h4 class="sec_h4">Non A.C Room</h4>
                        </a>
                        <h5>₹ 799<small>/night</small></h5>
                    </div>
                </div>
                <div class="col-lg-3 col-sm-6">
                    <div class="accomodation_item text-center">
                        <div class="hotel_img">
                            <img src="image/room3.jpg" alt="">
                        </div>
                        <a href="#">
                            <h4 class="sec_h4">A.C Room</h4>
                        </a>
                        <h5>₹ 999<small>/night</small></h5>
                    </div>
                </div>
                <div class="col-lg-3 col-sm-6">
                    <div class="accomodation_item text-center">
                        <div class="hotel_img">
                            <img src="image/room4.jpg" alt="">
                        </div>
                        <a href="#">
                            <h4 class="sec_h4">A.C Room</h4>
                        </a>
                        <h5>₹ 999<small>/night</small></h5>
                    </div>
                </div>
            </div>
        </div>
    </section>
    <!--================ Accomodation Area  =================-->

    <!--================ Location Area Start =================-->
    <section class="location_area py-5" style="background:#f9f9f9;">
        <div class="container">
            <!-- Section Title -->
            <div class="section_title text-center mb-4">
                <h2 class="title_color">Find Us Easily</h2>
                <p>Reach Hotel Tara effortlessly with clear directions and contact details</p>
            </div>

            <!-- Main Box -->
            <div class="row shadow-sm rounded p-3 bg-white">

                <!-- LEFT BOX: CONTACT & ADDRESS -->
                <div class="col-md-5 mb-3">
                    <div class="location_box p-3 h-100" style="background:#fff; border-radius:8px;">
                        <h4 class="sec_h4 mb-2">Hotel Tara</h4>

                        <p class="mb-3" style="font-size:14px;">
                            A premium venue for stay, weddings, parties, and special celebrations,
                            offering elegance, comfort, and warm hospitality.
                        </p>

                        <div class="info_item mb-2">
                            <i class="fa fa-map-marker text-primary mr-2"></i>
                            <span>Near Girl High School, Chatti Road, Itkori, Chatra-825408, Jharkhand</span>
                        </div>

                        <div class="info_item mb-2">
                            <i class="fa fa-phone text-primary mr-2"></i>
                            <span>Event Manager: +91 9XXXXXXXXX</span>
                        </div>

                        <div class="info_item mb-3">
                            <i class="fa fa-envelope text-primary mr-2"></i>
                            <span>info@hoteltara.com</span>
                        </div>

                        <hr style="margin:10px 0;">

                        <h6 class="mb-2" style="font-weight:600;">Distance from Major Cities & locations</h6>
                        <ul class="distance_list" style="padding-left:0; font-size:13px;">
							<li>Bhadrakali Mandir <span>2 km (5 mins drive)</span></li>
							<li>Hazaribagh <span>40 km (1 hr drive)</span></li>
							<li>Gaya <span>75 km (2 hrs drive)</span></li>
							<li>Bokaro <span>110 km (2 hrs 30 mins drive)</span></li>
							<li>Dhanbad <span>135 km (3 hrs drive)</span></li>
							<li>Ranchi <span>140 km (3 hrs 15 mins drive)</span></li>
							<li>Patna <span>175 km (4 hrs 30 mins drive)</span></li>
							<li>Aurangabad <span>145 km (3 hrs 15 mins drive)</span></li>
							<li>Jamshedpur <span>265 km (5 hrs 30 mins drive)</span></li>
						</ul>
                    </div>
                </div>

                <!-- RIGHT BOX: MAP -->
                <div class="col-md-7 mb-3">
                    <div class="map_box h-100 rounded shadow-sm overflow-hidden">
                        <iframe
                            src="https://www.google.com/maps/embed?pb=!1m18!1m12!1m3!1d3620.3591942886753!2d85.15888671501242!3d24.299296184105998!2m3!1f0!2f0!3f0!3m2!1i1024!2i768!4f13.1!3m3!1m2!1s0x39f345002f6022f5%3A0xa85b6102fd976603!2sHotel%20Tara%20Palace!5e0!3m2!1sen!2sin!4v1706535000000!5m2!1sen!2sin"
                            width="100%" height="100%" style="border:0;" allowfullscreen="" loading="lazy">
                        </iframe>
                    </div>
                </div>

            </div>
        </div>
    </section>

    <!--================ Location Area end =================-->


    <!--================ Facilities Area  =================-->
    <section class="facilities_area section_gap">
    <div class="overlay bg-parallax" data-stellar-ratio="0.8" data-stellar-vertical-offset="0" data-background="">
    </div>
    <div class="container">
        <div class="section_title text-center">
            <h2 class="title_w">Our Premium Services & Packages</h2>
            <p>We provide world-class arrangements for your most precious moments.</p>
        </div>
        <div class="row mb_30">
            <div class="col-lg-4 col-md-6">
                <div class="facilities_item text-center">
                    <h4 class="sec_h4"><i class="fa fa-heart"></i>Marriage Bookings</h4>
                    <p>Grand venues and exquisite decor designed to make your special day a royal and unforgettable experience.</p>
                </div>
            </div>
            <div class="col-lg-4 col-md-6">
                <div class="facilities_item text-center">
                    <h4 class="sec_h4"><i class="fa fa-birthday-cake"></i>Birthday Parties</h4>
                    <p>Celebrate life with vibrant themes, customized catering, and a fun-filled atmosphere for all age groups.</p>
                </div>
            </div>
            <div class="col-lg-4 col-md-6">
                <div class="facilities_item text-center">
                    <h4 class="sec_h4"><i class="fa fa-briefcase"></i>Corporate Meets</h4>
                    <p>Professional conference halls equipped with modern tech for seamless meetings and executive retreats.</p>
                </div>
            </div>
            <div class="col-lg-4 col-md-6">
                <div class="facilities_item text-center">
                    <h4 class="sec_h4"><i class="fa fa-star"></i>Event Parties</h4>
                    <p>From social gatherings to themed nights, we provide the perfect space for high-energy celebrations.</p>
                </div>
            </div>
            <div class="col-lg-4 col-md-6">
                <div class="facilities_item text-center">
                    <h4 class="sec_h4"><i class="fa fa-cutlery"></i>Gourmet Catering</h4>
                    <p>A multi-cuisine dining experience tailored to match the specific menu requirements of your event.</p>
                </div>
            </div>
            <div class="col-lg-4 col-md-6">
                <div class="facilities_item text-center">
                    <h4 class="sec_h4"><i class="fa fa-ellipsis-h"></i>Other Celebrations</h4>
                    <p>Anniversaries, engagement ceremonies, or private dinners—we cater to every unique request you have.</p>
                </div>
            </div>
        </div>
    </div>
</section>
    <!--================ Facilities Area  =================-->

    <!--================ About History Area  =================-->
    <section class="about_history_area section_gap">
        <div class="container">
            <div class="row">
                <div class="col-md-6 d_flex align-items-center">
                    <div class="about_content ">
                        <h2 class="title title_color">About Us <br>& Our History</h2>
                        <p>Nestled in the spiritual town of Itkhori, just minutes from the revered Bhadrakali Temple,
                            our hotel offers a perfect blend of comfort, tradition, and warm hospitality. Established to
                            serve pilgrims, tourists, and travelers, we are committed to providing a peaceful stay with
                            modern amenities in a calm and culturally rich environment. Our mission is to ensure every
                            guest enjoys comfort, cleanliness, and personalized service, while our vision is to become
                            the most trusted and preferred hotel in Itkhori—celebrated for quality, sincerity, and
                            respect for the region’s spiritual and historical heritage.</p>
                        <a href="#" class="button_hover theme_btn_two">Request Custom Price</a>
                    </div>
                </div>
                <style>
                .big-img {
                    width: 100%;
                    max-height: 500px;
                    object-fit: cover;
                }
                </style>

                <div class="col-md-6">
                    <img class="img-fluid big-img" src="image/bhadrakali.jpg" alt="img">
                </div>

            </div>
        </div>
    </section>
    <!--================ About History Area  =================-->

    <!--================ Testimonial Area  =================-->
    <section class="testimonial_area section_gap">
        <div class="container">
            <div class="section_title text-center">
                <h2 class="title_color">Testimonials from Our Clients</h2>
                <p>Our guests share their experiences and moments created with us</p>
            </div>
            <div class="testimonial_slider owl-carousel">

                <div class="media testimonial_item">
                    <img class="rounded-circle" src="image/nav-team.jpg" alt="" style="width:80px; height:80px;">
                    <div class="media-body">
                        <p>
                            Hotel Tara exceeded our expectations. The decoration, ambience,
                            and service were truly exceptional and made our function memorable.
                        </p>
                        <a href="#">
                            <h4 class="sec_h4">Navin Kumar Sharma</h4>
                        </a>
                        <div class="star">
                            <a href="#"><i class="fa fa-star"></i></a>
                            <a href="#"><i class="fa fa-star"></i></a>
                            <a href="#"><i class="fa fa-star"></i></a>
                            <a href="#"><i class="fa fa-star"></i></a>
                            <a href="#"><i class="fa fa-star"></i></a>
                        </div>
                    </div>
                </div>

                <div class="media testimonial_item">
                    <img class="rounded-circle" src="image/nav-team.jpg" alt="" style="width:80px; height:80px;">
                    <div class="media-body">
                        <p>
                            From front view décor to the buffet lounge area, every detail
                            was beautifully planned and perfectly executed.
                        </p>
                        <a href="#">
                            <h4 class="sec_h4">Navin Kumar Sharma</h4>
                        </a>
                        <div class="star">
                            <a href="#"><i class="fa fa-star"></i></a>
                            <a href="#"><i class="fa fa-star"></i></a>
                            <a href="#"><i class="fa fa-star"></i></a>
                            <a href="#"><i class="fa fa-star"></i></a>
                            <a href="#"><i class="fa fa-star"></i></a>
                        </div>
                    </div>
                </div>

                <div class="media testimonial_item">
                    <img class="rounded-circle" src="image/nav-team.jpg" alt="" style="width:80px; height:80px;">
                    <div class="media-body">
                        <p>
                            The team at Hotel Tara understands how to turn simple moments
                            into beautiful celebrations with elegance and care.
                        </p>
                        <a href="#">
                            <h4 class="sec_h4">Navin Kumar Sharma</h4>
                        </a>
                        <div class="star">
                            <a href="#"><i class="fa fa-star"></i></a>
                            <a href="#"><i class="fa fa-star"></i></a>
                            <a href="#"><i class="fa fa-star"></i></a>
                            <a href="#"><i class="fa fa-star"></i></a>
                            <a href="#"><i class="fa fa-star-half-o"></i></a>
                        </div>
                    </div>
                </div>

                <div class="media testimonial_item">
                    <img class="rounded-circle" src="image/nav-team.jpg" alt="" style="width:80px; height:80px;">
                    <div class="media-body">
                        <p>
                            A perfect venue for weddings and parties. Great ambience,
                            polite staff, and decorations that truly stand out.
                        </p>
                        <a href="#">
                            <h4 class="sec_h4">Navin Kumar Sharma</h4>
                        </a>
                        <div class="star">
                            <a href="#"><i class="fa fa-star"></i></a>
                            <a href="#"><i class="fa fa-star"></i></a>
                            <a href="#"><i class="fa fa-star"></i></a>
                            <a href="#"><i class="fa fa-star"></i></a>
                            <a href="#"><i class="fa fa-star-half-o"></i></a>
                        </div>
                    </div>
                </div>

            </div>
        </div>
    </section>

    <!--================ Testimonial Area  =================-->

    <!--================ Latest Blog Area  =================-->
    <section class="latest_blog_area section_gap">
        <div class="container">
            <div class="section_title text-center">
                <h2 class="title_color">latest posts from blog</h2>
                <p>The French Revolution constituted for the conscience of the dominant aristocratic class a fall from
                </p>
            </div>
            <div class="row mb_30">
                <div class="col-lg-4 col-md-6">
                    <div class="single-recent-blog-post">
                        <div class="thumb">
                            <img class="img-fluid" src="image/blog/tarablog1.webp" alt="post"
                                style="height:300px; object-fit:cover;">
                        </div>
                        <div class="details">
                            <div class="tags">
                                <a href="#" class="button_hover tag_btn">Travel</a>
                                <a href="#" class="button_hover tag_btn">Life Style</a>
                            </div>
                            <a href="#">
                                <h4 class="sec_h4">Interior Function Decoration</h4>
                            </a>
                            <p>
                                Elegant interior décor designed to transform Hotel Tara into the perfect setting
                                for weddings, parties, and special celebrations.
                            </p>
                            <h6 class="date title_color">Hotel Tara</h6>

                        </div>
                    </div>
                </div>
                <div class="col-lg-4 col-md-6">
                    <div class="single-recent-blog-post">
                        <div class="thumb">
                            <img class="img-fluid" src="image/blog/tarablog2.jpg" alt="post"
                                style="height:300px; object-fit:cover;">
                        </div>
                        <div class="details">
                            <div class="tags">
                                <a href="#" class="button_hover tag_btn">Travel</a>
                                <a href="#" class="button_hover tag_btn">Life Style</a>
                            </div>
                            <a href="#">
                                <h4 class="sec_h4">Front View Decoration</h4>
                            </a>
                            <p>
                                Attractive front view decorations that enhance the entrance of Hotel Tara,
                                creating a grand and welcoming first impression for every function.
                            </p>
                            <h6 class="date title_color">Hotel Tara</h6>

                        </div>
                    </div>
                </div>
                <div class="col-lg-4 col-md-6">
                    <div class="single-recent-blog-post">
                        <div class="thumb">
                            <img class="img-fluid" src="image/blog/tarablog3.jpg" alt="post"
                                style="height:300px; object-fit:cover;">
                        </div>
                        <div class="details">
                            <div class="tags">
                                <a href="#" class="button_hover tag_btn">Travel</a>
                                <a href="#" class="button_hover tag_btn">Life Style</a>
                            </div>
                            <a href="#">
                                <h4 class="sec_h4">Party Buffet & Lounge Area</h4>
                            </a>
                            <p>
                                Beautifully designed buffet and lounge area setup at Hotel Tara,
                                offering comfort, style, and a perfect ambience for parties and celebrations.
                            </p>
                            <h6 class="date title_color">Hotel Tara</h6>

                        </div>
                    </div>
                </div>
            </div>
        </div>
    </section>
    <!--================ Recent Area  =================-->

    <!--================ Sticky Social links  =================-->
    <div class="sticky-social">
        <div class="sticky-social-link facebook">
            <a target="_blank" href="#" style="color: #fff"><i class="fa-brands fa-facebook-f"></i></a>
        </div>
        <div class="sticky-social-link twitter">
            <a target="_blank" href="#" style="color: #fff"><i class="fa-brands fa-x-twitter"></i></a>
        </div>
        <div class="sticky-social-link instagram">
            <a target="_blank" href="#" style="color: #fff"><i class="fab fa-instagram"></i></a>
        </div>
        <div class="sticky-social-link linkedin">
            <a target="_blank" href="#" style="color: #fff"><i class="fa-brands fa-linkedin-in"></i></a>
        </div>
        <div class="sticky-social-link youtube">
            <a target="_blank" href="#" style="color: #fff">
                <i class="fa-brands fa-youtube"></i>
            </a>
        </div>
    </div>
    <!--================ Sticky Social links  =================-->


    <!-- Screen scroll progress section -->

    <div class="scroll-progress-wrap" id="scroll-progress" onclick="scrollToTop()">
        <svg class="progress-circle" width="40" height="40" viewBox="0 0 100 100">
            <defs>
                <linearGradient id="gradientStroke" x1="0%" y1="0%" x2="100%" y2="100%">
                    <stop offset="0%" stop-color="#00c6ff" />
                    <stop offset="100%" stop-color="#0072ff" />
                </linearGradient>
            </defs>
            <circle cx="50" cy="50" r="45" stroke="#eee" stroke-width="10" fill="none" />
            <circle class="progress-bar-path" cx="50" cy="50" r="45" stroke="url(#gradientStroke)" stroke-width="10"
                fill="none" stroke-linecap="round" stroke-dasharray="282.6" stroke-dashoffset="282.6" />
        </svg>
        <div class="progress-inner">
            <div class="progress-icon">🚀</div>
            <div class="progress-percent" id="progress-text">0%</div>
        </div>
    </div>

    <!-- Screen scroll progress section -->
