<!--================Breadcrumb Area =================-->
<section class="breadcrumb_area">
    <div class="overlay bg-parallax" data-stellar-ratio="0.8" data-stellar-vertical-offset="0" data-background=""></div>
    <div class="container">
        <div class="page-cover text-center">
            <h2 class="page-cover-tittle">Gallery</h2>
            <ol class="breadcrumb">
                <li><a href="<?php echo base_url(); ?>">Home</a></li>
                <li class="active">Gallery</li>
            </ol>
        </div>
    </div>
</section>
<!--================Breadcrumb Area =================-->

<!--================Breadcrumb Area =================-->
<section class="gallery_area section_gap">
    <div class="container">
        <div class="section_title text-center">
            <h2 class="title_color">Royal Hotel Gallery</h2>
            <p>Who are in extremely love with eco friendly system.</p>
        </div>
        <div class="row imageGallery1" id="gallery">
            <?php 
            // Create an array of gallery images
            $gallery_images = [
                ['thumb' => '01-1.jpg', 'full' => '01.jpg'],
                ['thumb' => '02.jpg',   'full' => '02.jpg'],
                ['thumb' => '03.jpg',   'full' => '03.jpg'],
                ['thumb' => '04.jpg',   'full' => '04.jpg'],
                ['thumb' => '06.jpg',   'full' => '05.jpg'],
                ['thumb' => '05.jpg',   'full' => '06.jpg'],
                ['thumb' => '01-1.jpg', 'full' => '01-1.jpg'],
                ['thumb' => '02-1.jpg', 'full' => '02-1.jpg'],
                ['thumb' => '03-1.jpg', 'full' => '03-1.jpg'],
            ];

            foreach($gallery_images as $img): ?>
            <div class="col-md-4 gallery_item">
                <div class="gallery_img">
                    <img src="<?php echo base_url('image/gallery/'.$img['thumb']); ?>" alt="">
                    <div class="hover">
                        <a class="light" href="<?php echo base_url('image/gallery/'.$img['full']); ?>">
                            <i class="fa fa-expand"></i>
                        </a>
                    </div>
                </div>
            </div>
            <?php endforeach; ?>
        </div>
    </div>
</section>

<!--================Breadcrumb Area =================-->