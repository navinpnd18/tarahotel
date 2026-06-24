<!DOCTYPE html>
<html>

<head>
	<title>Processing Refund | Hotel Tara</title>
	<link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/4.7.0/css/font-awesome.min.css">
	<style>
		.loader-box {
			text-align: center;
			margin-top: 150px;
			font-family: 'Segoe UI', sans-serif;
		}

		.spinner {
			border: 4px solid #f3f3f3;
			border-top: 4px solid #dc3545;
			/* Red color for cancellation/refund */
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
		<h2>Initiating Instant Refund...</h2>
		<p>Please wait while we process your request with Razorpay.<br>
			Do not refresh or close this window.</p>
	</div>

	<script>
		window.onload = function() {
			// Give the UI half a second to show the spinner before hitting the server
			setTimeout(function() {
				window.location.href = "<?php echo base_url('Reservation/execute_refund/' . $booking_ref); ?>";
			}, 800);
		};
	</script>
</body>

</html>