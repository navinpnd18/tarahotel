<!DOCTYPE html>
<html>

<head>
	<title>Processing Payment | Hotel Tara</title>
	<link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/4.7.0/css/font-awesome.min.css">
	<style>
		.loader-box {
			text-align: center;
			margin-top: 150px;
			font-family: 'Segoe UI', sans-serif;
		}

		.spinner {
			border: 4px solid #f3f3f3;
			border-top: 4px solid #ffbb33;
			border-radius: 50%;
			width: 50px;
			height: 50px;
			animation: spin 1s linear infinite;
			margin: 20px auto;
		}

		@keyframes spin {
			0% {
				transform: rotate(0deg);
			}

			100% {
				transform: rotate(360deg);
			}
		}
	</style>
</head>

<body>

	<div class="loader-box">
		<div class="spinner"></div>
		<h2>Redirecting to Payment Gateway...</h2>
		<p>Please do not close this window or click "Back".</p>
	</div>

	<script src="https://checkout.razorpay.com/v1/checkout.js"></script>
	<script>
		var options = {
			"key": "rzp_test_SBaA2lUs9xslhi", // Your actual Test Key
			"amount": "<?php echo (float)$total_bill * 100; ?>",
			"currency": "INR",
			"name": "Hotel Tara",
			"description": "Booking Ref: <?php echo $booking_reference; ?>",
			"image": "<?php echo base_url('image/tara-logo.png'); ?>",
			"handler": function(response) {
				// Success: Redirect to finalize the booking in DB
				// Using encodeURIComponent for safety with dates and strings
				window.location.href = "<?php echo base_url('Reservation/complete_booking_after_payment'); ?>" +
					"?pay_id=" + encodeURIComponent(response.razorpay_payment_id) +
					"&ref=" + encodeURIComponent("<?php echo $booking_reference; ?>") +
					"&rooms=" + encodeURIComponent(
						"<?php echo is_array($room_ids) ? implode(',', $room_ids) : $room_ids; ?>") +
					"&arr=" + encodeURIComponent("<?php echo $arrival; ?>") +
					"&dep=" + encodeURIComponent("<?php echo $departure; ?>") +
					"&amt=" + encodeURIComponent("<?php echo $total_bill; ?>");
			},
			"prefill": {
				"name": "<?php echo addslashes($user_name); ?>",
				"email": "<?php echo $user_email; ?>",
				"contact": "<?php echo $user_phone; ?>"
			},
			"theme": {
				"color": "#ffbb33"
			},
			"modal": {
				"ondismiss": function() {
					window.location.href = "<?php echo base_url('availability/show_results'); ?>";
				}
			}
		};

		var rzp1 = new Razorpay(options);

		window.onload = function() {
			rzp1.open();
		};
	</script>

</body>

</html>