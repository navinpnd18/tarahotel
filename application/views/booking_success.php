<!--================Breadcrumb Area =================-->
<section class="breadcrumb_area blog_banner_two">
    <div class="overlay bg-parallax" data-stellar-ratio="0.8" data-stellar-vertical-offset="0" data-background=""></div>
    <div class="container">
        <div class="page-cover text-center">
            <h2 class="page-cover-tittle f_48">Our Bookings</h2>
            <ol class="breadcrumb">
                <li><a href="<?php echo base_url(); ?>">Home</a></li>
                <li class="active">Booking History</li>
            </ol>
        </div>
    </div>
</section>
<!--================Breadcrumb Area =================-->
<div class="container my-5 text-center">
    <div class="py-5 shadow-sm border rounded bg-white">
        <i class="fa fa-check-circle text-success mb-4" style="font-size: 5rem;"></i>
        <h2 class="display-4 font-weight-bold">Booking Confirmed!</h2>
        <p class="lead text-muted">Thank you for choosing Tara Hotel.</p>

        <div class="my-4">
            <span class="text-uppercase small text-muted d-block">Your Reference Number</span>
            <h3 class="font-weight-bold text-primary"><?php echo $ref; ?></h3>
        </div>

        <div class="bg-light p-4 rounded d-inline-block mb-4 border" style="max-width: 400px;">
            <p class="mb-2"><strong>Want to manage your stay?</strong></p>
            <p class="small text-muted mb-3">You can view your booking details, print your slip, or check history in your dashboard.</p>
            <a href="<?php echo base_url('Reservation/dashboard'); ?>" class="btn btn-warning font-weight-bold shadow-sm px-4">
                <i class="fa fa-list-alt mr-2"></i>Go to My Bookings
            </a>
        </div>

        <hr class="w-25">

        <p class="small text-muted">A confirmation email has been sent to your inbox.</p>
        <div class="mt-3">
            <a href="<?php echo base_url(); ?>" class="btn btn-outline-dark px-4 mr-2">Return to Home</a>
        </div>
    </div>
</div>
