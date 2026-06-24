<section class="breadcrumb_area blog_banner_two">
	<div class="overlay bg-parallax" data-stellar-ratio="0.8" data-stellar-vertical-offset="0" data-background=""></div>
	<div class="container">
		<div class="page-cover text-center">
			<h2 class="page-cover-tittle f_48">Dashboard</h2>
			<ol class="breadcrumb">
				<li><a href="<?php echo base_url(); ?>">Home</a></li>
				<li class="active">Dshboard</li>
			</ol>
		</div>
	</div>
</section>

<script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>
<?php if ($this->session->flashdata('success')): ?>
	<script>
		Swal.fire({
			icon: 'success',
			title: 'Success!',
			text: '<?php echo $this->session->flashdata('success'); ?>',
			confirmButtonColor: '#ffbb33', // Matches your Hotel Tara theme
			timer: 3000
		});
	</script>
<?php endif; ?>

<?php if ($this->session->flashdata('error')): ?>
	<script>
		Swal.fire({
			icon: 'error',
			title: 'Oops...',
			text: '<?php echo $this->session->flashdata('error'); ?>',
			confirmButtonColor: '#dc3545'
		});
	</script>
<?php endif; ?>

<?php if ($this->session->flashdata('warning')): ?>
	<script>
		Swal.fire({
			icon: 'warning',
			title: 'Note',
			text: '<?php echo $this->session->flashdata('warning'); ?>',
			confirmButtonColor: '#ffbb33'
		});
	</script>
<?php endif; ?>


<style>
	/* Force Inter Font globally */
	body,
	h2,
	h4,
	h5,
	h6,
	p,
	span,
	a,
	div {
		font-family: 'Inter', sans-serif !important;
	}

	/* Minimalist Profile Sidebar */
	.profile-card {
		border-radius: 12px;
		background: #fff;
		border: 1px solid #eee;
	}

	.stat-box {
		background: #fff9e6;
		border-radius: 8px;
		padding: 8px;
	}

	/* Compact Reservation Row */
	.reservation-row {
		background: #fff;
		border: 1px solid #eaeaea;
		border-radius: 10px;
		transition: all 0.2s ease-in-out;
		margin-bottom: 12px;
		display: flex;
		overflow: hidden;
	}

	.reservation-row:hover {
		border-color: #ffc107;
		box-shadow: 0 4px 12px rgba(0, 0, 0, 0.05);
		transform: translateY(-1px);
	}

	/* Smaller, cleaner date box */
	.date-column-small {
		min-width: 70px;
		background: #fdfdfd;
		border-right: 1px solid #f0f0f0;
		display: flex;
		flex-direction: column;
		align-items: center;
		justify-content: center;
		padding: 10px;
	}

	.date-day-small {
		font-size: 20px;
		font-weight: 700;
		color: #333;
		line-height: 1;
	}

	.date-month-small {
		font-size: 10px;
		font-weight: 600;
		text-transform: uppercase;
		color: #ffc107;
		margin-bottom: 2px;
	}

	/* Content Area */
	.res-body {
		padding: 12px 20px;
		flex-grow: 1;
		display: flex;
		align-items: center;
		justify-content: space-between;
	}

	.res-info h6 {
		font-size: 15px;
		font-weight: 700;
		margin-bottom: 2px;
		color: #2d3436;
	}

	.res-meta {
		font-size: 12px;
		color: #636e72;
		display: flex;
		gap: 15px;
	}

	.res-status-area {
		text-align: right;
		min-width: 120px;
	}

	.price-text {
		font-size: 16px;
		font-weight: 700;
		color: #2d3436;
		display: block;
	}

	/* Soft Badge */
	.badge-soft {
		font-size: 10px;
		padding: 3px 10px;
		border-radius: 50px;
		font-weight: 700;
		background: #e6fffa;
		color: #00b894;
		border: 1px solid #b2f5ea;
	}

	.btn-slip {
		font-size: 11px;
		padding: 4px 12px;
		border-radius: 5px;
		color: #ffc107;
		border: 1px solid #ffc107;
		background: transparent;
		transition: 0.3s;
	}

	.btn-slip:hover {
		background: #ffc107;
		color: #fff;
	}

	/* Fades the row but keeps it functional */
	.reservation-row.cancelled-row {
		background-color: #fcfcfc;
		border-left: 5px solid #dc3545;
		/* Adds a red border to indicate cancelled */
	}

	/* Dim the text but NOT the buttons */
	.cancelled-row .res-info,
	.cancelled-row .date-column-small {
		opacity: 0.6;
	}

	/* IMPORTANT: Ensure buttons are always clickable */
	.res-status-area {
		pointer-events: auto !important;
		z-index: 10;
	}

	.btn-outline-secondary:hover {
		background-color: #6c757d;
		color: white;
	}
</style>

<div class="container py-5">
	<div class="row">
		<div class="col-lg-3 mb-4">
			<div class="card border-0 shadow-sm profile-card p-4">
				<div class="text-center mb-3">
					<div class="rounded-circle bg-warning d-inline-flex align-items-center justify-content-center mb-2"
						style="width: 60px; height: 60px;">
						<i class="fas fa-user text-white"></i>
					</div>
					<h6 class="font-weight-bold mb-0"><?php echo $this->session->userdata('username'); ?></h6>
					<p class="text-muted small"><?php echo $user['email'] ?? 'Member'; ?></p>
				</div>

				<div class="row no-gutters text-center border-top pt-3">
					<div class="col-6">
						<small class="text-muted d-block" style="font-size: 10px;">BOOKINGS</small>
						<span class="font-weight-bold"><?php echo count($bookings); ?></span>
					</div>
					<div class="col-6 border-left">
						<small class="text-muted d-block" style="font-size: 10px;">STATUS</small>
						<span class="text-success font-weight-bold" style="font-size: 12px;">Active</span>
					</div>
				</div>
				<a href="<?php echo base_url('Settings/recover_password'); ?>"
					class="btn btn-light btn-sm btn-block mt-4 rounded-pill shadow-sm border"
					style="color: #007bff; font-weight: 600; padding: 8px 20px;">
					<i class="fa fa-shield-alt mr-2"></i> Change Password
				</a>
				<a href="<?php echo base_url('Auth/logout'); ?>"
					class="btn btn-outline-danger btn-sm btn-block mt-4 rounded-pill">Logout</a>

			</div>
		</div>

		<div class="col-lg-9">
			<div class="d-flex justify-content-between align-items-center mb-3">
				<h5 class="font-weight-bold mb-0">My Reservations</h5>
				<a href="<?php echo base_url(); ?>" class="btn btn-warning btn-sm text-white px-3 rounded-pill">+ New
					Booking</a>
			</div>

			<?php if (!empty($bookings)): ?>
				<?php foreach ($bookings as $row): ?>
					<?php
						// 1. CALCULATE LOGIC ONCE (Single Source of Truth)
						$today = new DateTime(date('Y-m-d')); 
						$checkin = new DateTime(date('Y-m-d', strtotime($row['arrival'])));
						$diff = $today->diff($checkin);
						
						// Clean day count (Feb 13 - Feb 9 will correctly be 4 days)
						$days_diff = ($diff->invert == 1) ? -1 : $diff->days;

						// 2. DEFINE MESSAGE BASED ON POLICY
						$can_cancel = false;
						if ($row['status'] != 'cancelled') {
							if ($days_diff >= 5) {
								$fee = number_format($row['total_amount'] * 0.30, 2);
								$policy_msg = "Note: Cancelling now ($days_diff days notice) will incur a 30% fee of ₹$fee.";
								$can_cancel = true;
							} elseif ($days_diff >= 2) {
								$fee = number_format($row['total_amount'] * 0.60, 2);
								$policy_msg = "Note: Cancelling now ($days_diff days notice) will incur a 60% fee of ₹$fee.";
								$can_cancel = true;
							} else {
								$policy_msg = "Note: Online cancellation not available within 48 hours. Please contact the front desk.";
								$can_cancel = false;
							}
						}
					?>

					<div class="reservation-row <?php echo ($row['status'] == 'cancelled') ? 'opacity-50' : ''; ?>">
						<div class="date-column-small">
							<span class="date-month-small"><?php echo date('M', strtotime($row['arrival'])); ?></span>
							<span class="date-day-small"><?php echo date('d', strtotime($row['arrival'])); ?></span>
						</div>

						<div class="res-body">
							<div class="res-info">
								<?php if ($row['status'] == 'cancelled'): ?>
									<span class="badge badge-danger mb-1">CANCELLED</span>
								<?php else: ?>
									<span class="badge-soft mb-1">CONFIRMED</span>
								<?php endif; ?>

								<h6>REF: <?php echo $row['booking_ref']; ?></h6>

								<div class="res-meta">
									<span>
										<i class="far fa-calendar-alt mr-1"></i>
										<?php echo date('M d', strtotime($row['arrival'])); ?> -
										<?php echo date('M d, Y', strtotime($row['departure'])); ?>
									</span>

									<?php if ($row['status'] == 'cancelled'): ?>
										<span class="text-danger font-weight-bold">
											<i class="fas fa-calendar-times mr-1"></i> Cancelled
										</span>
									<?php endif; ?>
								</div>
							</div>

							<div class="res-status-area">
								<span class="price-text mb-2 <?php echo ($row['status'] == 'cancelled') ? 'text-muted' : ''; ?>">
									₹ <?php echo number_format($row['total_amount'], 2); ?>
								</span>

								<div class="d-flex">
									<?php if ($row['status'] == 'cancelled'): ?>
										<a href="<?php echo base_url('Reservation/cancel_slip/' . $row['booking_ref']); ?>"
										target="_blank" class="btn btn-dark btn-sm rounded-pill px-3 shadow-sm">
											<i class="fas fa-file-invoice mr-1"></i> View Cancel Slip
										</a>
									<?php else: ?>
										<a href="<?php echo base_url('Reservation/view_slip/' . $row['booking_ref']); ?>"
										class="btn-slip mr-2">
											<i class="fas fa-print mr-1"></i> Slip
										</a>

										<?php if ($can_cancel): ?>
											<button type="button" class="btn btn-outline-danger btn-sm rounded-pill px-3"
												onclick="confirmCancellation('<?php echo $row['booking_ref']; ?>', '<?php echo addslashes($policy_msg); ?>', true)">
												<i class="fas fa-times mr-1"></i> Cancel
											</button>
										<?php else: ?>
											<button type="button" class="btn btn-outline-secondary btn-sm rounded-pill px-3"
												onclick="confirmCancellation('<?php echo $row['booking_ref']; ?>', '<?php echo addslashes($policy_msg); ?>', false)">
												<i class="fas fa-info-circle mr-1"></i> Policy
											</button>
										<?php endif; ?>
									<?php endif; ?>
								</div>
							</div>
						</div>
					</div>
				<?php endforeach; ?>
			<?php else: ?>
				<div class="text-center p-5 bg-white rounded border">
					<p class="text-muted small">No bookings found.</p>
				</div>
			<?php endif; ?>
		</div>

		<div class="modal fade" id="cancelModal" tabindex="-1" role="dialog" aria-hidden="true">
    <div class="modal-dialog modal-dialog-centered" role="document">
        <div class="modal-content">
            <div class="modal-header border-0">
                <h5 class="modal-title font-weight-bold">Cancellation Details</h5>
                <button type="button" class="close" data-dismiss="modal" aria-label="Close">
                    <span aria-hidden="true">&times;</span>
                </button>
            </div>
            <div class="modal-body text-center">
                <p>Booking Reference: <strong id="display_ref"></strong></p>
                <p id="policy_display" class="text-danger small font-weight-bold"></p>
            </div>
            <div class="modal-footer border-0 justify-content-center">
                <button type="button" class="btn btn-light rounded-pill px-4" data-dismiss="modal">Close</button>
                <a href="#" id="confirm_cancel_btn" class="btn btn-danger rounded-pill px-4">Confirm Cancellation</a>
            </div>
        </div>
    </div>
</div>
	</div>
</div>

<script>
    function confirmCancellation(ref, policyMsg, canCancel) {
        document.getElementById('display_ref').innerText = ref;
        document.getElementById('policy_display').innerText = policyMsg;

        var btn = document.getElementById('confirm_cancel_btn');
        
        if (canCancel) {
            btn.style.display = "inline-block";
            btn.href = "<?php echo base_url('Reservation/execute_refund/'); ?>" + ref;
        } else {
            btn.style.display = "none";
        }

        $('#cancelModal').modal('show');
    }
</script>
