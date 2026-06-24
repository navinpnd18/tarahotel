<!--================Breadcrumb Area =================-->
<section class="breadcrumb_area">
    <div class="overlay bg-parallax" data-stellar-ratio="0.8" data-stellar-vertical-offset="0" data-background=""></div>
    <div class="container">
        <div class="page-cover text-center">
            <h2 class="page-cover-tittle">Contact Us</h2>
            <ol class="breadcrumb">
                <li><a href="<?php echo base_url(); ?>">Home</a></li>
                <li class="active">Contact Us</li>
            </ol>
        </div>
    </div>
</section>
<!--================Breadcrumb Area =================-->

<!--================Contact Area =================-->
<section class="contact_area section_gap" style="background: #fbfbfb;">
    <div class="container">
        <div class="text-center mb-4">
            <h3 class="fw-bold text-dark" style="font-size: 1.5rem;">Reach to Us</h3>
            <div class="mx-auto" style="width: 50px; height: 2px; background: #ffbb33;"></div>
        </div>
        <div class="row">
            <div class="col-md-7 mb-4">
                <div class="map_box h-100 rounded shadow-sm overflow-hidden" style="min-height: 450px;">
                    <iframe
                        src="https://www.google.com/maps/embed?pb=!1m18!1m12!1m3!1d3620.3591942886753!2d85.15888671501242!3d24.299296184105998!2m3!1f0!2f0!3f0!3m2!1i1024!2i768!4f13.1!3m3!1m2!1s0x39f345002f6022f5%3A0xa85b6102fd976603!2sHotel%20Tara%20Palace!5e0!3m2!1sen!2sin!4v1706535000000!5m2!1sen!2sin"
                        width="100%" height="100%" style="border:0;" allowfullscreen="" loading="lazy">
                    </iframe>
                </div>
            </div>

            <div class="col-md-5">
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
                        <span>Manager: +91 9XXXXXXXXX</span>
                    </div>

                    <div class="info_item mb-3">
                        <i class="fa fa-envelope text-primary mr-2"></i>
                        <span>info@hoteltara.com</span>
                    </div>

                    <hr style="margin:10px 0;">
                    <!-- 
					<h6 class="mb-2" style="font-weight:600;">Distance from Major Cities</h6>
					<ul class="distance_list" style="padding-left:0; font-size:13px;">
						<li>Bhadrakali Mandir <span>2 km (5 mins drive)</span></li>
						<li>Ranchi <span>155 km (3 hrs drive)</span></li>
						<li>Bokaro <span>90 km (2 hrs drive)</span></li>
						<li>Dhanbad <span>105 km (2 hrs 30 mins drive)</span></li>
						<li>Hazaribagh <span>50 km (1 hr 15 mins drive)</span></li>
						<li>Jamshedpur <span>190 km (4 hrs drive)</span></li>
						<li>Gaya <span>180 km (4 hrs drive)</span></li>
						<li>Patna <span>280 km (6 hrs drive)</span></li>
						<li>Aurangabad <span>220 km (5 hrs drive)</span></li>
					</ul> -->
                </div>
            </div>
        </div>
    </div>

    <div class="row mt-4 justify-content-center">
        <div class="col-lg-10">
            <div class="text-center mb-4">
                <h3 class="fw-bold text-dark" style="font-size: 1.5rem;">Send Us a Message or File a Complaint</h3>
                <div class="mx-auto" style="width: 50px; height: 2px; background: #ffbb33;"></div>
            </div>
            <div class="p-4 bg-white rounded shadow-sm border">
                <form id="contactForm" class="row g-3">
                    <div class="col-md-5">
                        <div class="mb-2">
                            <input type="text" name="name" class="form-control prof-input" placeholder="Full Name"
                                required>
                        </div>
                        <div class="mb-2">
                            <input type="email" name="email" class="form-control prof-input" placeholder="Email Address"
                                required>
                        </div>
                        <div class="mb-0">
                            <input type="text" name="subject" class="form-control prof-input"
                                placeholder="Subject/Complaint" required>
                        </div>
                    </div>

                    <div class="col-md-7 d-flex flex-column">
                        <div class="flex-grow-1 mb-2">
                            <textarea name="message" class="form-control prof-input h-100" placeholder="Your Message..."
                                required></textarea>
                        </div>
                        <div class="text-end">
                            <button type="submit" id="submitBtn" class="btn btn-dark btn-prof">
                                SUBMIT MESSAGE
                            </button>
                        </div>
                    </div>
                </form>
            </div>
        </div>
    </div>
</section>
<!--================Contact Area =================-->


<style>
/* Professional Sharp Inputs */
.prof-input {
    border: 1px solid #ced4da !important;
    border-radius: 4px !important;
    padding: 10px 15px !important;
    font-size: 14px;
    background-color: #fff !important;
    transition: border-color 0.2s ease-in-out;
}

.prof-input:focus {
    border-color: #ffbb33 !important;
    /* Brand accent */
    box-shadow: none !important;
    outline: none;
}

/* Compact Button */
.btn-prof {
    background-color: #222;
    border: none;
    color: #fff;
    padding: 10px 25px;
    font-size: 13px;
    font-weight: 600;
    letter-spacing: 0.5px;
    border-radius: 4px;
    transition: background 0.3s;
}

.btn-prof:hover {
    background-color: #ffbb33;
    color: #fff;
}

/* Fixed height for the message box to align with the 3 inputs */
textarea.prof-input {
    min-height: 130px;
    resize: none;
}

/* Info Card Styling */
.contact_info_card {
    transition: transform 0.3s ease;
}

.contact_info_card:hover {
    transform: translateY(-5px);
}

/* Modern Form Inputs */
.custom_f {
    border: 1px solid #eee !important;
    background: #f9f9f9 !important;
    padding: 12px 20px !important;
    border-radius: 8px !important;
    font-size: 14px;
    transition: all 0.3s ease;
}

.custom_f:focus {
    background: #fff !important;
    border-color: #ffbb33 !important;
    box-shadow: 0 5px 15px rgba(0, 0, 0, 0.05) !important;
}

/* Border-5 fix for Bootstrap versions without it */
.border-5 {
    border-width: 5px !important;
}

.map_box iframe {
    filter: grayscale(0.2) contrast(1.1);
    /* Subtle luxury map filter */
}

.info_item h6 {
    font-weight: 700;
    margin-bottom: 5px;
    color: #222;
}
</style>

<script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>
<script src="https://code.jquery.com/jquery-3.6.0.min.js"></script>

<script>
$(document).ready(function() {
    $('#contactForm').on('submit', function(e) {
        e.preventDefault();

        let btn = $('#submitBtn');
        btn.prop('disabled', true).text('Sending...');

        $.ajax({
            url: '<?php echo base_url("Contact/post_message"); ?>', // Ensure this matches your API route
            type: 'POST',
            data: $(this).serialize(),
            dataType: 'json',
            success: function(res) {
                if (res.status === 'success') {
                    // SUCCESS SWEETALERT
                    Swal.fire({
                        icon: 'success',
                        title: 'Sent Successfully!',
                        text: 'Your message/complaint has been recorded. We will get back to you soon.',
                        confirmButtonColor: '#ffbb33',
                        timer: 3000 // Automatically closes after 3 seconds
                    });
                    $('#contactForm')[0].reset(); // Clears the form fields
                } else {
                    // ERROR SWEETALERT
                    Swal.fire({
                        icon: 'error',
                        title: 'Submission Failed',
                        text: res.message ||
                            'Please check your inputs and try again.',
                        confirmButtonColor: '#d33'
                    });
                }
            },
            error: function() {
                Swal.fire({
                    icon: 'error',
                    title: 'Server Error',
                    text: 'Could not connect to the server. Please try again later.',
                    confirmButtonColor: '#d33'
                });
            },
            complete: function() {
                btn.prop('disabled', false).text('SEND MESSAGE');
            }
        });
    });
});
</script>
