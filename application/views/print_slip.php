<!--================Breadcrumb Area =================-->
<section class="breadcrumb_area blog_banner_two">
	<div class="overlay bg-parallax" data-stellar-ratio="0.8" data-stellar-vertical-offset="0" data-background=""></div>
	<div class="container">
		<div class="page-cover text-center">
			<h2 class="page-cover-tittle f_48">Elements</h2>
			<ol class="breadcrumb">
				<li><a href="<?php echo base_url(); ?>">Home</a></li>
				<li class="active">Elements</li>
			</ol>
		</div>
	</div>
</section>
<!--================Breadcrumb Area =================-->

<div class="container my-3">
	<div class="no-print d-flex justify-content-center mb-3">
		<a href="<?php echo base_url('Reservation/dashboard'); ?>" class="btn btn-sm btn-outline-secondary mr-2">
			<i class="fa fa-chevron-left mr-1"></i> Dashboard
		</a>
		<button onclick="window.print()" class="btn btn-sm btn-primary">
			<i class="fa fa-print mr-1"></i> Print Slip
		</button>
	</div>

	<div class="print-area receipt-card shadow-sm border rounded bg-white p-4">

		<div class="d-flex justify-content-between align-items-center border-bottom pb-3 mb-3">
			<div class="d-flex align-items-center">
				<img src="<?php echo base_url('image/tara-logo.png'); ?>" alt="Logo" style="height: 60px;" class="mr-3">
				<div>
					<h3 class="font-weight-bold mb-0 text-center" style="color: #000000;">TARA HOTEL</h3>
					<small class="text-muted">Experience Luxury & Comfort</small>
				</div>
			</div>
			<div class="text-right">
				<span class="badge badge-success px-3 mb-1">BOOKING CONFIRMATION</span>
				<h4 class="text-primary font-weight-bold mb-0">#<?php echo $details[0]['booking_ref']; ?></h4>
				<small class="text-muted">Issued: <?php echo date('M d, Y'); ?></small>
			</div>
		</div>

		<div class="row mb-3">
			<div class="col-6">
				<h6 class="text-uppercase font-weight-bold x-small text-muted mb-2">Guest Information</h6>
				<!-- <p class="mb-1 small"><strong>Guest ID:</strong> <?php echo $details[0]['user_id']; ?></p> -->
				<p class="mb-1 small"><strong>Guest Name:</strong> <?php echo $details[0]['full_name']; ?></p>
				<p class="mb-0 small text-muted">Adults: <?php echo $details[0]['adults']; ?> | Children:
					<?php echo $details[0]['children']; ?></p>
			</div>
			<div class="col-6 text-right border-left">
				<h6 class="text-uppercase font-weight-bold x-small text-muted mb-2">Stay Schedule</h6>
				<p class="mb-1 small"><strong>Check-In:</strong>
					<?php echo date('D, M d, Y', strtotime($details[0]['arrival'])); ?></p>
				<p class="mb-0 small text-danger"><strong>Check-Out:</strong>
					<?php echo date('D, M d, Y', strtotime($details[0]['departure'])); ?></p>
			</div>
		</div>

		<div class="table-responsive">
			<table class="table table-sm border-bottom">
				<thead class="bg-light">
					<tr class="x-small text-uppercase">
						<th class="border-0 py-2">Room Type</th>
						<th class="border-0 text-center py-2">Room #</th>
						<th class="border-0 text-right py-2">Rate</th>
					</tr>
				</thead>
				<tbody>
					<?php foreach ($details as $item): ?>
						<tr class="small">
							<td class="py-2"><strong><?php echo $item['type_name']; ?></strong></td>
							<td class="text-center py-2"><?php echo $item['room_number']; ?></td>
							<td class="text-right py-2">₹ <?php echo number_format($item['base_price'], 2); ?></td>
						</tr>
					<?php endforeach; ?>
				</tbody>
			</table>
		</div>

		<div class="row justify-content-end">
			<div class="col-5">
				<div class="d-flex justify-content-between border-top pt-2 mt-1">
					<span class="small font-weight-bold">Total Amount</span>
					<span class="h6 font-weight-bold text-primary mb-0">₹
						<?php echo number_format($details[0]['total_amount'], 2); ?></span>
				</div>
			</div>
		</div>

		<div class="mt-4 pt-3 border-top text-center">
			<p class="font-weight-bold mb-1 x-small text-dark">Important Information</p>
			<p style="font-size: 10px;" class="text-muted mb-3">Please present this slip and a valid ID at check-in
				(12:00 PM). Cancellations must be made 24h prior.</p>
			<h6 class="text-warning font-weight-bold mb-0 small">Thank you for choosing Tara Hotel!</h6>
			<small class="text-muted" style="font-size: 9px;">WWW.TARAHOTEL.COM</small>
		</div>
	</div>
</div>
<style>
	/* Compact Text Sizes */
	.x-small {
		font-size: 11px;
		letter-spacing: 0.5px;
	}

	.receipt-card {
		border-radius: 8px;
		max-width: 800px;
		margin: auto;
	}

	@media print {

		/* Hide everything not in the print area */
		body * {
			visibility: hidden;
		}

		.print-area,
		.print-area * {
			visibility: visible;
		}

		/* Reset spacing for paper */
		.print-area {
			position: absolute;
			left: 0;
			top: 0;
			width: 100%;
			border: none !important;
			padding: 0 !important;
			margin: 0 !important;
		}

		/* Force single page */
		html,
		body {
			height: 99%;
			overflow: hidden;
		}

		.no-print {
			display: none !important;
		}

		/* Maintain colors in print */
		.bg-light {
			background-color: #f8f9fa !important;
			-webkit-print-color-adjust: exact;
		}

		.text-primary {
			color: #007bff !important;
		}

		.text-warning {
			color: #ffc107 !important;
		}
	}

	/* Mobile Responsive Buttons */
	@media (max-width: 576px) {
		.display-mobile-block {
			display: block;
			width: 100%;
		}
	}
</style>