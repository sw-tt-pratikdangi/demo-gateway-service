jQuery(function ($) {

    $('.memorial-slider').slick({
        slidesToShow: 1,
        slidesToScroll: 1,
        arrows: true,
        fade: true,
        adaptiveHeight: true,
        infinite: true,
        //asNavFor: '.memorial-thumbnails'
    });

    $('.memorial-thumbnails').slick({
        slidesToShow: 5,
        slidesToScroll: 1,
        asNavFor: '.memorial-slider',
        focusOnSelect: true,
        arrows: false,
        dots: false,
        infinite: true,
        centerMode: true,
        centerPadding: '0px',
        swipeToSlide: true,

        responsive: [
            {
                breakpoint: 992,
                settings: {
                    slidesToShow: 4
                }
            },
            {
                breakpoint: 768,
                settings: {
                    slidesToShow: 3
                }
            }
        ]
    });

});