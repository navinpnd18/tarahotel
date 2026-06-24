 <!--================Breadcrumb Area =================-->
 <section class="breadcrumb_area">
 	<div class="overlay bg-parallax" data-stellar-ratio="0.8" data-stellar-vertical-offset="0" data-background="">
 	</div>
 	<div class="container">
 		<div class="page-cover text-center">
 			<h2 class="page-cover-tittle">Accomodation</h2>
 			<ol class="breadcrumb">
 				<li><a href="<?php echo base_url(); ?>">Home</a></li>
 				<li class="active">Accomodation</li>
 			</ol>
 		</div>
 	</div>
 </section>
 <!--================Breadcrumb Area =================-->

 <!--================Booking Tabel Area =================-->
 <section class="hotel_booking_area mt-3">
 	<div class="hotel_booking_area position">
 		<div class="container">
 			<!-- <form action="<?php echo base_url('availability/check'); ?>" method="GET" id="main_booking_form"> -->
 			<?php echo form_open('availability/check', array('id' => 'main_booking_form')); ?>
 			<div class="hotel_booking_table">
 				<div class="col-md-3">
 					<h2>Book Your<br> Room</h2>
 				</div>
 				<!-- <div class="col-md-9">
 					<div class="boking_table">
 						<div class="row">
 							<div class="col-md-4">
 								<div class="book_tabel_item">
 									<div class="form-group">
 										<div class='input-group'>
 											<input type='text' id="arrival_date" name="arrival_date"
 												class="form-control" placeholder="Check-in Date" readonly required />
 											<span class="input-group-addon"><i class="fa fa-calendar"></i></span>
 										</div>
 									</div>
 									<div class="form-group">
 										<div class='input-group'>
 											<input type='text' id="departure_date" name="departure_date"
 												class="form-control" placeholder="Check-out Date" readonly required />
 											<span class="input-group-addon"><i class="fa fa-calendar"></i></span>
 										</div>
 									</div>
 								</div>
 							</div>

 							<div class="col-md-4">
 								<div class="book_tabel_item">
 									<div class="input-group">
 										<select class="wide" name="adults" required>
 											<option value="" data-display="Adults">Adults</option>
 											<option value="1">1 Adult</option>
 											<option value="2">2 Adults</option>
 											<option value="3">3 Adults</option>
 										</select>
 									</div>
 									<div class="input-group">
 										<select class="wide" name="children" required>
 											<option value="" data-display="Children">Children</option>
 											<option value="0">No Children</option>
 											<option value="1">1 Child</option>
 											<option value="2">2 Children</option>
 										</select>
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
 										</select>
 									</div>
 									<button type="submit" class="book_now_btn button_hover"
 										style="width:100%; border:none; cursor:pointer;">Check
 										Availability</button>
 								</div>
 							</div>
 						</div>
 					</div>
 				</div> -->
 				<div class="col-md-9">
 					<div class="boking_table">
 						<div class="row">
 							<div class="col-md-4">
 								<div class="book_tabel_item">
 									<div class="form-group">
 										<div class='input-group'>
 											<input type='text' id="arrival_date" name="arrival_date"
 												class="form-control" placeholder="Check-in Date" readonly required />
 											<span class="input-group-addon"><i class="fa fa-calendar"></i></span>
 										</div>
 									</div>
 									<div class="form-group">
 										<div class='input-group'>
 											<input type='text' id="departure_date" name="departure_date"
 												class="form-control" placeholder="Check-out Date" readonly required />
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
 <!--================Booking Tabel Area  =================-->

 <!--================ Accomodation Area  =================-->
 <section class="accomodation_area section_gap">
 	<div class="container">
 		<div class="section_title text-center">
 			<h2 class="title_color">Special Accomodation</h2>
 			<p>We all live in an age that belongs to the young at heart. Life that is becoming extremely fast,</p>
 		</div>
 		<div class="row mb_30">
 			<div class="col-lg-3 col-sm-6">
 				<div class="accomodation_item text-center">
 					<div class="hotel_img">
 						<img src="<?php echo base_url('image/room1.jpg'); ?>" alt="">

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
 						<img src="<?php echo base_url('image/room2.jpg'); ?>" alt="">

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
 						<img src="<?php echo base_url('image/room3.jpg'); ?>" alt="">

 					</div>
 					<a href="#">
 						<h4 class="sec_h4">A.C Room</h4>
 					</a>
 					<h5>₹ 799<small>/night</small></h5>
 				</div>
 			</div>
 			<div class="col-lg-3 col-sm-6">
 				<div class="accomodation_item text-center">
 					<div class="hotel_img">
 						<img src="<?php echo base_url('image/room4.jpg'); ?>" alt="">

 					</div>
 					<a href="#">
 						<h4 class="sec_h4">A.C Room</h4>
 					</a>
 					<h5>₹ 799<small>/night</small></h5>
 				</div>
 			</div>
 		</div>
 	</div>
 </section>
 <!--================ Accomodation Area  =================-->

 <!--================ Accomodation Area  =================-->
 <section class="accomodation_area section_gap">
 	<div class="container">
 		<div class="section_title text-center">
 			<h2 class="title_color">Normal Accomodation</h2>
 			<p>We all live in an age that belongs to the young at heart. Life that is becoming extremely fast,</p>
 		</div>
 		<div class="row accomodation_two">
 			<div class="col-lg-3 col-sm-6">
 				<div class="accomodation_item text-center">
 					<div class="hotel_img">
 						<img src="<?php echo base_url('image/room1.jpg'); ?>" alt="">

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
 						<img src="<?php echo base_url('image/room2.jpg'); ?>" alt="">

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
 						<img src="<?php echo base_url('image/room3.jpg'); ?>" alt="">

 					</div>
 					<a href="#">
 						<h4 class="sec_h4">A.C Room</h4>
 					</a>
 					<h5>₹ 799<small>/night</small></h5>
 				</div>
 			</div>
 			<div class="col-lg-3 col-sm-6">
 				<div class="accomodation_item text-center">
 					<div class="hotel_img">
 						<img src="<?php echo base_url('image/room4.jpg'); ?>" alt="">

 					</div>
 					<a href="#">
 						<h4 class="sec_h4">A.C Room</h4>
 					</a>
 					<h5>₹ 799<small>/night</small></h5>
 				</div>
 			</div>
 			<div class="col-lg-3 col-sm-6">
 				<div class="accomodation_item text-center">
 					<div class="hotel_img">
 						<img src="<?php echo base_url('image/room1.jpg'); ?>" alt="">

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
 						<img src="<?php echo base_url('image/room2.jpg'); ?>" alt="">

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
 						<img src="<?php echo base_url('image/room3.jpg'); ?>" alt="">

 					</div>
 					<a href="#">
 						<h4 class="sec_h4">A.C Room</h4>
 					</a>
 					<h5>₹ 799<small>/night</small></h5>
 				</div>
 			</div>
 			<div class="col-lg-3 col-sm-6">
 				<div class="accomodation_item text-center">
 					<div class="hotel_img">
 						<img src="<?php echo base_url('image/room4.jpg'); ?>" alt="">

 					</div>
 					<a href="#">
 						<h4 class="sec_h4">A.C Room</h4>
 					</a>
 					<h5>₹ 799<small>/night</small></h5>
 				</div>
 			</div>
 		</div>
 	</div>
 </section>
 <!--================ Accomodation Area  =================-->