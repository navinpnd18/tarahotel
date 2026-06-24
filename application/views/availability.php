<section class="breadcrumb_area">
	<div class="overlay bg-parallax" data-stellar-ratio="0.8" data-stellar-vertical-offset="0" data-background=""></div>
	<div class="container">
		<div class="page-cover text-center">
			<h2 class="page-cover-tittle">Availability Results</h2>
			<ol class="breadcrumb">
				<li><a href="<?php echo base_url(); ?>">Home</a></li>
				<li class="active">Availability</li>
			</ol>

			<div class="availability_info mt-4">
				<div class="d-inline-flex align-items-center bg-white rounded-pill px-4 py-2 shadow">
					<span class="text-dark">
						<i class="fa fa-calendar text-warning"></i>
						<b><?php echo date('M d, Y', strtotime($arrival)); ?></b>
					</span>
					<span class="mx-3 text-muted">to</span>
					<span class="text-dark">
						<i class="fa fa-calendar text-warning"></i>
						<b><?php echo date('M d, Y', strtotime($departure)); ?></b>
					</span>
				</div>
			</div>
		</div>
	</div>
</section>

<section class="availability_area p_120 bg-light">
	<div class="container">
		<?php if ($is_available): ?>
			<div class="row mb-5">
				<div class="col-12 text-center">
					<div class="section_title">
						<h2 class="title_color">Available Rooms</h2>
						<p>We found <b><?php echo count($available_rooms); ?></b> rooms matching your request. Select your
							preferred room to continue.</p>
						<h5 style="color:red">Important Note<h6>2 adults/room + 1 child only</h6>
						</h5>
					</div>
				</div>
			</div>



			<form action="<?php echo base_url('Reservation/initiate_multi_booking'); ?>" method="POST">
				<input type="hidden" name="arrival" value="<?php echo $arrival; ?>">
				<input type="hidden" name="departure" value="<?php echo $departure; ?>">

				<div class="row">
					<?php foreach ($available_rooms as $room): ?>
						<div class="col-lg-2 col-md-3 col-4 mb-3">
							<label class="room-selector-wrapper w-100 mb-0" style="cursor: pointer;">
								<input type="checkbox" name="selected_rooms[]" value="<?php echo $room['room_id']; ?>"
									class="d-none room-check">

								<div class="text-center p-2 border rounded bg-white selection-card position-relative shadow-sm">
									<span class="check-mark position-absolute"
										style="top: -8px; right: -8px; display: none; z-index: 10;">
										<i class="fa fa-check-circle text-primary bg-white rounded-circle"
											style="font-size: 1.2rem;"></i>
									</span>

									<div class="font-weight-bold text-dark"># <?php echo $room['room_number']; ?></div>
									<div class="text-muted mb-1" style="font-size: 0.7rem; text-transform: uppercase;">
										<?php echo $room['type_name']; ?>
									</div>
									<div class="text-warning small font-weight-bold">
										₹ <?php echo number_format($room['base_price'], 0); ?>
									</div>
								</div>
							</label>
						</div>
					<?php endforeach; ?>
				</div>

				<div id="booking-summary-bar" class="mt-4 p-3 bg-light border rounded shadow-sm" style="display: none;">
					<div class="row align-items-center">
						<div class="col-md-6 text-center text-md-left mb-3 mb-md-0">
							<h5 class="mb-0">
								<span class="badge badge-primary px-3 py-2 mr-2">
									<span id="room-count">0</span>
								</span>
								Room(s) Selected
							</h5>
							<small class="text-muted">Prices calculated based on your stay duration.</small>
						</div>
						<div class="col-md-6 text-md-right text-center">
							<button type="submit" class="btn btn-warning btn-lg px-5 font-weight-bold shadow-sm">
								Confirm Selection <i class="fa fa-arrow-right ml-2"></i>
							</button>
						</div>
					</div>
				</div>
			</form>

			<style>
				/* Selection Styles */
				.selection-card {
					transition: all 0.2s ease-in-out;
					border: 2px solid #e9ecef;
				}

				.selection-card:hover {
					border-color: #dee2e6;
					transform: translateY(-2px);
				}

				.room-check:checked+.selection-card {
					border-color: #007bff !important;
					background-color: #f8fbff !important;
					box-shadow: 0 4px 8px rgba(0, 123, 255, 0.1) !important;
				}

				.room-check:checked+.selection-card .check-mark {
					display: block !important;
				}
			</style>

			<script>
				document.querySelectorAll('.room-check').forEach(box => {
					box.addEventListener('change', () => {
						const selectedCount = document.querySelectorAll('.room-check:checked').length;
						const summaryBar = document.getElementById('booking-summary-bar');

						// Update count text
						document.getElementById('room-count').innerText = selectedCount;

						// Show/Hide bar with a simple toggle
						if (selectedCount > 0) {
							summaryBar.style.display = 'block';
						} else {
							summaryBar.style.display = 'none';
						}
					});
				});
			</script>

			<style>
				/* Highlight card when checkbox is checked */
				.room-check:checked+.selection-card {
					border-color: #007bff !important;
					background-color: #f0f7ff !important;
				}

				.room-check:checked+.selection-card .check-mark {
					display: block !important;
				}
			</style>

			<script>
				// Simple JS to show/hide the footer and count rooms
				document.querySelectorAll('.room-check').forEach(box => {
					box.addEventListener('change', () => {
						const selected = document.querySelectorAll('.room-check:checked').length;
						document.getElementById('booking-footer').style.display = selected > 0 ? 'block' :
							'none';
						document.getElementById('room-count').innerText = selected;
					});
				});
			</script>

		<?php else: ?>
			<div class="row justify-content-center mb-5">
				<div class="col-md-6 text-center">
					<div class="alert bg-white shadow-sm p-5 rounded border-0">
						<i class="fa fa-frown-o fa-5x text-muted mb-4"></i>
						<h3 class="text-dark">No Rooms Available</h3>
						<p class="text-muted mb-0">Sorry, we are fully booked for the selected dates. Please try adjusting
							your schedule below.</p>
					</div>
				</div>
			</div>
		<?php endif; ?>
	</div>

	<div class="hotel_booking_area mb-2">
		<div class="container">
			<div class="row mb-3">
				<div class="col-12">
					<h4 class="text-muted text-center">Modify your search</h4>
				</div>
			</div>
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
												class="form-control" placeholder="Check-in Date" readonly required
												value="<?php echo $arrival; ?>" />
											<span class="input-group-addon"><i class="fa fa-calendar"></i></span>
										</div>
									</div>
									<div class="form-group">
										<div class='input-group'>
											<input type='text' id="departure_date" name="departure_date"
												class="form-control" placeholder="Check-out Date" readonly required
												value="<?php echo $departure; ?>" />
											<span class="input-group-addon"><i class="fa fa-calendar"></i></span>
										</div>
									</div>
								</div>
							</div>
							<div class="col-md-4">
								<div class="book_tabel_item">
									<div class="input-group mb-3">
										<select class="wide" name="adults" required>
											<option value="" data-display="Adults">Adults</option>
											<option value="1" <?php echo ($adults == 1) ? 'selected' : ''; ?>>1
												Adult</option>
											<option value="2" <?php echo ($adults == 2) ? 'selected' : ''; ?>>2
												Adults</option>
											<option value="3" <?php echo ($adults == 3) ? 'selected' : ''; ?>>3
												Adults</option>
										</select>
									</div>
									<div class="input-group">
										<select class="wide" name="children" required>
											<option value="" data-display="Children">Children</option>
											<option value="0" <?php echo ($children == 0) ? 'selected' : ''; ?>>No
												Children</option>
											<option value="1" <?php echo ($children == 1) ? 'selected' : ''; ?>>1
												Child</option>
											<option value="2" <?php echo ($children == 2) ? 'selected' : ''; ?>>2
												Children</option>
										</select>
									</div>
								</div>
							</div>
							<div class="col-md-4">
								<div class="book_tabel_item">
									<div class="input-group mb-3">
										<select class="wide" name="rooms" required>
											<option value="" data-display="Rooms">Rooms</option>
											<option value="1" <?php echo ($rooms_requested == 1) ? 'selected' : ''; ?>>
												01 Room
											</option>
											<option value="2" <?php echo ($rooms_requested == 2) ? 'selected' : ''; ?>>
												02 Rooms
											</option>
											<option value="3" <?php echo ($rooms_requested == 3) ? 'selected' : ''; ?>>
												03 Rooms
											</option>
											<option value="4" <?php echo ($rooms_requested == 4) ? 'selected' : ''; ?>>
												04 Rooms
											</option>
											<option value="5" <?php echo ($rooms_requested == 5) ? 'selected' : ''; ?>>
												05 Rooms
											</option>
										</select>
									</div>
									<button type="submit" class="book_now_btn button_hover w-100 border-0 shadow-sm"
										style="cursor:pointer;">
										Update Search
									</button>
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
												class="form-control" placeholder="Check-in Date" readonly required
												value="<?php echo $arrival; ?>" />
											<span class="input-group-addon"><i class="fa fa-calendar"></i></span>
										</div>
									</div>
									<div class="form-group">
										<div class='input-group'>
											<input type='text' id="departure_date" name="departure_date"
												class="form-control" placeholder="Check-out Date" readonly required
												value="<?php echo $departure; ?>" />
											<span class="input-group-addon"><i class="fa fa-calendar"></i></span>
										</div>
									</div>
								</div>
							</div>

							<div class="col-md-4">
								<div class="book_tabel_item">
									<div class="input-group mb-3">
										<input type="number" name="adults" id="adults" class="form-control custom-input"
											placeholder="Adults" min="1" max="12" value="<?php echo $adults; ?>"
											required>
									</div>

									<div class="input-group">
										<input type="number" name="children" id="children"
											class="form-control custom-input" placeholder="Children (Below age 10)"
											value="<?php echo $children; ?>" min="0" max="10">
									</div>
								</div>
							</div>

							<div class="col-md-4">
								<div class="book_tabel_item">
									<div class="input-group mb-3">
										<select class="wide" name="rooms" required>
											<option value="" data-display="Rooms">Rooms</option>
											<?php for ($i = 1; $i <= 6; $i++): ?>
												<option value="<?php echo $i; ?>"
													<?php echo ($rooms_requested == $i) ? 'selected' : ''; ?>>
													<?php echo sprintf("%02d", $i); ?>
													Room<?php echo ($i > 1) ? 's' : ''; ?>
												</option>
											<?php endfor; ?>
										</select>
									</div>
									<button type="submit" class="book_now_btn button_hover w-100 border-0 shadow-sm"
										style="cursor:pointer;">
										Update Search
									</button>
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