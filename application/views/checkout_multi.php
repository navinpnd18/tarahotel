<!--================Breadcrumb Area =================-->
<section class="breadcrumb_area blog_banner_two">
	<div class="overlay bg-parallax" data-stellar-ratio="0.8" data-stellar-vertical-offset="0" data-background=""></div>
	<div class="container">
		<div class="page-cover text-center">
			<h2 class="page-cover-tittle f_48">Bookings</h2>
			<ol class="breadcrumb">
				<li><a href="<?php echo base_url(); ?>">Home</a></li>
				<li class="active">Bookings</li>
			</ol>
		</div>
	</div>
</section>
<!--================Breadcrumb Area =================-->

<div class="container my-5">
	<div class="row">
		<div class="col-lg-8">
			<div class="card shadow-sm border-0 mb-4">
				<div class="card-header bg-white py-3 border-bottom">
					<h5 class="mb-0"><i class="fa fa-shopping-cart mr-2"></i> Review Your Selection</h5>
				</div>
				<div class="card-body p-0">
					<div class="table-responsive">
						<table class="table table-hover mb-0">
							<thead class="bg-light">
								<tr>
									<th>Room</th>
									<th>Type</th>
									<th class="text-center">Rate</th>
									<th class="text-center">Nights</th>
									<th class="text-right">Subtotal</th>
								</tr>
							</thead>
							<tbody>
								<?php
								$total_bill = 0;
								foreach ($selected_rooms as $room):
									$subtotal = $room['base_price'] * $nights;
									$total_bill += $subtotal;
								?>
									<tr>
										<td class="align-middle font-weight-bold">#<?php echo $room['room_number']; ?></td>
										<td class="align-middle text-muted"><?php echo $room['type_name']; ?></td>
										<td class="text-center align-middle">
											₹ <?php echo number_format($room['base_price'], 2); ?></td>
										<td class="text-center align-middle"><?php echo $nights; ?></td>
										<td class="text-right align-middle font-weight-bold">
											₹ <?php echo number_format($subtotal, 2); ?>
										</td>
									</tr>
								<?php endforeach; ?>
							</tbody>
						</table>
					</div>
				</div>
				<div class="card-footer bg-white border-0 py-3">
					<a href="javascript:history.back()" class="text-primary small"><i
							class="fa fa-chevron-left mr-1"></i> Add or remove rooms</a>
				</div>
			</div>
			<div class="card shadow-sm border-0 policy-card p-4">
    <h5 class="font-weight-bold mb-4">
        <i class="fas fa-shield-alt mr-2 text-warning"></i> Cancellation Policy
    </h5>

    <div class="row">
        <div class="col-md-6">
            <div class="policy-item">
                <div class="policy-icon"><i class="fas fa-undo"></i></div>
                <div class="policy-text">
                    <h6>Standard Refund (5+ Days)</h6>
                    <p>Cancellations made 5 days or more before check-in receive a <strong>70% refund</strong> (30% service fee).</p>
                </div>
            </div>
        </div>
        <div class="col-md-6">
            <div class="policy-item">
                <div class="policy-icon"><i class="fas fa-clock"></i></div>
                <div class="policy-text">
                    <h6>Partial Refund (2-5 Days)</h6>
                    <p>Cancellations made between 2 to 5 days before check-in receive a <strong>40% refund</strong> (60% service fee).</p>
                </div>
            </div>
        </div>
    </div>

    <div class="row mt-2">
        <div class="col-md-6">
            <div class="policy-item">
                <div class="policy-icon text-danger" style="background: #fff5f5;">
                    <i class="fas fa-times-circle"></i>
                </div>
                <div class="policy-text">
                    <h6>No Refund (< 48 Hours)</h6>
                    <p>No refund is provided for cancellations made within 48 hours of the check-in date.</p>
                </div>
            </div>
        </div>
        <div class="col-md-6">
            <div class="policy-item">
                <div class="policy-icon text-success" style="background: #f0fff4;">
                    <i class="fas fa-bolt"></i>
                </div>
                <div class="policy-text">
                    <h6>Instant Processing</h6>
                    <p>Refunds are initiated instantly via Razorpay to your original payment method.</p>
                </div>
            </div>
        </div>
    </div>

    <div class="mt-3 p-3 bg-light rounded border-0">
        <p class="small text-muted mb-0">
            <strong>Note:</strong> By proceeding, you agree to these terms. All refunds are calculated on the base booking amount and processed through our secure payment gateway.
        </p>
    </div>
</div>
		</div>

		<div class="col-lg-4">
			<div class="card border-0 shadow-sm bg-dark text-white rounded">
				<div class="card-body p-4">
					<h4 class="mb-4 text-warning">Booking Details</h4>

					<div class="d-flex justify-content-between mb-2">
						<span class="text-muted small">Check-in</span>
						<span class="small"><?php echo date('D, M d, Y', strtotime($arrival)); ?></span>
					</div>
					<div class="d-flex justify-content-between mb-3">
						<span class="text-muted small">Check-out</span>
						<span class="small"><?php echo date('D, M d, Y', strtotime($departure)); ?></span>
					</div>

					<hr class="bg-secondary">

					<div class="d-flex justify-content-between mb-2">
						<span>Rooms Total:</span>
						<span>₹ <?php echo number_format($total_bill, 2); ?></span>
					</div>
					<div class="d-flex justify-content-between h4 mt-3 text-warning">
						<strong>Grand Total:</strong>
						<strong>₹ <?php echo number_format($total_bill, 2); ?></strong>
					</div>

					<?php if ($this->session->userdata('logged_in')): ?>
						<form action="<?php echo base_url('Reservation/finalize_multi_booking'); ?>" method="POST"
							class="mt-4">

							<input type="hidden" name="room_ids"
								value="<?php echo implode(',', array_column($selected_rooms, 'room_id')); ?>">
							<input type="hidden" name="arrival" value="<?php echo $arrival; ?>">
							<input type="hidden" name="departure" value="<?php echo $departure; ?>">
							<input type="hidden" name="total_amount" value="<?php echo $total_bill; ?>">

							<input type="hidden" name="user_id" value="<?php echo $this->session->userdata('user_id'); ?>">

							<button type="submit" class="btn btn-warning btn-block btn-lg font-weight-bold shadow-sm py-3"
								style="color: #fff;">
								Confirm & Pay
							</button>
						</form>

					<?php else: ?>
						<div class="alert alert-warning mt-4 shadow-sm border-0">
							<i class="fa fa-info-circle mr-2"></i> You must be logged in to complete this booking.
						</div>

						<button type="button" class="btn btn-primary btn-lg btn-block font-weight-bold shadow-sm py-3"
							data-toggle="modal" data-target="#loginModal">
							Login Required
						</button>

						<p class="text-center mt-3 small text-muted">
							Your selected rooms are saved while you log in.
						</p>
					<?php endif; ?>
				</div>
			</div>

			<p class="text-center text-muted small mt-3">
				<i class="fa fa-lock mr-1"></i> Secure payment processing
			</p>
		</div>
	</div>
</div>

<style>
	.card {
		border-radius: 12px;
	}

	.table th {
		border-top: 0;
		font-size: 0.8rem;
		letter-spacing: 1px;
		text-transform: uppercase;
	}

	.form-control:focus {
		box-shadow: none;
		border-color: #ffc107;
	}

	.policy-card {
		background: #fff;
		border-left: 5px solid #ffc107;
		/* Matches your warning/yellow theme */
		border-radius: 8px;
	}

	.policy-item {
		display: flex;
		align-items: flex-start;
		margin-bottom: 15px;
	}

	.policy-icon {
		background: #fff9e6;
		color: #ffc107;
		width: 35px;
		height: 35px;
		border-radius: 50%;
		display: flex;
		align-items: center;
		justify-content: center;
		margin-right: 15px;
		flex-shrink: 0;
	}

	.policy-text h6 {
		margin-bottom: 2px;
		font-size: 14px;
		font-weight: 700;
	}

	.policy-text p {
		font-size: 13px;
		color: #6c757d;
		margin: 0;
	}
</style>
