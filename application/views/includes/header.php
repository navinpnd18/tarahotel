<?php
defined('BASEPATH') or exit('No direct script access allowed');
?>
<!doctype html>
<html lang="en">

<head>
	<meta charset="utf-8">
	<meta name="viewport" content="width=device-width, initial-scale=1, shrink-to-fit=no">
	<link rel="icon" href="<?php echo base_url('image/favicon1.png'); ?>" type="image/png">
	<title>Tara Hotel</title>
	<!-- CSS Files -->
	<link rel="stylesheet" href="<?php echo base_url('css/bootstrap.css'); ?>">

	<link rel="stylesheet" href="https://cdn.datatables.net/1.13.7/css/dataTables.bootstrap4.min.css">
	<link rel="stylesheet" href="https://cdn.datatables.net/buttons/2.4.2/css/buttons.bootstrap4.min.css">

	<link rel="stylesheet" href="<?php echo base_url('vendors/linericon/style.css'); ?>">
	<link rel="stylesheet" href="<?php echo base_url('css/font-awesome.min.css'); ?>">
	<link rel="stylesheet" href="<?php echo base_url('vendors/owl-carousel/owl.carousel.min.css'); ?>">
	<link rel="stylesheet"
		href="<?php echo base_url('vendors/bootstrap-datepicker/bootstrap-datetimepicker.min.css'); ?>">
	<link rel="stylesheet" href="<?php echo base_url('vendors/nice-select/css/nice-select.css'); ?>">
	<link rel="stylesheet" href="<?php echo base_url('css/style.css'); ?>">
	<link rel="stylesheet" href="<?php echo base_url('css/responsive.css'); ?>">
	<link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/5.15.4/css/all.min.css">
	<link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.1/css/all.min.css" />
	<link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/4.7.0/css/font-awesome.min.css">
	<script src="https://cdn.jsdelivr.net/npm/flatpickr"></script>
	<script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>
	<script src="https://cdn.userway.org/widget.js" data-account="rT2nVRhqQw" data-widget_layout="full"></script>
</head>

<body>
	<!--================Header Area =================-->
	<header class="header_area">
		<div class="container">
			<nav class="navbar navbar-expand-lg navbar-light">
				<a class="navbar-brand logo_h" href="<?php echo base_url(); ?>">
					<img src="<?php echo base_url('image/tara-logo.png'); ?>" alt="Tara Hotel Logo">
				</a>
				<button class="navbar-toggler" type="button" data-toggle="collapse"
					data-target="#navbarSupportedContent" aria-controls="navbarSupportedContent" aria-expanded="false"
					aria-label="Toggle navigation">
					<span class="icon-bar"></span>
					<span class="icon-bar"></span>
					<span class="icon-bar"></span>
				</button>
				<div class="collapse navbar-collapse offset" id="navbarSupportedContent">
					<ul class="nav navbar-nav menu_nav ml-auto">
						<li class="nav-item <?php echo ($this->uri->segment(2) == '') ? 'active' : ''; ?>">
							<a class="nav-link" href="<?php echo base_url(); ?>">Home</a>
						</li>
						<li class="nav-item <?php echo ($this->uri->segment(2) == 'about') ? 'active' : ''; ?>">
							<a class="nav-link" href="<?php echo base_url('welcome/about'); ?>">About
								us</a>
						</li>
						<li class="nav-item <?php echo ($this->uri->segment(2) == 'accomodation') ? 'active' : ''; ?>">
							<a class="nav-link" href="<?php echo base_url('welcome/accomodation'); ?>">Accomodation</a>
						</li>
						<li class="nav-item <?php echo ($this->uri->segment(2) == 'gallery') ? 'active' : ''; ?>">
							<a class="nav-link" href="<?php echo base_url('welcome/gallery'); ?>">Gallery</a>
						</li>
						<li
							class="nav-item submenu dropdown <?php echo ($this->uri->segment(2) == 'blog') ? 'active' : ''; ?>">
							<a href="#" class="nav-link dropdown-toggle" data-toggle="dropdown" role="button"
								aria-haspopup="true" aria-expanded="false">Blog</a>
							<ul class="dropdown-menu">
								<li class="nav-item"><a class="nav-link"
										href="<?php echo base_url('welcome/blog'); ?>">Blog</a></li>
								<li class="nav-item"><a class="nav-link"
										href="<?php echo base_url('welcome/blog_details'); ?>">Blog Details</a></li>
							</ul>
						</li>
						<li class="nav-item <?php echo ($this->uri->segment(2) == 'elements') ? 'active' : ''; ?>"><a
								class="nav-link" href="<?php echo base_url('welcome/elements'); ?>">Amenities</a></li>
						<li class="nav-item <?php echo ($this->uri->segment(2) == 'contact') ? 'active' : ''; ?>"><a
								class="nav-link" href="<?php echo base_url('welcome/contact'); ?>">Contact</a></li>
						<?php if ($this->session->userdata('logged_in')): ?>
							<li class="nav-item">
								<a class="nav-link font-weight-bold text-warning"
									href="<?php echo base_url('Reservation/dashboard'); ?>">
									<i class="fas fa-user-circle"></i> My Dashboard
								</a>
							</li>
						<?php endif; ?>
					</ul>
					<ul class="nav navbar-nav menu_nav ml-auto">
						<?php if ($this->session->userdata('logged_in')): ?>
							<li class="nav-item submenu dropdown">
								<a href="#" class="nav-link dropdown-toggle" data-toggle="dropdown" role="button"
									aria-haspopup="true" aria-expanded="false" style="display: flex; align-items: center;">
									<i class="fa fa-user-circle-o"
										style="font-size: 1.4rem; margin-right: 8px; color: #f3c300;"></i>
									<span><?php echo explode(' ', $this->session->userdata('full_name'))[0]; ?></span>
								</a>
								<ul class="dropdown-menu dropdown-menu-right shadow"
									style="border-radius: 8px; border: none; min-width: 180px;">
									<li class="nav-item">
										<a class="nav-link" href="<?php echo base_url('Reservation/dashboard'); ?>">
											<i class="fa fa-list-alt" style="width: 20px;"></i> My Bookings
										</a>
									</li>
									<?php if ($this->session->userdata('role') == 'admin'): ?>
										<li class="nav-item">
											<a class="nav-link text-primary"
												href="<?php echo base_url('Reservation/admin_dashboard'); ?>">
												<i class="fa fa-dashboard" style="width: 20px;"></i> Admin Panel
											</a>
										</li>
									<?php endif; ?>
									<?php if ($this->session->userdata('role') == 'manager'): ?>
										<li class="nav-item">
											<a class="nav-link text-primary"
												href="<?php echo base_url('Reservation/manager_dashboard'); ?>">
												<i class="fa fa-dashboard" style="width: 20px;"></i> Mgr desk
											</a>
										</li>
									<?php endif; ?>
									<hr style="margin: 5px 0;">
									<li class="nav-item">
										<a class="nav-link text-danger" href="<?php echo base_url('Auth/logout'); ?>">
											<i class="fa fa-sign-out" style="width: 20px;"></i> Logout
										</a>
									</li>
								</ul>
							</li>
						<?php else: ?>
							<li class="nav-item">
								<a class="nav-link" href="#" data-toggle="modal" data-target="#loginModal">
									<i class="fa fa-sign-in"></i> Login
								</a>
							</li>
						<?php endif; ?>
					</ul>
				</div>
			</nav>
		</div>
	</header>
	<!--================Header Area =================-->

	<style>
		.logo_h img {
			height: 60px;
			/* adjust as needed */
			width: 180px;
			/* keeps aspect ratio */
		}
	</style>
