<!--================Breadcrumb Area =================-->
<section class="breadcrumb_area blog_banner_two">
	<div class="overlay bg-parallax" data-stellar-ratio="0.8" data-stellar-vertical-offset="0" data-background=""></div>
	<div class="container">
		<div class="page-cover text-center">
			<h2 class="page-cover-tittle f_48">Amenities</h2>
			<ol class="breadcrumb">
				<li><a href="<?php echo base_url(); ?>">Home</a></li>
				<li class="active">Amenities</li>
			</ol>
		</div>
	</div>
</section>
<!--================Breadcrumb Area =================-->

<section class="premium_amenities mt-4">
	<div class="container">
		<div class="row align-items-center mb-5">
			<div class="col-lg-6">
				<h6 class="text-uppercase text-warning shadow-text">Guest Experience</h6>
				<h2 class="display-5 text-dark fw-bold">World-Class Amenities</h2>
			</div>
			<div class="col-lg-6">
				<p class="text-muted border-start ps-4">Every detail is curated for your comfort. From high-speed
					connectivity to relaxing spa sessions, we ensure your stay is nothing short of extraordinary.</p>
			</div>
		</div>

		<div class="row g-0 main-grid">
			<div class="col-lg-4 col-md-6 border-amenity">
				<div class="amenity_card">
					<span class="amenity_number">01</span>
					<div class="icon_box"><i class="fa fa-wifi"></i></div>
					<h3>Ultra Fast Wi-Fi</h3>
					<p>Dedicated fiber-optic lines in every suite for seamless streaming and remote work.</p>
				</div>
			</div>
			<div class="col-lg-4 col-md-6 border-amenity">
				<div class="amenity_card">
					<span class="amenity_number">02</span>
					<div class="icon_box"><i class="fa fa-utensils"></i></div>
					<h3>Fine Dining</h3>
					<p>Experience a culinary journey with our 24/7 world-class chef service.</p>
				</div>
			</div>
			<div class="col-lg-4 col-md-6 border-amenity">
				<div class="amenity_card">
					<span class="amenity_number">03</span>
					<div class="icon_box"><i class="fa fa-dumbbell"></i></div>
					<h3>Wellness Hub</h3>
					<p>Modern fitness equipment and a private spa area to rejuvenate your body.</p>
				</div>
			</div>
		</div>
	</div>
</section>

<style>
	.premium_amenities {
		padding: 100px 0;
		background-color: #ffffff;
		/* Clean white background */
	}

	/* Custom border grid logic for light theme */
	.main-grid {
		border-top: 1px solid #eeeeee;
		border-left: 1px solid #eeeeee;
	}

	.border-amenity {
		border-right: 1px solid #eeeeee;
		border-bottom: 1px solid #eeeeee;
		margin-right: 0;
		margin-bottom: 0;
	}

	.amenity_card {
		padding: 60px 40px;
		position: relative;
		overflow: hidden;
		transition: all 0.4s cubic-bezier(0.25, 0.8, 0.25, 1);
		background: #ffffff;
	}

	.amenity_number {
		position: absolute;
		top: 20px;
		right: 30px;
		font-size: 12px;
		font-weight: 700;
		color: #dddddd;
		/* Lighter grey for number */
		letter-spacing: 2px;
	}

	.icon_box {
		width: 60px;
		height: 60px;
		background: #f8f9fa;
		/* Very light grey background for icon */
		display: flex;
		align-items: center;
		justify-content: center;
		border-radius: 50%;
		margin-bottom: 30px;
		color: #ffbb33;
		/* Gold accent kept */
		font-size: 24px;
		transition: 0.4s;
		border: 1px solid #eeeeee;
	}

	.amenity_card h3 {
		color: #222222;
		/* Darker text for readability */
		font-size: 22px;
		font-weight: 600;
		margin-bottom: 15px;
	}

	.amenity_card p {
		color: #666666;
		/* Balanced grey for text */
		font-size: 15px;
		line-height: 1.6;
		margin: 0;
	}

	/* THE HOVER DESIGN (Light Theme) */
	.amenity_card:hover {
		background: #ffffff;
		box-shadow: 0 20px 40px rgba(0, 0, 0, 0.05);
		/* Soft shadow instead of glow */
		z-index: 2;
		transform: translateY(-5px);
	}

	.amenity_card:hover .icon_box {
		background: #ffbb33;
		color: #ffffff;
		border-color: #ffbb33;
	}

	.amenity_card:hover h3 {
		color: #ffbb33;
	}

	.border-amenity:hover {
		border-color: transparent;
		/* Hide border when shadow takes over */
	}

	.shadow-text {
		letter-spacing: 3px;
		font-weight: 800;
		font-size: 14px;
	}
</style>
