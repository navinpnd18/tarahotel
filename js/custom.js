;(function($){
    "use strict"
    var nav_offset_top = $('.header_area').height()+50; 
    /*-------------------------------------------------------------------------------
	  Navbar 
	-------------------------------------------------------------------------------*/

	//* Navbar Fixed  
    function navbarFixed(){
        if ( $('.header_area').length ){ 
            $(window).scroll(function() {
                var scroll = $(window).scrollTop();   
                if (scroll >= nav_offset_top ) {
                    $(".header_area").addClass("navbar_fixed");
                } else {
                    $(".header_area").removeClass("navbar_fixed");
                }
            });
        };
    };
    navbarFixed();
    
    function testimonialSlider(){
        if ( $('.testimonial_slider').length ){
            $('.testimonial_slider').owlCarousel({
                loop:true,
                margin: 30,
                items: 2,
                nav:false,
                autoplay: true,
                dots: true,
                smartSpeed: 1500,
                responsiveClass: true,
                responsive: {
                    0: {
                        items: 1,
                    },
                    768: {
                        items: 2,
                    },
                }
            })
        }
    }
    testimonialSlider();
    
    //------- Mailchimp js --------//  

    function mailChimp(){
        $('#mc_embed_signup').find('form').ajaxChimp();
    }
    mailChimp();
    
    /* ===== Parallax Effect===== */
	
	function parallaxEffect() {
    	$('.bg-parallax').parallax();
	}
	parallaxEffect();
    
    
    $('select').niceSelect();
    $('#datetimepicker11,#datetimepicker1').datetimepicker({
        daysOfWeekDisabled: []
    });
    
     /*---------gallery isotope js-----------*/
    function galleryMasonry(){
        if ( $('#gallery').length ){
            $('#gallery').imagesLoaded( function() {
              // images have loaded
                // Activate isotope in container
                $("#gallery").isotope({
                    itemSelector: ".gallery_item",
                    layoutMode: 'masonry',
                    animationOptions: {
                        duration: 750,
                        easing: 'linear'
                    }
                });
            })
        }
    }
    galleryMasonry();
	
	/*----------------------------------------------------*/
    /*  Simple LightBox js
    /*----------------------------------------------------*/
    $('.imageGallery1 .light').simpleLightbox();
    
    /*----------------------------------------------------*/
    /*  Google map js
    /*----------------------------------------------------*/
    
    if ( $('#mapBox').length ){
        var $lat = $('#mapBox').data('lat');
        var $lon = $('#mapBox').data('lon');
        var $zoom = $('#mapBox').data('zoom');
        var $marker = $('#mapBox').data('marker');
        var $info = $('#mapBox').data('info');
        var $markerLat = $('#mapBox').data('mlat');
        var $markerLon = $('#mapBox').data('mlon');
        var map = new GMaps({
        el: '#mapBox',
        lat: $lat,
        lng: $lon,
        scrollwheel: false,
        scaleControl: true,
        streetViewControl: false,
        panControl: true,
        disableDoubleClickZoom: true,
        mapTypeControl: false,
        zoom: $zoom,
            styles: [
                {
                    "featureType": "water",
                    "elementType": "geometry.fill",
                    "stylers": [
                        {
                            "color": "#dcdfe6"
                        }
                    ]
                },
                {
                    "featureType": "transit",
                    "stylers": [
                        {
                            "color": "#808080"
                        },
                        {
                            "visibility": "off"
                        }
                    ]
                },
                {
                    "featureType": "road.highway",
                    "elementType": "geometry.stroke",
                    "stylers": [
                        {
                            "visibility": "on"
                        },
                        {
                            "color": "#dcdfe6"
                        }
                    ]
                },
                {
                    "featureType": "road.highway",
                    "elementType": "geometry.fill",
                    "stylers": [
                        {
                            "color": "#ffffff"
                        }
                    ]
                },
                {
                    "featureType": "road.local",
                    "elementType": "geometry.fill",
                    "stylers": [
                        {
                            "visibility": "on"
                        },
                        {
                            "color": "#ffffff"
                        },
                        {
                            "weight": 1.8
                        }
                    ]
                },
                {
                    "featureType": "road.local",
                    "elementType": "geometry.stroke",
                    "stylers": [
                        {
                            "color": "#d7d7d7"
                        }
                    ]
                },
                {
                    "featureType": "poi",
                    "elementType": "geometry.fill",
                    "stylers": [
                        {
                            "visibility": "on"
                        },
                        {
                            "color": "#ebebeb"
                        }
                    ]
                },
                {
                    "featureType": "administrative",
                    "elementType": "geometry",
                    "stylers": [
                        {
                            "color": "#a7a7a7"
                        }
                    ]
                },
                {
                    "featureType": "road.arterial",
                    "elementType": "geometry.fill",
                    "stylers": [
                        {
                            "color": "#ffffff"
                        }
                    ]
                },
                {
                    "featureType": "road.arterial",
                    "elementType": "geometry.fill",
                    "stylers": [
                        {
                            "color": "#ffffff"
                        }
                    ]
                },
                {
                    "featureType": "landscape",
                    "elementType": "geometry.fill",
                    "stylers": [
                        {
                            "visibility": "on"
                        },
                        {
                            "color": "#efefef"
                        }
                    ]
                },
                {
                    "featureType": "road",
                    "elementType": "labels.text.fill",
                    "stylers": [
                        {
                            "color": "#696969"
                        }
                    ]
                },
                {
                    "featureType": "administrative",
                    "elementType": "labels.text.fill",
                    "stylers": [
                        {
                            "visibility": "on"
                        },
                        {
                            "color": "#737373"
                        }
                    ]
                },
                {
                    "featureType": "poi",
                    "elementType": "labels.icon",
                    "stylers": [
                        {
                            "visibility": "off"
                        }
                    ]
                },
                {
                    "featureType": "poi",
                    "elementType": "labels",
                    "stylers": [
                        {
                            "visibility": "off"
                        }
                    ]
                },
                {
                    "featureType": "road.arterial",
                    "elementType": "geometry.stroke",
                    "stylers": [
                        {
                            "color": "#d6d6d6"
                        }
                    ]
                },
                {
                    "featureType": "road",
                    "elementType": "labels.icon",
                    "stylers": [
                        {
                            "visibility": "off"
                        }
                    ]
                },
                {},
                {
                    "featureType": "poi",
                    "elementType": "geometry.fill",
                    "stylers": [
                        {
                            "color": "#dadada"
                        }
                    ]
                }
            ]
        });
    }

})(jQuery)


    // Initialize Arrival Date Picker
    // const arrivalPicker = flatpickr("#arrival_date", {
    //     dateFormat: "Y-m-d",
    //     altInput: true,
    //     altFormat: "F j, Y",
    //     minDate: "today",
    //     onChange: function(selectedDates, dateStr) {
    //         // When arrival is chosen, set the minimum departure date to the next day
    //         departurePicker.set("minDate", dateStr);
    //     }
    // });

    // // Initialize Departure Date Picker
    // const departurePicker = flatpickr("#departure_date", {
    //     dateFormat: "Y-m-d",
    //     altInput: true,
    //     altFormat: "F j, Y",
    //     minDate: "today"
    // });

	// 1. Initialize Arrival Picker
// Force the minDate to be the very start of today's date
const currentToday = new Date();
currentToday.setHours(0, 0, 0, 0); 

const arrivalPicker = flatpickr("#arrival_date", {
    dateFormat: "Y-m-d",
    altInput: true,
    altFormat: "F j, Y",
    minDate: currentToday, // Use the object instead of "today" string
    onChange: function(selectedDates, dateStr, instance) {
        if (selectedDates.length > 0) {
            const nextDay = new Date(selectedDates[0]);
            nextDay.setDate(nextDay.getDate() + 1);

            departurePicker.set("minDate", nextDay);

            if (departurePicker.selectedDates.length > 0 && departurePicker.selectedDates[0] <= selectedDates[0]) {
                departurePicker.clear();
            }
        }
    }
});

const departurePicker = flatpickr("#departure_date", {
    dateFormat: "Y-m-d",
    altInput: true,
    altFormat: "F j, Y",
    minDate: new Date(currentToday).setDate(currentToday.getDate() + 1) // Tomorrow
});


	// 1. Setup CSRF for all AJAX requests
$.ajaxSetup({
    data: {
        '<?php echo $this->security->get_csrf_token_name(); ?>': '<?php echo $this->security->get_csrf_hash(); ?>'
    }
});

// 2. Handle Registration
$('#registerForm').on('submit', function(e) {
    e.preventDefault();
    let formData = $(this).serialize();
    
    $.post('<?php echo base_url("Auth/register_api"); ?>', formData, function(res) {
        let obj = JSON.parse(res);
        if(obj.status === 'success') {
            alert(obj.message);
            window.location.reload(); // Or redirect to login
        } else {
            $('#regError').html(obj.message).fadeIn();
        }
    });
});

// 3. Handle Login
$('#loginForm').on('submit', function(e) {
    e.preventDefault();
    let formData = $(this).serialize();

    $.post('<?php echo base_url("Auth/login_api"); ?>', formData, function(res) {
        let obj = JSON.parse(res);
        if(obj.status === 'success') {
            window.location.href = '<?php echo base_url("Availability/my_bookings"); ?>';
        } else {
            $('#loginError').html(obj.message).fadeIn();
        }
    });
});



// 1. Handles Login
$(document).ready(function() {
    // 1. Handle Login
    $('#loginFormAjax').on('submit', function(e) {
        e.preventDefault();
        $('#loginError').hide();

        $.ajax({
            url: '<?php echo base_url("Auth/login_api"); ?>',
            type: 'POST',
            data: $(this).serialize(),
            dataType: 'json',
            success: function(res) {
                if (res.status === 'success') {
                    // Reload the page to reveal the "Confirm & Pay" button
                    window.location.reload();
                } else {
                    $('#loginError').text(res.message).show();
                }
            }
        });
    });

    // 2. Handle Registration
    $('#registerFormAjax').on('submit', function(e) {
        e.preventDefault();
        $('#registerError').hide();

        $.ajax({
            url: '<?php echo base_url("Auth/register_api"); ?>',
            type: 'POST',
            data: $(this).serialize(),
            dataType: 'json',
            success: function(res) {
                if (res.status === 'success') {
                    alert("Registration successful! Please login.");
                    // Switch to the login tab automatically
                    $('#login-tab').tab('show');
                } else {
                    $('#registerError').html(res.message).show();
                }
            }
        });
    });
});


// Example of how you would handle this in your header
$('.logout-btn').on('click', function(e) {
    e.preventDefault();
    $.get('<?php echo base_url("Auth/logout"); ?>', function(res) {
        let obj = JSON.parse(res);
        if(obj.status === 'success') {
            window.location.href = obj.redirect;
        }
    });
});


// Screen Scroller
const wrapper = document.getElementById("scroll-progress");
const path = document.querySelector(".progress-bar-path");
const text = document.getElementById("progress-text");
const length = 2 * Math.PI * 45;

let scrollTimeout;

const updateScroll = () => {
    const scrollTop = window.scrollY;
    const docHeight = document.documentElement.scrollHeight - window.innerHeight;
    const percent = Math.min((scrollTop / docHeight) * 100, 100);
    const offset = length - (length * percent / 100);

    path.style.strokeDashoffset = offset;
    text.textContent = `${Math.round(percent)}%`;

    wrapper.classList.add("show");
    clearTimeout(scrollTimeout);
    scrollTimeout = setTimeout(() => {
        wrapper.classList.remove("show");
    }, 1200);
};

const scrollToTop = () => {
    window.scrollTo({
        top: 0,
        behavior: "smooth"
    });
};

window.addEventListener("scroll", updateScroll);
window.addEventListener("load", updateScroll);
// Screen Scroller








