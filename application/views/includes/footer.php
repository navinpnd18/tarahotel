    <script src="https://code.jquery.com/jquery-3.6.0.min.js"></script>
    <script>
    	$(document).ready(function() {

    		// 1. AJAX LOGIN
    		$('#loginFormAjax').on('submit', function(e) {
    			e.preventDefault();
    			$('#loginError').hide(); // Hide previous errors

    			$.ajax({
    				url: '<?php echo base_url("Auth/login_api"); ?>',
    				type: 'POST',
    				data: $(this).serialize(),
    				dataType: 'json',
    				success: function(res) {
    					if (res.status === 'success') {
    						// Success! Reload page to show "Confirm Booking" button
    						window.location.reload();
    					} else {
    						// Show error message (e.g., Invalid email)
    						$('#loginError').text(res.message).fadeIn();
    					}
    				},
    				error: function() {
    					$('#loginError').text("Server error. Please try again.").show();
    				}
    			});
    		});


    		$('#registerFormAjax').on('submit', function(e) {
    e.preventDefault();

    let btn = $('#registerBtn');
    let loader = $('#loader');
    let btnText = $('#btnText');

    // 1. Set Loading State
    btn.prop('disabled', true);
    loader.removeClass('d-none');
    btnText.text('Processing...');
    $('#registerError').hide();

    $.ajax({
        url: '<?php echo base_url("Auth/register_api"); ?>',
        type: 'POST',
        data: $(this).serialize(),
        dataType: 'json',
        success: function(res) {
            if (res.status === 'success') {
                Swal.fire({
                    title: 'Registration Successful!',
                    text: 'Now please login to continue.',
                    icon: 'success',
                    confirmButtonColor: '#2b3146',
                    confirmButtonText: 'Go to Login'
                }).then((result) => {
                    if (result.isConfirmed) {
                        $('#login-tab').tab('show');
                        $('#registerFormAjax')[0].reset();
                    }
                });
            } else {
                Swal.fire({
                    title: 'Error!',
                    text: res.message,
                    icon: 'error',
                    confirmButtonColor: '#d33'
                });
            }
        },
        error: function() {
            Swal.fire({
                title: 'Server Error',
                text: 'Something went wrong. Please try again.',
                icon: 'warning'
            });
        },
        // 2. THIS SECTION IS NEW: Reset the button no matter what happens
        complete: function() {
            btn.prop('disabled', false); // Re-enable button
            loader.addClass('d-none'); // Hide spinner
            btnText.text('Register Now'); // Restore original text
        }
    });
});

    	});
    </script>

    <!-- Login and Register -->
    <div class="modal fade" id="loginModal" tabindex="-1" role="dialog" aria-labelledby="loginModalLabel"
    	aria-hidden="true">
    	<div class="modal-dialog modal-dialog-centered" role="document">
    		<div class="modal-content">
    			<div class="modal-header">
    				<ul class="nav nav-tabs card-header-tabs" id="authTab" role="tablist">
    					<li class="nav-item">
    						<a class="nav-link active" id="login-tab" data-toggle="tab" href="#loginArea"
    							role="tab">Login</a>
    					</li>
    					<li class="nav-item">
    						<a class="nav-link" id="register-tab" data-toggle="tab" href="#registerArea"
    							role="tab">Register</a>
    					</li>
    				</ul>
    				<button type="button" class="close" data-dismiss="modal" aria-label="Close">
    					<span aria-hidden="true">&times;</span>
    				</button>
    			</div>
    			<div class="modal-body">
    				<div class="tab-content" id="authTabContent">

    					<div class="tab-pane fade show active" id="loginArea" role="tabpanel">
    						<form id="loginFormAjax">
    							<div class="form-group">
    								<label>Email Address</label>
    								<input type="email" name="email" class="form-control" placeholder="Enter email"
    									required>
    							</div>
    							<div class="form-group">
    								<label>Password</label>
    								<input type="password" name="password" class="form-control" placeholder="Password"
    									required>
    							</div>
    							<div id="loginError" class="text-danger mb-2" style="display:none;"></div>
    							<button type="submit" class="btn btn-warning btn-block">Login</button>
    						</form>
    					</div>

    					<div class="tab-pane fade" id="registerArea" role="tabpanel">
    						<form id="registerFormAjax">
    							<div class="form-group">
    								<label>Full Name</label>
    								<input type="text" name="full_name" class="form-control" placeholder="Full Name"
    									required>
    							</div>
    							<div class="form-group">
    								<label>Phone Number</label>
    								<input type="tel" name="phone" class="form-control" placeholder="e.g. 987654XXXX"
    									required>
    							</div>
    							<div class="form-group">
    								<label>Email Address</label>
    								<input type="email" name="email" class="form-control" placeholder="Email" required>
    							</div>
    							<div class="form-group">
    								<label>Password (Min 6 chars)</label>
    								<input type="password" name="password" class="form-control" placeholder="Password"
    									required>
    							</div>
    							<div id="registerError" class="text-danger mb-2" style="display:none;"></div>
    							<!-- <button type="submit" class="btn btn-primary btn-block">Create Account</button> -->
    							<button type="submit" id="registerBtn" class="btn btn-primary">
    								<span id="btnText">Register Now</span>
    								<div id="loader" class="spinner-border spinner-border-sm d-none" role="status">
    								</div>
    							</button>
    						</form>
    					</div>

    				</div>
    				<div>
    					<a href="<?php echo base_url('Settings/recover_password'); ?>">Forgot Password</a>
    				</div>
    			</div>
    		</div>
    	</div>
    </div>

    <!--================ start footer Area  =================-->
    <footer class="footer-area section_gap">
    	<div class="container">
    		<div class="row">
    			<!-- Footer Content (About, Links, Newsletter, InstaFeed) -->
    			<div class="col-lg-3  col-md-6 col-sm-6">
    				<div class="single-footer-widget">
    					<h6 class="footer_title">About Agency</h6>
    					<p>Founded on integrity and consistency, our agency works with a clear purpose—to provide
    						dependable services that our clients can trust. Every project is handled with care,
    						precision, and responsibility.</p>
    				</div>
    			</div>
    			<div class="col-lg-3 col-md-6 col-sm-6">
    				<div class="single-footer-widget">
    					<h6 class="footer_title">Navigation Links</h6>
    					<div class="row">
    						<div class="col-4">
    							<ul class="list_style">
    								<li><a href="<?php echo base_url(''); ?>">Home</a></li>
    								<li><a href="<?php echo base_url('welcome/about'); ?>">About Us</a></li>
    								<li><a href="<?php echo base_url('welcome/accomodation'); ?>">Services</a></li>
    								<li><a href="<?php echo base_url('welcome/gallery'); ?>">Portfolio</a></li>
    							</ul>
    						</div>
    						<div class="col-4">
    							<ul class="list_style">
    								<li><a href="<?php echo base_url('welcome/contact'); ?>">Contact</a></li>
    								<li><a href="<?php echo base_url('welcome/elements'); ?>">Amenities</a></li>
    								<li><a href="<?php echo base_url('welcome/blog'); ?>">Blog</a></li>
    								<li><a href="<?php echo base_url('welcome/blog_details'); ?>">BlogDetails</a></li>
    							</ul>
    						</div>
    					</div>
    				</div>
    			</div>
    			<div class="col-lg-3 col-md-6 col-sm-6">
    				<div class="single-footer-widget">
    					<h6 class="footer_title">Newsletter</h6>
    					<p>Subscribe to our newsletter to receive the latest updates, offers, and important information
    						directly in your inbox</p>
    					<div id="mc_embed_signup">
    						<form target="_blank" action="#" method="get" class="subscribe_form relative">
    							<div class="input-group d-flex flex-row">
    								<p>info@tarahotel.in</p>
    							</div>
    							<div class="mt-10 info"></div>
    						</form>
    					</div>
    				</div>
    			</div>
    			<div class="col-lg-3 col-md-6 col-sm-6">
    				<div class="single-footer-widget instafeed">
    					<h6 class="footer_title">InstaFeed</h6>
    					<ul class="list_style instafeed d-flex flex-wrap">
    						<li><img src="<?php echo base_url('image/instagram/Image-01.jpg'); ?>" alt=""></li>
    						<li><img src="<?php echo base_url('image/instagram/Image-02.jpg'); ?>" alt=""></li>
    						<li><img src="<?php echo base_url('image/instagram/Image-03.jpg'); ?>" alt=""></li>
    						<li><img src="<?php echo base_url('image/instagram/Image-04.jpg'); ?>" alt=""></li>
    						<li><img src="<?php echo base_url('image/instagram/Image-05.jpg'); ?>" alt=""></li>
    						<li><img src="<?php echo base_url('image/instagram/Image-06.jpg'); ?>" alt=""></li>
    						<li><img src="<?php echo base_url('image/instagram/Image-07.jpg'); ?>" alt=""></li>
    						<li><img src="<?php echo base_url('image/instagram/Image-08.jpg'); ?>" alt=""></li>
    					</ul>
    				</div>
    			</div>
    		</div>
    		<div class="border_line"></div>
    			<div class="row footer-bottom d-flex justify-content-between align-items-center">
    			<p class="col-lg-4 col-sm-12 footer-text m-0">
    				Copyright &copy;<script>
    					document.write(new Date().getFullYear());
    				</script> All rights reserved
    			</p>
    			<p class="col-lg-4 col-sm-12 footer-text m-0">
    Design and Maintenance: 
    <span class="text-primary font-weight-bold">Navin K.</span> 
    <a href="tel:8235006051" class="text-decoration-none ml-1" style="color: inherit;">
        <i class="fa fa-phone-square mr-1"></i>8235006051
    </a>
</p>
				
    			<div class="col-lg-4 col-sm-12 footer-social">
    				<a href="#"><i class="fa fa-facebook"></i></a>
    				<a href="#"><i class="fa fa-twitter"></i></a>
    				<a href="#"><i class="fa fa-dribbble"></i></a>
    				<a href="#"><i class="fa fa-behance"></i></a>
    			</div>
    		</div>
    	</div>
    </footer>
    <!-- Optional JS -->
    <script src="<?php echo base_url('js/jquery-3.2.1.min.js'); ?>"></script>

    <script src="<?php echo base_url('js/popper.js'); ?>"></script>
    <script src="<?php echo base_url('js/bootstrap.min.js'); ?>"></script>

    <script src="https://cdn.datatables.net/1.13.7/js/jquery.dataTables.min.js"></script>
    <script src="https://cdn.datatables.net/1.13.7/js/dataTables.bootstrap4.min.js"></script>

    <script src="https://cdnjs.cloudflare.com/ajax/libs/jszip/3.10.1/jszip.min.js"></script>
    <script src="https://cdnjs.cloudflare.com/ajax/libs/pdfmake/0.2.7/pdfmake.min.js"></script>
    <script src="https://cdnjs.cloudflare.com/ajax/libs/pdfmake/0.2.7/vfs_fonts.js"></script>

    <script src="https://cdn.datatables.net/buttons/2.4.2/js/dataTables.buttons.min.js"></script>
    <script src="https://cdn.datatables.net/buttons/2.4.2/js/buttons.bootstrap4.min.js"></script>
    <script src="https://cdn.datatables.net/buttons/2.4.2/js/buttons.html5.min.js"></script>
    <script src="https://cdn.datatables.net/buttons/2.4.2/js/buttons.print.min.js"></script>
    <script src="https://cdn.datatables.net/buttons/2.4.2/js/buttons.colVis.min.js"></script>

    <script src="<?php echo base_url('vendors/owl-carousel/owl.carousel.min.js'); ?>"></script>
    <script src="<?php echo base_url('js/jquery.ajaxchimp.min.js'); ?>"></script>
    <script src="<?php echo base_url('js/mail-script.js'); ?>"></script>
    <script src="<?php echo base_url('vendors/bootstrap-datepicker/bootstrap-datetimepicker.min.js'); ?>"></script>
    <script src="<?php echo base_url('vendors/nice-select/js/jquery.nice-select.js'); ?>"></script>
    <script src="<?php echo base_url('js/stellar.js'); ?>"></script>
    <script src="<?php echo base_url('vendors/lightbox/simpleLightbox.min.js'); ?>"></script>

    <script src="<?php echo base_url('js/custom.js'); ?>"></script>
	<link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/flatpickr/dist/flatpickr.min.css">
    <script>
    	$(document).ready(function() {
    		$('#plainTable').DataTable({
    			// dom: B = Buttons, f = Filter (Top) | t = Table | i = Info, p = Pagination (Bottom)
    			"dom": "<'row'<'col-md-6'B><'col-md-6'f>>" +
    				"<'row'<'col-md-12'tr>>" +
    				"<'row'<'col-md-5'i><'col-md-7'p>>",
    			"buttons": [{
    					extend: 'excelHtml5',
    					className: 'btn btn-success btn-sm',
    					title: 'Cancellation_Report'
    				},
    				{
    					extend: 'pdfHtml5',
    					className: 'btn btn-danger btn-sm',
    					orientation: 'landscape',
    					title: 'Cancellation_Report'
    				},
    				{
    					extend: 'print',
    					className: 'btn btn-dark btn-sm'
    				},
    				{
    					extend: 'colvis',
    					className: 'btn btn-secondary btn-sm',
    					text: 'Columns'
    				}
    			],
    			"paging": true,
    			"lengthMenu": [
    				[10, 25, 50, -1],
    				[10, 25, 50, "All"]
    			],
    			"searching": true,
    			"ordering": true,
    			"info": true,
    			"responsive": true,
    			"order": [
    				[2, "desc"]
    			],
    			"language": {
    				"search": "_INPUT_",
    				"searchPlaceholder": "Filter records...",
    				"lengthMenu": "Display _MENU_"
    			}
    		});
    	});
    </script>
    </body>

    </html>
